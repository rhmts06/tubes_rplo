<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Rekap laporan {{ $from->toDateString() }} - {{ $to->toDateString() }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 32px;
            color: #17251d;
            background: #f4f7f5;
            font: 14px/1.5 Arial, sans-serif;
        }
        .sheet {
            max-width: 1000px;
            margin: 0 auto;
            padding: 36px;
            background: #fff;
            border: 1px solid #e0e8e2;
            border-radius: 12px;
        }
        .toolbar {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin: 0 auto 16px;
            max-width: 1000px;
        }
        .toolbar-button {
            display: inline-flex;
            align-items: center;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 8px;
            font: inherit;
            font-weight: 700;
            cursor: pointer;
            text-decoration: none;
        }
        .cancel-button {
            border-color: #e0e8e2;
            background: #fff;
            color: #33443a;
        }
        .print-button {
            background: #1b7f4b;
            color: #fff;
        }
        h1 { margin: 0; font-size: 24px; }
        .subtitle { margin-top: 4px; color: #5d6f64; }
        .meta { margin-top: 20px; color: #5d6f64; }
        .summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            margin: 24px 0;
            border: 1px solid #e0e8e2;
            border-radius: 8px;
        }
        .summary > div { padding: 14px; border-left: 1px solid #e0e8e2; }
        .summary > div:first-child { border-left: 0; }
        .summary span { display: block; color: #5d6f64; font-size: 12px; }
        .summary strong { display: block; margin-top: 4px; font-size: 17px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 9px 8px; border-bottom: 1px solid #e0e8e2; text-align: left; }
        th { background: #f4f7f5; font-size: 12px; }
        td.number, th.number { text-align: right; white-space: nowrap; }
        .empty { padding: 28px 8px; text-align: center; color: #5d6f64; }
        @page { size: A4 landscape; margin: 14mm; }
        @media print {
            body { padding: 0; background: #fff; font-size: 11px; }
            .sheet { max-width: none; padding: 0; border: 0; border-radius: 0; }
            .toolbar { display: none; }
            .summary { margin: 16px 0; }
            .summary > div { padding: 10px; }
            th, td { padding: 6px; }
            thead { display: table-header-group; }
            tr { break-inside: avoid; }
        }
        @media screen and (max-width: 680px) {
            body { padding: 12px; }
            .sheet { padding: 18px; }
            .summary { grid-template-columns: repeat(2, 1fr); }
            .summary > div:nth-child(3) { border-left: 0; }
            .summary > div:nth-child(n + 3) { border-top: 1px solid #e0e8e2; }
            .table-wrap { overflow-x: auto; }
            table { min-width: 700px; }
        }
    </style>
</head>
<body>
    <div class="toolbar">
        <a class="toolbar-button cancel-button" href="{{ route('reports.index', request()->query()) }}">Batal / Kembali ke laporan</a>
        <button class="toolbar-button print-button" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
    </div>

    <main class="sheet">
        <h1>Rekap laporan transaksi</h1>
        <p class="subtitle">{{ auth()->user()->store_name }}</p>
        <p class="meta">
            Periode:
            {{ $from->translatedFormat('j F Y') }}
            @if (! $from->isSameDay($to))
                – {{ $to->translatedFormat('j F Y') }}
            @endif
            <br>
            Metode pembayaran: {{ $method === 'all' ? 'Semua' : \App\Models\Transaction::METHODS[$method] }}
        </p>

        <section class="summary" aria-label="Ringkasan laporan">
            <div><span>Total penjualan</span><strong>@rupiah($summary['total'])</strong></div>
            <div><span>Jumlah transaksi</span><strong>{{ number_format($summary['count'], 0, ',', '.') }}</strong></div>
            <div><span>Total modal</span><strong>@rupiah($summary['cost'])</strong></div>
            <div><span>Laba kotor</span><strong>@rupiah($summary['profit'])</strong></div>
        </section>

        @if ($transactions->isEmpty())
            <p class="empty">Belum ada transaksi pada periode ini.</p>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kode transaksi</th>
                            <th>Tanggal dan waktu</th>
                            <th>Metode</th>
                            <th>Pelanggan</th>
                            <th>Barang</th>
                            <th class="number">Total</th>
                            <th class="number">Modal</th>
                            <th class="number">Laba kotor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->code }}</td>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $transaction->method_label }}</td>
                                <td>{{ $transaction->customer_name ?: '—' }}</td>
                                <td>{{ $transaction->items->sum('quantity') }}</td>
                                <td class="number">@rupiah($transaction->total)</td>
                                <td class="number">@rupiah($transaction->total_cost)</td>
                                <td class="number">@rupiah($transaction->profit)</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</body>
</html>
