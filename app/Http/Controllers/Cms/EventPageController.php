<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsEventCategory;
use App\Models\Cms\CmsEventRegistration;
use App\Models\PaymentGateway;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use App\Models\User;
use App\Services\Finance\FinancialTransactionService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class EventPageController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Events List
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $status = in_array($request->status, ['upcoming', 'past'], true)
            ? $request->status
            : 'all';

        $base = CmsEvent::query()
            ->published()
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas(
                    'category',
                    fn ($q) => $q->where('slug', $request->category)
                );
            })
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('venue', 'like', "%{$search}%");
                });
            });

        $counts = [
            'all' => (clone $base)->count(),
            'upcoming' => (clone $base)->upcomingOrOngoing()->count(),
            'past' => (clone $base)->past()->count(),
        ];

        $now = now();

        $events = (clone $base)
            ->with('category')
            ->withCount('registrations')
            ->when(
                $status === 'upcoming',
                fn ($query) => $query->upcomingOrOngoing()
            )
            ->when(
                $status === 'past',
                fn ($query) => $query->past()
            )
            ->orderByRaw(
                'CASE WHEN COALESCE(ends_at, starts_at) >= ? THEN 0 ELSE 1 END',
                [$now]
            )
            ->orderByRaw(
                'CASE WHEN COALESCE(ends_at, starts_at) >= ? THEN starts_at END ASC',
                [$now]
            )
            ->orderByDesc('starts_at')
            ->paginate(9)
            ->withQueryString();

        $categories = CmsEventCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('cms.pages.events.index', compact(
            'events',
            'categories',
            'counts',
            'status'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Registration Form + AJAX Member Search
    |--------------------------------------------------------------------------
    */

    public function register(
        Request $request,
        CmsEvent $event
    ): View|RedirectResponse|JsonResponse {
        abort_unless($event->is_active, 404);

        if ($error = $this->registrationClosedReason($event)) {
            if ($request->boolean('ajax')) {
                return response()->json([
                    'message' => $error,
                ], 403);
            }

            return redirect()
                ->route('events.index')
                ->with('error', $error);
        }

        /*
         * AJAX member search.
         * Same registration URL; no separate search route.
         */
        if ($request->boolean('ajax')) {
            $validated = $request->validate([
                'q' => ['required', 'string', 'min:3', 'max:100'],
            ]);

            $search = addcslashes(trim($validated['q']), '%_\\');

            $members = $this->eligibleMembers()
                ->where(function ($query) use ($search) {
                    $query->where(
                        'full_name',
                        'like',
                        '%' . $search . '%'
                    )->orWhere(
                        'membership_number',
                        'like',
                        $search . '%'
                    );
                })
                ->orderBy('full_name')
                ->limit(8)
                ->get([
                    'id',
                    'full_name',
                    'membership_number',
                    'mobile',
                    'email',
                    'present_address',
                ])
                ->map(fn (User $member) => [
                    'id' => $member->id,
                    'full_name' => $member->full_name,
                    'membership_number' => $member->membership_number,
                    'mobile' => $member->mobile,
                    'email' => $member->email,
                    'address' => $member->present_address,
                ]);

            return response()
                ->json($members)
                ->header('Cache-Control', 'no-store');
        }

        $event->load('category');

        $member = null;

        if ($request->filled('member_id')) {
            $member = $this->eligibleMembers()
                ->whereKey($request->integer('member_id'))
                ->first();
        }

        $alreadyRegistered = $member
            ? $event->registrations()
                ->where('user_id', $member->id)
                ->exists()
            : false;

        return view('cms.pages.events.register', compact(
            'event',
            'member',
            'alreadyRegistered'
        ));
    }

    public function store(Request $request, CmsEvent $event): RedirectResponse
    {
        abort_unless($event->is_active, 404);

        if (! $event->registration_enabled) {
            return redirect()
                ->route('events.index')
                ->with('error', 'Registration is not available for this event.');
        }

        $validated = $request->validate([
            'member_id' => ['required', 'integer'],
            'address' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $registration = DB::transaction(function () use (
            $event,
            $validated
        ) {
            $lockedEvent = CmsEvent::query()
                ->whereKey($event->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($error = $this->registrationClosedReason(
                $lockedEvent,
                checkLimit: false
            )) {
                throw ValidationException::withMessages([
                    'registration' => $error,
                ]);
            }

            $member = $this->eligibleMembers()
                ->whereKey($validated['member_id'])
                ->first();

            if (! $member) {
                throw ValidationException::withMessages([
                    'member_id' => 'Only approved members of the Bar Association can register for events.',
                ]);
            }

            /*
            * Prevent duplicate registration.
            */
            $existing = $lockedEvent->registrations()
                ->where('user_id', $member->id)
                ->first();

            if ($existing) {
                return $existing;
            }

            /*
            * Check event capacity.
            */
            if (
                $lockedEvent->registration_limit !== null &&
                $lockedEvent->registrations()->count() >=
                    $lockedEvent->registration_limit
            ) {
                throw ValidationException::withMessages([
                    'registration' => 'Registration limit has been reached.',
                ]);
            }

            /*
            * Determine registration status.
            */
            $fee = (float) $lockedEvent->registration_fee;

            $isFree = $fee <= 0;

            $status = $isFree
                ? 'approved'
                : 'pending_payment';

            /*
            * Create registration.
            */
            return CmsEventRegistration::create([
                'event_id' => $lockedEvent->id,
                'user_id' => $member->id,
                'registration_no' => 'EVT-' . strtoupper(Str::random(8)),
                'token' => Str::random(64),
                'fee_amount' => $fee,
                'status' => $status,
                'address' => $validated['address'],
                'registered_at' => now(),

                // Free registration is automatically approved.
                'confirmed_at' => $isFree ? now() : null,
            ]);
        }, 3);

        /*
        * Existing registration.
        */
        if (! $registration->wasRecentlyCreated) {
            if ($registration->status === 'pending_payment') {
                return redirect()
                    ->route(
                        'events.registrations.payment',
                        $registration->token
                    );
            }

            return redirect()
                ->route(
                    'events.registrations.show',
                    $registration->token
                )
                ->with(
                    'info',
                    'You are already registered for this event.'
                );
        }

        /*
        * Newly created paid registration.
        */
        if ($registration->status === 'pending_payment') {
            return redirect()
                ->route(
                    'events.registrations.payment',
                    $registration->token
                )
                ->with(
                    'success',
                    'Registration created successfully. Please complete your payment.'
                );
        }

        /*
        * Newly created free registration.
        */
        return redirect()
            ->route(
                'events.registrations.show',
                $registration->token
            )
            ->with(
                'success',
                'Free registration completed successfully. Your registration has been automatically approved.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Payment Page
    |--------------------------------------------------------------------------
    */

    public function payment(
        CmsEventRegistration $registration
    ): View|RedirectResponse {
        if ($registration->status !== 'pending_payment') {
            return redirect()
                ->route(
                    'events.registrations.show',
                    $registration->token
                );
        }

        $registration->load('event');

        $paymentGateways = PaymentGateway::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('cms.pages.events.payment', compact(
            'registration',
            'paymentGateways'
        ));
    }

    /*
    |--------------------------------------------------------------------------
    | Submit Payment
    |--------------------------------------------------------------------------
    */

    public function submitPayment(
        Request $request,
        CmsEventRegistration $registration
    ): RedirectResponse {
        if ($registration->status !== 'pending_payment') {
            return redirect()
                ->route('events.registrations.show', $registration->token)
                ->with('error', 'This registration is not awaiting payment.');
        }

        $gateway = PaymentGateway::query()
            ->where('is_active', true)
            ->find($request->input('payment_gateway_id'));

        if (! $gateway) {
            throw ValidationException::withMessages([
                'payment_gateway_id' => 'The selected payment gateway is unavailable.',
            ]);
        }

        $isCash = strtolower($gateway->type ?? '') === 'cash';

        $validated = $request->validate([
            'payment_gateway_id' => [
                'required',
                'integer',
                'exists:payment_gateways,id',
            ],
            'sender_mobile' => [
                $isCash ? 'nullable' : 'required',
                'string',
                'max:100',
            ],
            'trx_id' => [
                $isCash ? 'nullable' : 'required',
                'string',
                'min:4',
                'max:150',
                'regex:/^[A-Za-z0-9_-]+$/',
            ],
            'receipt' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:5120',
            ],
        ]);

        $trxId = $isCash
            ? 'CASH-' . Str::upper(Str::random(8))
            : trim($validated['trx_id']);

        $receiptPath = null;

        try {
            $receiptPath = $request->hasFile('receipt')
                ? $request->file('receipt')->store(
                    'transactions/receipts',
                    'public'
                )
                : null;

            DB::transaction(function () use (
                $registration,
                $gateway,
                $isCash,
                $validated,
                $trxId,
                $receiptPath
            ): void {
                $locked = CmsEventRegistration::query()
                    ->whereKey($registration->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($locked->status !== 'pending_payment') {
                    throw ValidationException::withMessages([
                        'registration' => 'This registration is not awaiting payment.',
                    ]);
                }

                $existingPayment = Transaction::query()
                    ->where('event_reg_id', $locked->id)
                    ->whereIn('status', ['pending', 'approved'])
                    ->exists();

                if ($existingPayment) {
                    throw ValidationException::withMessages([
                        'registration' => 'A payment is already submitted for this registration.',
                    ]);
                }

                // Prevent duplicate transaction IDs.
                $duplicateTrx = Transaction::query()
                    ->where('trx_id', $trxId)
                    ->exists();

                if ($duplicateTrx) {
                    throw ValidationException::withMessages([
                        'trx_id' => 'This transaction ID has already been used.',
                    ]);
                }

                $category = TransactionCategory::query()
                    ->where('slug', 'event-registration')
                    ->where('type', 'income')
                    ->where('is_active', true)
                    ->first();

                if (! $category) {
                    throw ValidationException::withMessages([
                        'payment_gateway_id' => 'Event Registration income category is not configured.',
                    ]);
                }

                // Create a pending transaction.
                Transaction::create([
                    'event_reg_id' => $locked->id,
                    'invoice_id' => null,
                    'invoice_item_id' => null,
                    'order_id' => null,

                    'user_id' => $locked->user_id,
                    'category_id' => $category->id,
                    'payment_gateway_id' => $gateway->id,

                    'trx_id' => $trxId,
                    'sender_mobile' => $isCash
                        ? 'N/A'
                        : $validated['sender_mobile'],

                    'amount' => $locked->fee_amount,

                    'status' => 'pending',
                    'source' => 'member',
                    'recorded_by' => $locked->user_id,

                    'verified_by' => null,
                    'verified_at' => null,
                    'rejection_reason' => null,

                    'receipt_path' => $receiptPath,
                    'submitted_at' => now(),
                ]);

                // Wait for admin verification.
                $locked->update([
                    'status' => 'pending_verification',
                    'rejection_reason' => null,
                ]);
            }, 3);

        } catch (Throwable $e) {
            if ($receiptPath) {
                Storage::disk('public')->delete($receiptPath);
            }

            throw $e;
        }

        return redirect()
            ->route('events.registrations.show', $registration->token)
            ->with(
                'success',
                'Payment submitted successfully. Your payment is awaiting verification.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Registration Status
    |--------------------------------------------------------------------------
    */

    public function show(
        CmsEventRegistration $registration
    ): View {
        $registration->load('event');

        return view(
            'cms.pages.events.registration-status',
            compact('registration')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Eligible Members
    |--------------------------------------------------------------------------
    */

    private function eligibleMembers(): Builder
    {
        return User::query()
            ->active()
            ->members()
            ->where('approval_status', 'approved');
    }

    /*
    |--------------------------------------------------------------------------
    | Registration Availability
    |--------------------------------------------------------------------------
    */

    private function registrationClosedReason(
        CmsEvent $event,
        bool $checkLimit = true
    ): ?string {
        if (!$event->registration_enabled) {
            return 'Registration is not available for this event.';
        }

        if (
            $event->registration_deadline &&
            $event->registration_deadline->isPast()
        ) {
            return 'The registration deadline has passed.';
        }

        if ($event->isPast()) {
            return 'This event has already taken place.';
        }

        if (
            $checkLimit &&
            $event->registration_limit !== null &&
            $event->registrations()->count() >= $event->registration_limit
        ) {
            return 'Registration is full for this event.';
        }

        return null;
    }
}
