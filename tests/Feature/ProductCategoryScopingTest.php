<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ProductCategoryScopingTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_cannot_be_created_in_another_users_category(): void
    {
        $someoneElsesCategory = Category::factory()->for(User::factory())->create();

        $this->actingAs(User::factory()->create())
            ->post('/products', [
                'name' => 'Wireless mouse',
                'brand' => 'Logitech',
                'category_id' => $someoneElsesCategory->id,
                'price' => 25,
                'weight' => 0.25,
                'description' => 'A mouse.',
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertDatabaseCount('products', 0);
    }

    public function test_bulk_update_cannot_move_products_into_another_users_category(): void
    {
        $me = User::factory()->create();
        $mine = Category::factory()->for($me)->create();
        $product = Product::factory()->for($me)->for($mine)->create();
        $someoneElsesCategory = Category::factory()->for(User::factory())->create();

        $this->actingAs($me)
            ->patch('/products/bulk/update', [
                'product_ids' => [$product->id],
                'category_id' => $someoneElsesCategory->id,
            ])
            ->assertSessionHasErrors('category_id');

        $this->assertSame($mine->id, $product->fresh()->category_id);
    }

    public function test_product_forms_only_offer_the_users_own_categories(): void
    {
        $me = User::factory()->create();
        Category::factory()->for($me)->create(['name' => 'Mine']);
        Category::factory()->for(User::factory())->create(['name' => 'Theirs']);

        $this->actingAs($me)
            ->get('/products/create')
            ->assertInertia(fn (Assert $page) => $page
                ->has('categories', 1)
                ->where('categories.0.name', 'Mine'));

        $this->actingAs($me)
            ->get('/products')
            ->assertInertia(fn (Assert $page) => $page
                ->has('categories', 1)
                ->where('categories.0.name', 'Mine'));
    }
}
