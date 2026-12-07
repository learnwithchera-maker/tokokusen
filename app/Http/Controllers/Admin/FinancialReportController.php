<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FinancialTransaction;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FinancialReportController extends Controller
{
    /**
     * Display financial summary KPIs, filterable ledger, and manual transaction form.
     */
    public function index(Request $request): View
    {
        $type = (string) $request->query('jenis', 'semua');
        $from = $request->query('dari');
        $to = $request->query('sampai');

        $baseQuery = FinancialTransaction::query()
            ->with('order')
            ->when($from, fn ($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('transaction_date', '<=', $to));

        $totalPemasukan = (int) (clone $baseQuery)->where('type', 'pemasukan')->sum('amount');
        $totalPengeluaran = (int) (clone $baseQuery)->where('type', 'pengeluaran')->sum('amount');
        $labaBersih = $totalPemasukan - $totalPengeluaran;

        $transactions = (clone $baseQuery)
            ->when(in_array($type, ['pemasukan', 'pengeluaran'], true), fn ($q) => $q->where('type', $type))
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->get();

        // Outstanding receivables on active confirmed orders (not rejected & not completed)
        $piutangPesanan = (int) Order::query()
            ->whereIn('status', [
                Order::STATUS_MENUNGGU_DP,
                Order::STATUS_VERIFIKASI_DP,
                Order::STATUS_DIKERJAKAN,
                Order::STATUS_FINISHING,
                Order::STATUS_SIAP_KIRIM,
            ])
            ->get()
            ->sum(function (Order $order): int {
                $paid = (int) FinancialTransaction::query()
                    ->where('order_id', $order->id)
                    ->where('type', 'pemasukan')
                    ->sum('amount');

                return max(0, $order->total_price - $paid);
            });

        return view('admin.laporan-keuangan', [
            'transactions' => $transactions,
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'labaBersih' => $labaBersih,
            'piutangPesanan' => $piutangPesanan,
            'type' => $type,
            'from' => $from,
            'to' => $to,
        ]);
    }

    /**
     * Store a manual financial income or workshop expense record.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:pemasukan,pengeluaran'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'integer', 'min:1000'],
            'transaction_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:transfer,tunai,qris'],
        ], [
            'type.required' => 'Jenis transaksi wajib dipilih.',
            'category.required' => 'Kategori transaksi wajib diisi.',
            'description.required' => 'Keterangan transaksi wajib diisi.',
            'amount.required' => 'Nominal wajib diisi.',
            'amount.min' => 'Nominal minimal Rp 1.000.',
            'transaction_date.required' => 'Tanggal transaksi wajib diisi.',
        ]);

        FinancialTransaction::query()->create([
            'transaction_code' => FinancialTransaction::generateTransactionCode(),
            'type' => $validated['type'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'amount' => (int) $validated['amount'],
            'transaction_date' => $validated['transaction_date'],
            'payment_method' => $validated['payment_method'],
            'created_by' => Auth::id(),
        ]);

        return back()->with('success', 'Catatan transaksi keuangan berhasil disimpan.');
    }

    /**
     * Remove a financial transaction record.
     */
    public function destroy(FinancialTransaction $transaction): RedirectResponse
    {
        $code = $transaction->transaction_code;
        $transaction->delete();

        return back()->with('success', "Transaksi {$code} berhasil dihapus.");
    }

    /**
     * Export filtered financial report to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $type = (string) $request->query('jenis', 'semua');
        $from = $request->query('dari');
        $to = $request->query('sampai');

        $rows = FinancialTransaction::query()
            ->with('order')
            ->when($from, fn ($q) => $q->whereDate('transaction_date', '>=', $from))
            ->when($to, fn ($q) => $q->whereDate('transaction_date', '<=', $to))
            ->when(in_array($type, ['pemasukan', 'pengeluaran'], true), fn ($q) => $q->where('type', $type))
            ->orderByDesc('transaction_date')
            ->get();

        $filename = 'laporan-keuangan-nur-jaya-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Kode Transaksi', 'Tanggal', 'Jenis', 'Kategori', 'Keterangan', 'Kode Pesanan', 'Metode', 'Nominal (Rp)']);

            foreach ($rows as $row) {
                fputcsv($handle, [
                    $row->transaction_code,
                    $row->transaction_date?->format('Y-m-d'),
                    ucfirst($row->type),
                    $row->category,
                    $row->description,
                    $row->order?->order_code ?? '-',
                    ucfirst($row->payment_method),
                    $row->amount,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
