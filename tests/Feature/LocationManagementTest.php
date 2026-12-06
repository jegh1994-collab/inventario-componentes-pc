<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_locations(): void
    {
        $response = $this->get('/catalogs/locations');
        $response->assertRedirect('/login');
    }

    public function test_warehouse_users_cannot_access_locations(): void
    {
        $warehouse = User::factory()->create(['role' => 'warehouse']);

        $response = $this->actingAs($warehouse)->get('/catalogs/locations');
        $response->assertForbidden();

        $createResponse = $this->actingAs($warehouse)->post('/catalogs/locations', [
            'code' => 'Z-99',
        ]);
        $createResponse->assertForbidden();
    }

    public function test_admin_can_view_location_list(): void
    {
        $admin = User::factory()->admin()->create();
        Location::factory()->create(['code' => 'A-01']);

        $response = $this->actingAs($admin)->get('/catalogs/locations');
        $response->assertOk();
        $response->assertSeeText('A-01');
    }

    public function test_admin_can_create_a_location(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/catalogs/locations', [
            'code' => 'b-05',
            'description' => 'Pasillo B, Estante 5',
        ]);

        $response->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', [
            'code' => 'B-05', // Must be normalized to uppercase
            'is_active' => true,
        ]);
    }

    public function test_location_code_must_be_unique(): void
    {
        $admin = User::factory()->admin()->create();
        Location::factory()->create(['code' => 'C-01']);

        $response = $this->actingAs($admin)->post('/catalogs/locations', [
            'code' => 'C-01',
        ]);

        $response->assertSessionHasErrors('code');
    }

    public function test_admin_can_edit_a_location(): void
    {
        $admin = User::factory()->admin()->create();
        $location = Location::factory()->create(['code' => 'D-01']);

        $response = $this->actingAs($admin)->put("/catalogs/locations/{$location->id}", [
            'code' => 'D-02',
            'description' => 'Reubicado a estante 2',
        ]);

        $response->assertRedirect(route('locations.index'));
        $this->assertDatabaseHas('locations', [
            'id' => $location->id,
            'code' => 'D-02',
        ]);
    }

    public function test_admin_can_deactivate_location_without_active_products(): void
    {
        $admin = User::factory()->admin()->create();
        $location = Location::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->patch("/catalogs/locations/{$location->id}/toggle");

        $response->assertRedirect();
        $this->assertFalse($location->fresh()->is_active);
    }

    public function test_cannot_deactivate_location_with_active_products(): void
    {
        $admin = User::factory()->admin()->create();
        $location = Location::factory()->create(['is_active' => true]);

        // Create an active product in this location
        Product::factory()->create([
            'location_id' => $location->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->patch("/catalogs/locations/{$location->id}/toggle");

        $response->assertSessionHasErrors('error');
        $this->assertTrue($location->fresh()->is_active);
    }
}
