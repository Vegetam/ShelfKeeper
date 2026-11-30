<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductPriceTest extends TestCase
{
    use RefreshDatabase;

    public function test_price_with_cents_is_stored_without_losing_the_cents(): void
    {
        $user = User::factory()->create();
        $category = Category::factory()->create();

        $this->actingAs($user)->post('/products', [
            'name' => 'Wireless mouse',
            'brand' => 'Logitech',
            'category_id' => $category->id,
            'price' => 19.99,
            'weight' => 0.25,
            'description' => 'A mouse.',
        ])->assertRedirect('/products');

        $this->assertDatabaseHas('products', ['name' => 'Wireless mouse', 'price' => 1999]);
    }

    public static function formattedPrices(): array
    {
        return [
            'cents' => [19.99, '$19.99'],
            'whole dollars' => [900, '$900.00'],
            'thousands' => [1250.5, '$1,250.50'],
        ];
    }

    #[DataProvider('formattedPrices')]
    public function test_product_page_shows_price_with_two_decimals(float|int $price, string $expected): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'user_id' => $user->id,
            'category_id' => Category::factory()->create()->id,
            'price' => $price,
        ]);

        $this->actingAs($user)
            ->get("/products/{$product->id}")
            ->assertInertia(fn (Assert $page) => $page
                ->component('Product/Show')
                ->where('product.price_formatted', $expected));
    }
}
