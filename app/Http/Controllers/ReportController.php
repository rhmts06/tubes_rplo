<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public const RANGES = [
        'today' => 'Hari ini',
        'week' => '7 hari',
        'month' => 'Bulan ini',
        'custom' => 'Pilih tanggal',
    ];

    public function index(Request $request): View
    {
        $range = $request->query('range', 'today');
        if (! array_key_exists($range, self::RANGES)) {
            $range = 'today';
        }

        [$from, $to] = $this->period($range, $request);

        $base = Transaction::whereBetween('created_at', [$from, $to]);

        $summary = [
            'count' => (clone $base)->count(),
            'total' => (int) (clone $base)->sum('total'),
            'cash' => (int) (clone $base)->where('payment_method', Transaction::CASH)->sum('total'),
            'debt' => (int) (clone $base)->where('payment_method', Transaction::DEBT)->sum('total'),
            'qris' => (int) (clone $base)->where('payment_method', Transaction::QRIS)->sum('total'),
            'cost' => (int) (clone $base)->sum('total_cost'),
        ];
        $summary['profit'] = $summary['total'] - $summary['cost'];

        // Filter metode pembayaran (semua / tunai / utang)
        $method = $this->paymentMethod($request);

        $methodCounts = [
            'all' => $summary['count'],
            Transaction::CASH => (clone $base)->where('payment_method', Transaction::CASH)->count(),
            Transaction::DEBT => (clone $base)->where('payment_method', Transaction::DEBT)->count(),
            Transaction::QRIS => (clone $base)->where('payment_method', Transaction::QRIS)->count(),
        ];

        $trxQuery = (clone $base);
        if ($method !== 'all') {
            $trxQuery->where('payment_method', $method);
        }

        $transactions = $trxQuery
            ->with('items')
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('reports.index', [
            'ranges' => self::RANGES,
            'range' => $range,
            'from' => $from,
            'to' => $to,
            'summary' => $summary,
            'transactions' => $transactions,
            'method' => $method,
            'methodCounts' => $methodCounts,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $range = $request->query('range', 'today');
        if (! array_key_exists($range, self::RANGES)) {
            $range = 'today';
        }

        [$from, $to] = $this->period($range, $request);
        $method = $this->paymentMethod($request);
        $filename = sprintf('laporan-%s-sampai-%s.csv', $from->toDateString(), $to->toDateString());

        return response()->streamDownload(function () use ($from, $to, $method): void {
            $output = fopen('php://output', 'w');
            if ($output === false) {
                throw new \RuntimeException('Tidak dapat membuka output laporan CSV.');
            }

            fwrite($output, "\xEF\xBB\xBF");
            fputcsv($output, [
                'Kode transaksi',
                'Tanggal dan waktu',
                'Metode pembayaran',
                'Nama pelanggan',
                'Nama produk',
                'Jumlah',
                'Harga satuan',
                'Modal barang',
                'Subtotal barang',
                'Total transaksi',
                'Total modal transaksi',
                'Laba kotor transaksi',
            ], ',', '"', '');

            $transactions = Transaction::query()
                ->whereBetween('created_at', [$from, $to])
                ->when($method !== 'all', fn ($query) => $query->where('payment_method', $method))
                ->with('items')
                ->latest();

            $transactions->chunk(200, function ($batch) use ($output): void {
                foreach ($batch as $transaction) {
                    if ($transaction->items->isEmpty()) {
                        fputcsv($output, [
                            $this->csvText($transaction->code),
                            $transaction->created_at->format('Y-m-d H:i:s'),
                            $this->csvText($transaction->method_label),
                            $this->csvText($transaction->customer_name ?? ''),
                            '',
                            '',
                            '',
                            '',
                            '',
                            $transaction->total,
                            $transaction->total_cost,
                            $transaction->profit,
                        ], ',', '"', '');

                        continue;
                    }

                    foreach ($transaction->items as $item) {
                        fputcsv($output, [
                            $this->csvText($transaction->code),
                            $transaction->created_at->format('Y-m-d H:i:s'),
                            $this->csvText($transaction->method_label),
                            $this->csvText($transaction->customer_name ?? ''),
                            $this->csvText($item->product_name),
                            $item->quantity,
                            $item->price,
                            $item->cost_price * $item->quantity,
                            $item->subtotal,
                            $transaction->total,
                            $transaction->total_cost,
                            $transaction->profit,
                        ], ',', '"', '');
                    }
                }
            });

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function printPdf(Request $request): View
    {
        $range = $request->query('range', 'today');
        if (! array_key_exists($range, self::RANGES)) {
            $range = 'today';
        }

        [$from, $to] = $this->period($range, $request);
        $method = $this->paymentMethod($request);
        $transactionsQuery = Transaction::query()
            ->whereBetween('created_at', [$from, $to])
            ->when($method !== 'all', fn ($query) => $query->where('payment_method', $method));

        $summary = [
            'count' => (clone $transactionsQuery)->count(),
            'total' => (int) (clone $transactionsQuery)->sum('total'),
            'cost' => (int) (clone $transactionsQuery)->sum('total_cost'),
        ];
        $summary['profit'] = $summary['total'] - $summary['cost'];

        return view('reports.pdf', [
            'from' => $from,
            'to' => $to,
            'method' => $method,
            'summary' => $summary,
            'transactions' => $transactionsQuery->with('items')->latest()->get(),
        ]);
    }

    public function settle(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'payment_method' => ['nullable', Rule::in([Transaction::CASH, Transaction::DEBT, Transaction::QRIS])],
            'customer_name' => ['nullable', 'string', 'max:100'],
        ]);

        // Jika hanya mengedit nama pelanggan yang mengutang
        if ($request->has('customer_name') && ! $request->filled('payment_method')) {
            $newName = trim((string) ($validated['customer_name'] ?? ''));
            $transaction->update([
                'customer_name' => $newName !== '' ? $newName : null,
            ]);

            return back()->with(
                'success',
                $newName !== ''
                    ? "Nama pengutang pada transaksi {$transaction->code} berhasil diperbarui menjadi {$newName}."
                    : "Nama pengutang pada transaksi {$transaction->code} berhasil dikosongkan."
            );
        }

        $wasDebt = $transaction->payment_method === Transaction::DEBT;
        $newMethod = $validated['payment_method'] ?? $transaction->payment_method;

        $payload = [
            'payment_method' => $newMethod,
        ];

        if ($request->has('customer_name')) {
            $newName = trim((string) ($validated['customer_name'] ?? ''));
            $payload['customer_name'] = $newName !== '' ? $newName : null;
        }

        $transaction->update($payload);

        if ($wasDebt && in_array($newMethod, [Transaction::CASH, Transaction::QRIS], true)) {
            return back()->with(
                'success',
                "Status utang transaksi {$transaction->code} berhasil dilunasi melalui {$transaction->method_label}."
            );
        }

        return back()->with(
            'success',
            "Metode pembayaran transaksi {$transaction->code} berhasil diubah menjadi {$transaction->method_label}."
        );
    }

    /** @return array{0: Carbon, 1: Carbon} */
    private function period(string $range, Request $request): array
    {
        return match ($range) {
            'week' => [now()->subDays(6)->startOfDay(), now()->endOfDay()],
            'month' => [now()->startOfMonth(), now()->endOfDay()],
            'custom' => $this->customPeriod($request),
            default => [now()->startOfDay(), now()->endOfDay()],
        };
    }

    private function customPeriod(Request $request): array
    {
        $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = $request->filled('from') ? Carbon::parse($request->query('from'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->query('to'))->endOfDay() : now()->endOfDay();

        return [$from, $to];
    }

    private function paymentMethod(Request $request): string
    {
        $method = $request->query('metode', $request->query('payment_method', $request->query('method', 'all')));

        return in_array($method, ['all', Transaction::CASH, Transaction::DEBT, Transaction::QRIS], true) ? $method : 'all';
    }

    private function csvText(string $value): string
    {
        return preg_match('/^[\x00-\x20]*[=+\-@]/', $value) === 1 ? "'".$value : $value;
    }
}
