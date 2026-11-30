<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private function productOwnedBy(User $user, ?Category $category = null): Product
    {
        return Product::factory()
            ->for($user)
            ->for($category ?? Category::factory()->for($user))
            ->create();
    }

    private function validPayload(Category $category): array
    {
        return [
            'name' => 'Updated product name',
            'brand' => 'Updated brand',
            'category_id' => $category->id,
            'price' => 10,
            'weight' => 1,
            'description' => 'Updated description',
        ];
    }

    public function test_owner_can_view_and_edit_their_product(): void
    {
        $owner = User::factory()->create();
        $product = $this->productOwnedBy($owner);

        $this->actingAs($owner)->get("/products/{$product->id}")->assertOk();
        $this->actingAs($owner)->get("/products/{$product->id}/edit")->assertOk();
    }

    public function test_user_cannot_view_another_users_product(): void
    {
        $product = $this->productOwnedBy(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->get("/products/{$product->id}")
            ->assertForbidden();
    }

    public function test_user_cannot_open_edit_page_of_another_users_product(): void
    {
        $product = $this->productOwnedBy(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->get("/products/{$product->id}/edit")
            ->assertForbidden();
    }

    public function test_owner_can_update_their_product(): void
    {
        $owner = User::factory()->create();
        $product = $this->productOwnedBy($owner);

        $this->actingAs($owner)
            ->put("/products/{$product->id}", $this->validPayload($product->category))
            ->assertRedirect('/products');

        $this->assertSame('Updated product name', $product->fresh()->name);
    }

    public function test_user_cannot_update_another_users_product(): void
    {
        $product = $this->productOwnedBy(User::factory()->create());
        $originalName = $product->name;

        $this->actingAs(User::factory()->create())
            ->put("/products/{$product->id}", $this->validPayload($product->category))
            ->assertForbidden();

        $this->assertSame($originalName, $product->fresh()->name);
    }

    public function test_owner_can_delete_their_product(): void
    {
        $owner = User::factory()->create();
        $product = $this->productOwnedBy($owner);

        $this->actingAs($owner)->delete("/products/{$product->id}")->assertRedirect('/products');

        $this->assertModelMissing($product);
    }

    public function test_user_cannot_delete_another_users_product(): void
    {
        $product = $this->productOwnedBy(User::factory()->create());

        $this->actingAs(User::factory()->create())
            ->delete("/products/{$product->id}")
            ->assertForbidden();

        $this->assertModelExists($product);
    }

    public function test_bulk_delete_only_deletes_the_users_own_products(): void
    {
        $me = User::factory()->create();
        $mine = $this->productOwnedBy($me);
        $theirs = $this->productOwnedBy(User::factory()->create());

        $this->actingAs($me)
            ->delete("/products/{$mine->id},{$theirs->id}/bulk")
            ->assertRedirect('/products');

        $this->assertModelMissing($mine);
        $this->assertModelExists($theirs);
    }

    public function test_bulk_update_only_updates_the_users_own_products(): void
    {
        $me = User::factory()->create();
        $other = User::factory()->create();
        $oldCategory = Category::factory()->for($me)->create();
        $newCategory = Category::factory()->for($me)->create();
        $theirCategory = Category::factory()->for($other)->create();
        $mine = $this->productOwnedBy($me, $oldCategory);
        $theirs = $this->productOwnedBy($other, $theirCategory);

        $this->actingAs($me)
            ->patch('/products/bulk/update', [
                'product_ids' => [$mine->id, $theirs->id],
                'category_id' => $newCategory->id,
            ])
            ->assertRedirect('/products');

        $this->assertSame($newCategory->id, $mine->fresh()->category_id);
        $this->assertSame($theirCategory->id, $theirs->fresh()->category_id);
    }
}
