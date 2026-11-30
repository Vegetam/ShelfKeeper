<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProductValidationTest extends TestCase
{
    use RefreshDatabase;

    private function storeProduct(array $overrides)
    {
        $user = User::factory()->create();
        $category = Category::factory()->for($user)->create();

        return $this->actingAs($user)->post('/products', array_merge([
            'name' => 'Wireless mouse',
            'brand' => 'Logitech',
            'category_id' => $category->id,
            'price' => 25,
            'weight' => 0.25,
            'description' => 'A mouse.',
        ], $overrides));
    }

    public static function validShortValues(): array
    {
        return [
            'two-letter brand' => [['brand' => 'HP']],
            'short product name' => [['name' => 'Mouse']],
            'decimal weight' => [['weight' => 12.5]],
        ];
    }

    #[DataProvider('validShortValues')]
    public function test_realistic_product_values_are_accepted(array $overrides): void
    {
        $this->storeProduct($overrides)
            ->assertSessionHasNoErrors()
            ->assertRedirect('/products');

        $this->assertDatabaseCount('products', 1);
    }

    public static function invalidValues(): array
    {
        return [
            'negative price' => [['price' => -5], 'price'],
            'negative weight' => [['weight' => -1], 'weight'],
            'name longer than 255 characters' => [['name' => str_repeat('a', 256)], 'name'],
            'brand longer than 255 characters' => [['brand' => str_repeat('b', 256)], 'brand'],
        ];
    }

    #[DataProvider('invalidValues')]
    public function test_invalid_product_values_are_rejected(array $overrides, string $field): void
    {
        $this->storeProduct($overrides)->assertSessionHasErrors($field);

        $this->assertDatabaseCount('products', 0);
    }
}
