<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_products_and_categories_can_delete_their_account(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create();
        $product = Product::factory()->for($user)->for($category)->create();

        $this->actingAs($user)
            ->delete('/profile', ['password' => 'password'])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertModelMissing($product);
        $this->assertModelMissing($category);
    }
}
