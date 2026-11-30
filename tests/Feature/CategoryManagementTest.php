<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_categories_page_lists_only_the_users_categories_with_product_counts(): void
    {
        $me = User::factory()->create();
        $books = Category::factory()->for($me)->create(['name' => 'Books']);
        Category::factory()->for($me)->create(['name' => 'Audio']);
        Category::factory()->for(User::factory())->create(['name' => 'Someone else']);
        Product::factory()->count(2)->for($me)->for($books)->create();

        $this->actingAs($me)
            ->get('/categories')
            ->assertInertia(fn (Assert $page) => $page
                ->component('Category/Index')
                ->has('categories', 2)
                ->where('categories.0.name', 'Audio')
                ->where('categories.0.products_count', 0)
                ->where('categories.1.name', 'Books')
                ->where('categories.1.products_count', 2));
    }

    public function test_user_can_create_a_category(): void
    {
        $me = User::factory()->create();

        $this->actingAs($me)
            ->post('/categories', ['name' => 'Garden'])
            ->assertRedirect('/categories');

        $this->assertDatabaseHas('categories', ['name' => 'Garden', 'user_id' => $me->id]);
    }

    public function test_category_name_is_required(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/categories', ['name' => ''])
            ->assertSessionHasErrors('name');

        $this->assertDatabaseCount('categories', 0);
    }

    public function test_category_names_are_unique_per_user_only(): void
    {
        $me = User::factory()->create();
        Category::factory()->for($me)->create(['name' => 'Garden']);
        Category::factory()->for(User::factory())->create(['name' => 'Toys']);

        $this->actingAs($me)->post('/categories', ['name' => 'Garden'])->assertSessionHasErrors('name');
        $this->actingAs($me)->post('/categories', ['name' => 'Toys'])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('categories', ['name' => 'Toys', 'user_id' => $me->id]);
    }

    public function test_user_can_rename_their_category_keeping_the_same_name_valid(): void
    {
        $me = User::factory()->create();
        $category = Category::factory()->for($me)->create(['name' => 'Garden']);

        $this->actingAs($me)->patch("/categories/{$category->id}", ['name' => 'Garden'])->assertSessionHasNoErrors();
        $this->actingAs($me)->patch("/categories/{$category->id}", ['name' => 'Outdoor'])->assertRedirect('/categories');

        $this->assertSame('Outdoor', $category->fresh()->name);
    }

    public function test_user_cannot_rename_another_users_category(): void
    {
        $category = Category::factory()->for(User::factory())->create(['name' => 'Garden']);

        $this->actingAs(User::factory()->create())
            ->patch("/categories/{$category->id}", ['name' => 'Hacked'])
            ->assertForbidden();

        $this->assertSame('Garden', $category->fresh()->name);
    }

    public function test_user_can_delete_an_empty_category(): void
    {
        $me = User::factory()->create();
        $category = Category::factory()->for($me)->create();

        $this->actingAs($me)->delete("/categories/{$category->id}")->assertRedirect('/categories');

        $this->assertModelMissing($category);
    }

    public function test_deleting_a_category_that_still_has_products_is_refused(): void
    {
        $me = User::factory()->create();
        $category = Category::factory()->for($me)->create(['name' => 'Garden']);
        Product::factory()->count(3)->for($me)->for($category)->create();

        $this->actingAs($me)
            ->delete("/categories/{$category->id}")
            ->assertRedirect()
            ->assertSessionHas('toast_type', 'error')
            ->assertSessionHas('message', fn (string $message) => str_contains($message, '3 products'));

        $this->assertModelExists($category);
        $this->assertDatabaseCount('products', 3);
    }

    public function test_user_cannot_delete_another_users_category(): void
    {
        $category = Category::factory()->for(User::factory())->create();

        $this->actingAs(User::factory()->create())
            ->delete("/categories/{$category->id}")
            ->assertForbidden();

        $this->assertModelExists($category);
    }
}
