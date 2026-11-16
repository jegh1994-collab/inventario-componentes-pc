<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_categories(): void
    {
        $response = $this->get('/catalogs/categories');
        $response->assertRedirect('/login');
    }

    public function test_warehouse_users_cannot_access_categories(): void
    {
        $warehouse = User::factory()->create(['role' => 'warehouse']);

        $response = $this->actingAs($warehouse)->get('/catalogs/categories');
        $response->assertForbidden();

        $createResponse = $this->actingAs($warehouse)->post('/catalogs/categories', [
            'name' => 'Categoría No Autorizada',
        ]);
        $createResponse->assertForbidden();
    }

    public function test_admin_can_view_category_list(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Procesadores AMD']);

        $response = $this->actingAs($admin)->get('/catalogs/categories');
        $response->assertOk();
        $response->assertSeeText('Procesadores AMD');
    }

    public function test_admin_can_create_a_category(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/catalogs/categories', [
            'name' => 'Tarjetas de Video',
            'description' => 'GeForce y Radeon',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'name' => 'Tarjetas de Video',
            'is_active' => true,
        ]);
    }

    public function test_category_name_must_be_unique(): void
    {
        $admin = User::factory()->admin()->create();
        Category::factory()->create(['name' => 'Memoria RAM']);

        $response = $this->actingAs($admin)->post('/catalogs/categories', [
            'name' => 'Memoria RAM',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_admin_can_edit_a_category(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Fuentes']);

        $response = $this->actingAs($admin)->put("/catalogs/categories/{$category->id}", [
            'name' => 'Fuentes de Poder (PSU)',
            'description' => 'Certificadas 80 Plus',
        ]);

        $response->assertRedirect(route('categories.index'));
        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Fuentes de Poder (PSU)',
        ]);
    }

    public function test_admin_can_deactivate_category_without_active_products(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['is_active' => true]);

        $response = $this->actingAs($admin)->patch("/catalogs/categories/{$category->id}/toggle");

        $response->assertRedirect();
        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_cannot_deactivate_category_with_active_products(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['is_active' => true]);

        // Create an active product associated with this category
        Product::factory()->create([
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->patch("/catalogs/categories/{$category->id}/toggle");

        $response->assertSessionHasErrors('error');
        $this->assertTrue($category->fresh()->is_active);
    }
}
