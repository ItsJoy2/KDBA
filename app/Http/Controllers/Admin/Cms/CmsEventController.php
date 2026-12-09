<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CmsEventRequest;
use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsEventCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;
use RuntimeException;
use Illuminate\View\View;

class CmsEventController extends Controller
{
    public function index(Request $request): View
    {
        $events = CmsEvent::query()
            ->with('category:id,name')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('category_id'), function ($query) use ($request) {
                $query->where('category_id', $request->integer('category_id'));
            })
            ->when($request->input('status') === 'active', function ($query) {
                $query->where('is_active', true);
            })
            ->when($request->input('status') === 'inactive', function ($query) {
                $query->where('is_active', false);
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        $categories = CmsEventCategory::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.cms.events.index', compact(
            'events',
            'categories'
        ));
    }

    public function create(): View
    {
        $categories = CmsEventCategory::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.cms.events.create', compact('categories'));
    }

    public function store(CmsEventRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('cms/events', 'public');
        }

        $data['created_by'] = auth()->id();

        $data['registration_enabled'] = $request->boolean('registration_enabled');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        // Store fee only when registration is enabled.
        $data['registration_fee'] = $data['registration_enabled']
            ? ($data['registration_fee'] ?? 0)
            : 0;

        if (!$data['registration_enabled']) {
            $data['registration_limit'] = null;
            $data['registration_deadline'] = null;
        }

        CmsEvent::create($data);

        return redirect()
            ->route('admin.cms.events.index')
            ->with('success', 'Event created successfully.');
    }

    public function edit(CmsEvent $event): View
    {
        $categories = CmsEventCategory::query()
            ->where('is_active', true)
            ->orWhere('id', $event->category_id)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('admin.cms.events.edit', compact(
            'event',
            'categories'
        ));
    }

    public function update(
        CmsEventRequest $request,
        CmsEvent $event
    ): RedirectResponse {
        $data = $request->validated();

        $oldImage = $event->featured_image;

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('cms/events', 'public');
        } else {
            unset($data['featured_image']);
        }

        $data['registration_enabled'] = $request->boolean('registration_enabled');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        // Store fee only when registration is enabled.
        $data['registration_fee'] = $data['registration_enabled']
            ? ($data['registration_fee'] ?? 0)
            : 0;

        if (!$data['registration_enabled']) {
            $data['registration_limit'] = null;
            $data['registration_deadline'] = null;
        }

        $event->update($data);

        // Delete the previous image only after successful update.
        if ($request->hasFile('featured_image') && $oldImage) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()
            ->route('admin.cms.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(CmsEvent $event): RedirectResponse
    {
        if ($event->registrations()->exists()) {
            return redirect()
                ->route('admin.cms.events.index')
                ->with(
                    'error',
                    'This event cannot be deleted because registrations already exist.'
                );
        }

        $image = $event->featured_image;

        $event->delete();

        if ($image) {
            Storage::disk('public')->delete($image);
        }

        return redirect()
            ->route('admin.cms.events.index')
            ->with('success', 'Event deleted successfully.');
    }

    public function show(CmsEvent $event): View
    {
        $event->load('category:id,name');

        $registrations = $event->registrations()
            ->with([
                'user:id,full_name,mobile,email,membership_number',
            ])
            ->latest('id')
            ->paginate(20);

        return view('admin.cms.events.show', compact(
            'event',
            'registrations'
        ));
    }



    /**
     * Export all event registrations as PDF.
     */
    public function exportPdf(CmsEvent $event): Response
    {
        // Load all registrations with member information.
        $registrations = $event->registrations()
            ->with([
                'user:id,full_name,mobile,email,membership_number',
            ])
            ->orderBy('id')
            ->get();

        // Create mPDF temporary directory.
        $tempDir = storage_path('app/mpdf');

        if (! is_dir($tempDir)) {
            if (! mkdir($tempDir, 0755, true) && ! is_dir($tempDir)) {
                throw new RuntimeException(
                    'Unable to create mPDF temporary directory.'
                );
            }
        }

        if (! is_writable($tempDir)) {
            throw new RuntimeException(
                'mPDF temporary directory is not writable: ' . $tempDir
            );
        }

        // Use the same default font configuration as Member Directory PDF.
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 8,
            'margin_right' => 8,
            'margin_top' => 12,
            'margin_bottom' => 12,
            'tempDir' => $tempDir,
        ]);

        // PDF metadata.
        $mpdf->SetTitle('Event Registration - ' . $event->title);
        $mpdf->SetAuthor('Khagrachari District Bar Association');
        $mpdf->SetCreator('KDBA CMS');

        // Render Blade template.
        $html = view('admin.cms.events.exports.registrations-pdf', [
            'event' => $event,
            'registrations' => $registrations,
        ])->render();

        // Generate PDF.
        $mpdf->WriteHTML($html);

        $filename = 'event-registrations-' . $event->id . '.pdf';

        $pdfContent = $mpdf->Output(
            $filename,
            \Mpdf\Output\Destination::STRING_RETURN
        );

        return response($pdfContent, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($pdfContent),
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }



    /**
     * Export all event registrations as CSV.
     */
    public function exportCsv(CmsEvent $event): StreamedResponse
    {
        $registrations = $event->registrations()
            ->with([
                'user:id,full_name,mobile,email,membership_number',
            ])
            ->orderBy('id')
            ->get();

        $filename = 'event-registrations-' . $event->id . '.csv';

        return response()->streamDownload(function () use ($registrations) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM ensures Bengali text displays correctly in Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Registration No.',
                'Member ID',
                'Member Name',
                'Mobile',
                'Email',
                'Membership No.',
                'Fee',
                'Registration Date',
                'Status',
            ]);

            foreach ($registrations as $registration) {
                $member = $registration->user;

                $values = [
                    $registration->registration_no,
                    $member?->id,
                    $member?->full_name,
                    $member?->mobile,
                    $member?->email,
                    $member?->membership_number,
                    number_format((float) $registration->fee_amount, 2, '.', ''),
                    $registration->registered_at?->format('d-m-Y h:i A')
                        ?? $registration->created_at?->format('d-m-Y h:i A'),
                    ucwords(str_replace('_', ' ', $registration->status)),
                ];

                // Prevent spreadsheet formula injection in text values.
                $values = array_map(function ($value) {
                    $value = (string) ($value ?? '');

                    if (preg_match('/^[\s]*[=+\-@]/u', $value)) {
                        return "'" . $value;
                    }

                    return $value;
                }, $values);

                fputcsv($handle, $values);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
