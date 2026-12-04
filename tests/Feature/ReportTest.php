<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_reports_page_shows_inventory_summary(): void
    {
        $user = User::factory()->create();

        Equipment::factory()->for($user)->available()->create([
            'category' => 'Paddles',
            'unit_price' => 100,
        ]);
        Equipment::factory()->for($user)->unavailable()->create([
            'category' => 'Balls',
            'unit_price' => 25,
        ]);

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Equipment Reports')
            ->assertSee('Paddles')
            ->assertSee('Balls')
            ->assertSee(number_format(125, 2));
    }

    public function test_pdf_report_can_be_downloaded(): void
    {
        $user = User::factory()->create();
        Equipment::factory()->for($user)->create();

        $response = $this->actingAs($user)->get(route('reports.pdf'));

        $response->assertOk();
        $this->assertStringContainsString(
            'application/pdf',
            (string) $response->headers->get('Content-Type')
        );
    }

    public function test_excel_report_can_be_downloaded(): void
    {
        $user = User::factory()->create();
        Equipment::factory()->for($user)->create(['equipment_name' => 'Export Paddle']);

        $response = $this->actingAs($user)->get(route('reports.excel'));

        $response->assertOk();
        $this->assertStringContainsString(
            'spreadsheetml.sheet',
            (string) $response->headers->get('Content-Type')
        );
    }

    public function test_reports_only_include_the_current_users_equipment(): void
    {
        $user = User::factory()->create();

        Equipment::factory()->for($user)->create([
            'equipment_name' => 'My Report Item',
            'unit_price' => 50,
        ]);
        Equipment::factory()->create([
            'equipment_name' => 'Hidden Report Item',
            'unit_price' => 9999,
        ]);

        $this->actingAs($user)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('50.00')
            ->assertDontSee('9,999.00');
    }
}
