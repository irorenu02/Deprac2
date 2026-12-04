<?php

namespace Tests\Feature;

use App\Models\Equipment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EquipmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_view_equipment(): void
    {
        $this->get(route('equipment.index'))->assertRedirect(route('login'));
    }

    public function test_index_only_shows_the_current_users_equipment(): void
    {
        $user = User::factory()->create();

        Equipment::factory()->for($user)->create(['equipment_name' => 'My Carbon Paddle']);
        Equipment::factory()->create(['equipment_name' => 'Another Users Paddle']);

        $this->actingAs($user)
            ->get(route('equipment.index'))
            ->assertOk()
            ->assertSee('My Carbon Paddle')
            ->assertDontSee('Another Users Paddle');
    }

    public function test_user_can_create_equipment(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('equipment.store'), [
            'equipment_name' => 'Control Paddle',
            'category' => 'Paddles',
            'unit_price' => 75.50,
            'description' => 'A balanced paddle for everyday play.',
            'availability_status' => 'available',
        ]);

        $response->assertRedirect(route('equipment.index'));

        $this->assertDatabaseHas('equipment', [
            'user_id' => $user->id,
            'equipment_name' => 'Control Paddle',
            'unit_price' => 75.50,
        ]);
    }

    public function test_equipment_requires_valid_data(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('equipment.store'), [])
            ->assertSessionHasErrors([
                'equipment_name',
                'category',
                'unit_price',
                'description',
                'availability_status',
            ]);
    }

    public function test_user_can_update_their_equipment(): void
    {
        $user = User::factory()->create();
        $equipment = Equipment::factory()->for($user)->create(['equipment_name' => 'Old Name']);

        $response = $this->actingAs($user)->put(route('equipment.update', $equipment), [
            'equipment_name' => 'New Name',
            'category' => 'Balls',
            'unit_price' => 12.00,
            'description' => 'Updated description.',
            'availability_status' => 'unavailable',
        ]);

        $response->assertRedirect(route('equipment.index'));
        $this->assertDatabaseHas('equipment', [
            'id' => $equipment->id,
            'equipment_name' => 'New Name',
            'availability_status' => 'unavailable',
        ]);
    }

    public function test_user_cannot_update_another_users_equipment(): void
    {
        $user = User::factory()->create();
        $equipment = Equipment::factory()->create();

        $this->actingAs($user)
            ->put(route('equipment.update', $equipment), [
                'equipment_name' => 'Hacked Name',
                'category' => 'Balls',
                'unit_price' => 12.00,
                'description' => 'Should not be saved.',
                'availability_status' => 'available',
            ])
            ->assertNotFound();

        $this->assertDatabaseMissing('equipment', ['id' => $equipment->id, 'equipment_name' => 'Hacked Name']);
    }

    public function test_user_can_delete_their_equipment(): void
    {
        $user = User::factory()->create();
        $equipment = Equipment::factory()->for($user)->create();

        $this->actingAs($user)
            ->delete(route('equipment.destroy', $equipment))
            ->assertRedirect(route('equipment.index'));

        $this->assertDatabaseMissing('equipment', ['id' => $equipment->id]);
    }

    public function test_create_edit_and_show_pages_render(): void
    {
        $user = User::factory()->create();
        $equipment = Equipment::factory()->for($user)->create(['equipment_name' => 'View Paddle']);

        $this->actingAs($user)
            ->get(route('equipment.create'))
            ->assertOk()
            ->assertSee('Add Equipment');

        $this->actingAs($user)
            ->get(route('equipment.edit', $equipment))
            ->assertOk()
            ->assertSee('Edit Equipment');

        $this->actingAs($user)
            ->get(route('equipment.show', $equipment))
            ->assertOk()
            ->assertSee('View Paddle');
    }

    public function test_equipment_can_be_filtered_by_search_term(): void
    {
        $user = User::factory()->create();

        Equipment::factory()->for($user)->create(['equipment_name' => 'Graphite Paddle']);
        Equipment::factory()->for($user)->create(['equipment_name' => 'Court Cones']);

        $this->actingAs($user)
            ->get(route('equipment.index', ['search' => 'Graphite']))
            ->assertOk()
            ->assertSee('Graphite Paddle')
            ->assertDontSee('Court Cones');
    }
}
