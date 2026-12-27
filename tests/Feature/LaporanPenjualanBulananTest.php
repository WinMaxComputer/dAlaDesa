<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LaporanPenjualanBulananTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'report_test',
            'database.connections.report_test' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ],
        ]);
        DB::purge('report_test');
        Schema::connection('report_test')->create('tblPenjualan', function (Blueprint $table) {
            $table->increments('id');
            $table->string('noNota');
            $table->string('tglNota');
            $table->string('pelangganNota');
            $table->integer('pax');
            $table->integer('taxNota');
            $table->integer('diskonNota');
            $table->integer('chargeNota');
            $table->integer('totalNota');
        });

        DB::table('tblPenjualan')->insert([
            ['noNota' => 'N1', 'tglNota' => '2026-12-01 08:00:00', 'pelangganNota' => 'A', 'pax' => 2, 'taxNota' => 10, 'diskonNota' => 2, 'chargeNota' => 1, 'totalNota' => 100],
            ['noNota' => 'N2', 'tglNota' => '2026/12/01 19:45:00', 'pelangganNota' => 'B', 'pax' => 3, 'taxNota' => 20, 'diskonNota' => 3, 'chargeNota' => 2, 'totalNota' => 200],
            ['noNota' => 'N3', 'tglNota' => '2026-12-02 23:59:59', 'pelangganNota' => 'C', 'pax' => 1, 'taxNota' => 30, 'diskonNota' => 4, 'chargeNota' => 3, 'totalNota' => 300],
            ['noNota' => 'N4', 'tglNota' => '2026-12-03 00:00:00', 'pelangganNota' => 'D', 'pax' => 4, 'taxNota' => 40, 'diskonNota' => 5, 'chargeNota' => 4, 'totalNota' => 400],
        ]);
    }

    public function test_both_reports_group_all_times_by_date_and_sum_the_selected_period()
    {
        $all = $this->getJson('/api/penjualanbulanan')->assertOk()->json('data');
        $this->assertCount(3, $all);
        $this->assertSame('2026-12-01', $all[0]['tglNota']);
        $this->assertEquals(2, $all[0]['jumlahNota']);
        $this->assertEquals(300, $all[0]['total']);

        $response = $this->postJson('/api/lapPenjualanBulanan', [
            'startDate' => '2026/12/01',
            'endDate' => '2026/12/02',
        ])->assertOk();
        $response->assertJsonCount(2, 'data')
            ->assertJsonPath('jumlahNota', 3)
            ->assertJsonPath('notaSum', 600)
            ->assertJsonPath('paxSum', 6)
            ->assertJsonPath('pajakSum', 60)
            ->assertJsonPath('diskonSum', 9)
            ->assertJsonPath('chargeSum', 6);
        $this->assertSame('2026-12-02', $response->json('data.1.tglNota'));
        $this->assertEquals(1, $response->json('data.1.jumlahNota'));
    }

    public function test_daily_details_include_every_invoice_for_that_date()
    {
        $response = $this->postJson('/api/lapPenjualanHarian', [
            'tanggal' => '2026-12-01',
        ])->assertOk();

        $response->assertJsonCount(2, 'data')
            ->assertJsonPath('notaSum', 300)
            ->assertJsonPath('pajakSum', 30)
            ->assertJsonPath('diskonSum', 5);
        $this->assertEqualsCanonicalizing(['N1', 'N2'], array_column($response->json('data'), 'noNota'));
    }

    public function test_empty_and_invalid_periods_are_handled()
    {
        $this->postJson('/api/lapPenjualanBulanan', [
            'startDate' => '2026/11/01',
            'endDate' => '2026/11/30',
        ])->assertOk()->assertJsonCount(0, 'data')
            ->assertJsonPath('jumlahNota', 0)
            ->assertJsonPath('notaSum', 0);

        $this->postJson('/api/lapPenjualanBulanan', [
            'startDate' => '2026/12/02',
            'endDate' => '2026/12/01',
        ])->assertUnprocessable();
    }
}
