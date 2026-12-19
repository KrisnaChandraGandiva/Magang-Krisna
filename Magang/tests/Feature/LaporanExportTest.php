<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaporanExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_excel_export_route_returns_excel_file_for_authenticated_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get(route('laporan.export-excel'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    }

    public function test_purchase_and_stock_out_excel_modes_return_excel_files(): void
    {
        $user = User::factory()->create();

        foreach (['pembelian', 'keluar'] as $view) {
            $response = $this->actingAs($user)
                ->get(route('laporan.export-excel', ['view' => $view]));

            $response->assertOk();
            $response->assertHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        }
    }
}
