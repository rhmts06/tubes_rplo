<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportCsvTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_page_offers_csv_download_with_current_filters(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $cash = Transaction::create([
            'code' => 'TRX-CSV-CASH',
            'user_id' => $user->id,
            'payment_method' => Transaction::CASH,
            'total' => 20000,
            'total_cost' => 15000,
        ]);
        $cash->items()->create([
            'product_name' => 'Beras',
            'quantity' => 2,
            'price' => 10000,
            'cost_price' => 7500,
            'subtotal' => 20000,
        ]);

        $debt = Transaction::create([
            'code' => 'TRX-CSV-DEBT',
            'user_id' => $user->id,
            'payment_method' => Transaction::DEBT,
            'customer_name' => 'Pelanggan',
            'total' => 12000,
            'total_cost' => 9000,
        ]);
        $debt->items()->create([
            'product_name' => 'Gula',
            'quantity' => 1,
            'price' => 12000,
            'cost_price' => 9000,
            'subtotal' => 12000,
        ]);

        $this->actingAs($user)
            ->get(route('reports.index', ['range' => 'today', 'metode' => 'tunai']))
            ->assertOk()
            ->assertSee(route('reports.export', ['range' => 'today', 'metode' => 'tunai']));

        $response = $this->actingAs($user)
            ->get(route('reports.export', ['range' => 'today', 'metode' => 'tunai']));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();

        $this->assertStringContainsString('Kode transaksi', $csv);
        $this->assertStringContainsString('TRX-CSV-CASH', $csv);
        $this->assertStringContainsString('Beras', $csv);
        $this->assertStringNotContainsString('TRX-CSV-DEBT', $csv);
        $this->assertStringNotContainsString('Gula', $csv);
    }

    public function test_csv_export_prefixes_formula_like_text_values(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        $transaction = Transaction::create([
            'code' => 'TRX-CSV-SAFE',
            'user_id' => $user->id,
            'payment_method' => Transaction::DEBT,
            'customer_name' => '=HYPERLINK("https://example.test")',
            'total' => 1000,
            'total_cost' => 500,
        ]);
        $transaction->items()->create([
            'product_name' => '+SUM(A1:A2)',
            'quantity' => 1,
            'price' => 1000,
            'cost_price' => 500,
            'subtotal' => 1000,
        ]);

        $csv = $this->actingAs($user)
            ->get(route('reports.export', ['range' => 'today']))
            ->assertOk()
            ->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertStringContainsString("'+SUM", $csv);
    }

    public function test_printable_report_uses_the_selected_period_and_payment_method(): void
    {
        $user = User::create([
            'name' => 'Pemilik',
            'email' => 'owner@example.test',
            'password' => 'password',
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();

        Transaction::create([
            'code' => 'TRX-PDF-CASH',
            'user_id' => $user->id,
            'payment_method' => Transaction::CASH,
            'total' => 20000,
            'total_cost' => 15000,
        ]);
        Transaction::create([
            'code' => 'TRX-PDF-DEBT',
            'user_id' => $user->id,
            'payment_method' => Transaction::DEBT,
            'total' => 12000,
            'total_cost' => 9000,
        ]);

        $this->actingAs($user)
            ->get(route('reports.pdf', ['range' => 'today', 'metode' => 'utang']))
            ->assertOk()
            ->assertViewIs('reports.pdf')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('Batal / Kembali ke laporan')
            ->assertSee(route('reports.index', ['range' => 'today', 'metode' => 'utang']))
            ->assertSee('TRX-PDF-DEBT')
            ->assertDontSee('TRX-PDF-CASH')
            ->assertViewHas('summary', fn (array $summary) => $summary['count'] === 1 && $summary['total'] === 12000);
    }
}
