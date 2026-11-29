<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\TransactionCategory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Mpdf\Mpdf;
use Mpdf\Output\Destination;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialLedgerController extends Controller
{
    /**
     * Display financial ledger.
     */
    public function index(Request $request): View
    {
        $filters = $this->validatedFilters($request);

        $transactions = $this->filteredQuery($filters)
            ->paginate(20)
            ->withQueryString();

        $categories = TransactionCategory::query()
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        return view('admin.finance.transactions.index', compact(
            'transactions',
            'categories',
            'filters'
        ));
    }

    /**
     * Export filtered financial ledger as CSV.
     */
    public function exportCsv(Request $request): StreamedResponse
    {
        $filters = $this->validatedFilters($request);

        $transactions = $this->filteredQuery($filters)->get();

        $rows = $this->buildExportRows($transactions);

        $filename = 'financial-ledger-' . now()->format('Y-m-d-His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for Microsoft Excel compatibility.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Date',
                'Member Name',
                'Membership No',
                'Transaction Type',
                'Category',
                'Payment Gateway',
                'TRX ID',
                'Quantity',
                'Unit Price',
                'Amount',
                'Status',
            ]);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row['date'],
                    $row['member_name'],
                    $row['membership_number'],
                    $row['transaction_type'],
                    $row['category'],
                    $row['payment_gateway'],
                    $row['trx_id'],
                    $row['quantity'],
                    $row['unit_price'],
                    $row['amount'],
                    $row['status'],
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export filtered financial ledger as PDF using mPDF.
     */
    public function exportPdf(Request $request)
    {
        $filters = $this->validatedFilters($request);

        $transactions = $this->filteredQuery($filters)->get();

        $rows = $this->buildExportRows($transactions);

        $totalIncome = $rows
            ->where('transaction_type', 'income')
            ->sum('amount');

        $totalExpense = $rows
            ->where('transaction_type', 'expense')
            ->sum('amount');

        $totalAmount = $rows->sum('amount');

        $html = view(
            'admin.finance.transactions.export-pdf',
            compact(
                'rows',
                'filters',
                'totalIncome',
                'totalExpense',
                'totalAmount'
            )
        )->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 8,
            'margin_right' => 8,
            'margin_top' => 10,
            'margin_bottom' => 10,
            'margin_header' => 5,
            'margin_footer' => 5,
            'default_font' => 'dejavusans',
            'tempDir' => storage_path('app/mpdf'),
        ]);

        $mpdf->SetTitle('Financial Ledger Report');
        $mpdf->SetAuthor('Khagrachari District Bar Association');
        $mpdf->SetDisplayMode('fullpage');

        $mpdf->WriteHTML($html);

        $filename = 'financial-ledger-' . now()->format('Y-m-d-His') . '.pdf';

        return response(
            $mpdf->Output($filename, Destination::STRING_RETURN),
            200,
            [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                'Cache-Control' => 'private, max-age=0, must-revalidate',
            ]
        );
    }

    /**
     * Validate index and export filters.
     */
    private function validatedFilters(Request $request): array
    {
        return $request->validate([
            'type' => [
                'nullable',
                'in:income,expense',
            ],
            'status' => [
                'nullable',
                'in:pending,approved,rejected',
            ],
            'category_id' => [
                'nullable',
                'integer',
                'exists:transaction_categories,id',
            ],
            'date_from' => [
                'nullable',
                'date',
            ],
            'date_to' => [
                'nullable',
                'date',
                'after_or_equal:date_from',
            ],
        ]);
    }

    /**
     * Common filtered transaction query.
     */
    private function filteredQuery(array $filters): Builder
    {
        return Transaction::query()
            ->with([
                'user:id,full_name,membership_number',
                'category:id,name,type',
                'invoice.items',
                'order.items',
                'paymentGateway:id,name',
                'vakalatnamaStickerOrder:id,transaction_id,order_number',
            ])
            ->when(
                !empty($filters['category_id']),
                fn (Builder $query) => $query->where(
                    'category_id',
                    $filters['category_id']
                )
            )
            ->when(
                !empty($filters['status']),
                fn (Builder $query) => $query->where(
                    'status',
                    $filters['status']
                )
            )
            ->when(
                !empty($filters['type']),
                fn (Builder $query) => $query->whereHas(
                    'category',
                    fn (Builder $categoryQuery) => $categoryQuery->where(
                        'type',
                        $filters['type']
                    )
                )
            )
            ->when(
                !empty($filters['date_from']),
                fn (Builder $query) => $query->whereDate(
                    'created_at',
                    '>=',
                    $filters['date_from']
                )
            )
            ->when(
                !empty($filters['date_to']),
                fn (Builder $query) => $query->whereDate(
                    'created_at',
                    '<=',
                    $filters['date_to']
                )
            )
            ->latest('created_at')
            ->latest('id');
    }

    private function buildExportRows(Collection $transactions): Collection
    {
        $rows = collect();

        foreach ($transactions as $transaction) {
            $member = $transaction->user;

            $common = [
                'date' => $transaction->created_at?->format('d-m-Y H:i'),
                'member_name' => $member?->full_name ?? 'N/A',
                'membership_number' => $member?->membership_number ?? 'N/A',
                'category' => $transaction->category?->name ?? 'N/A',
                'payment_gateway' => $transaction->paymentGateway?->name ?? 'N/A',
                'trx_id' => $transaction->trx_id ?? 'N/A',
                'status' => ucfirst($transaction->status ?? 'N/A'),
                'transaction_type' => $transaction->category?->type ?? 'N/A',
            ];

            /*
            * Invoice: Export individual invoice items.
            */
            if ($transaction->invoice) {
                foreach ($transaction->invoice->items as $item) {
                    $quantity = (float) ($item->quantity ?? 1);
                    $unitPrice = (float) ($item->unit_amount ?? $item->amount ?? 0);

                    $itemName = $item->title
                        ?? $item->name
                        ?? $item->description
                        ?? 'Invoice Item';

                    
                    $itemName = trim(
                        preg_replace('/\b(annual|monthly)\b/i', '', $itemName)
                    );

                    $rows->push(array_merge($common, [
                        'category' => $itemName !== '' ? $itemName : 'Invoice Item',
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'amount' => (float) ($item->amount ?? 0),
                    ]));
                }

                continue;
            }

            /*
            * Order: Export individual order items.
            */
            if ($transaction->order) {
                foreach ($transaction->order->items as $item) {
                    $quantity = (float) ($item->quantity ?? 1);

                    $unitPrice = (float) (
                        $item->unit_price
                        ?? $item->price
                        ?? 0
                    );

                    $rows->push(array_merge($common, [
                        'category' => $item->product_name
                            ?? $item->name
                            ?? 'Order Item',

                        'quantity' => $quantity,

                        'unit_price' => $unitPrice,

                        'amount' => (float) (
                            $item->total
                            ?? $item->total_price
                            ?? ($unitPrice * $quantity)
                        ),
                    ]));
                }

                continue;
            }

            /*
            * Normal transaction.
            */
            $rows->push(array_merge($common, [
                'quantity' => 1,
                'unit_price' => (float) $transaction->amount,
                'amount' => (float) $transaction->amount,
            ]));
        }

        return $rows;
    }

}
