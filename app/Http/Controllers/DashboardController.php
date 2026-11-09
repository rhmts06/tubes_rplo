<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now();
        $todaySales = $this->salesOn($today);
        $yesterdaySales = $this->salesOn($today->copy()->subDay());

        // Perubahan penjualan dibanding kemarin (persen). null bila kemarin belum ada penjualan.
        $change = $yesterdaySales > 0
            ? round((($todaySales - $yesterdaySales) / $yesterdaySales) * 100)
            : null;

        $todayCount = Transaction::whereBetween('created_at', [$today->copy()->startOfDay(), $today->copy()->endOfDay()])->count();

        $lowStock = Product::with('category')->lowStock()->orderBy('stock')->orderBy('name')->get();

        // Penjualan 7 hari terakhir untuk grafik batang sederhana.
        $week = collect(range(6, 0))->map(function (int $daysAgo) {
            $date = now()->subDays($daysAgo);

            return [
                'label' => $date->translatedFormat('D'),
                'total' => $this->salesOn($date),
                'is_today' => $daysAgo === 0,
            ];
        });

        return view('dashboard.index', [
            'todaySales' => $todaySales,
            'yesterdaySales' => $yesterdaySales,
            'change' => $change,
            'todayCount' => $todayCount,
            'lowStock' => $lowStock,
            'week' => $week,
            'weekMax' => max(1, $week->max('total')),
        ]);
    }

    private function salesOn($date): int
    {
        return (int) Transaction::whereBetween('created_at', [
            $date->copy()->startOfDay(),
            $date->copy()->endOfDay(),
        ])->sum('total');
    }
}
