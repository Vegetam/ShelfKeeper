<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Demo catalog: category => [name, brand, price ($), weight (kg), description].
     */
    private const DEMO_CATALOG = [
        'Electronics' => [
            ['Wireless Mouse', 'Logitech', 24.99, 0.10, 'Quiet clicks, 18-month battery life, USB receiver stored inside.'],
            ['Mechanical Keyboard', 'Keychron', 89.00, 0.95, 'Hot-swappable switches, Bluetooth and USB-C, Mac and Windows layouts.'],
            ['27" 4K Monitor', 'Dell', 329.99, 6.20, 'IPS panel with USB-C power delivery and height-adjustable stand.'],
            ['USB-C Hub 7-in-1', 'Anker', 39.99, 0.12, 'HDMI 4K, two USB-A ports, SD reader and 100 W pass-through charging.'],
            ['Noise-Cancelling Headphones', 'Sony', 279.00, 0.25, 'Adaptive noise cancelling with 30 hours of battery.'],
            ['1080p Webcam', 'Logitech', 59.99, 0.16, 'Full HD video calls with automatic light correction.'],
        ],
        'Home & Kitchen' => [
            ['Espresso Machine', "De'Longhi", 199.00, 5.40, 'Manual espresso maker with a 15-bar pump and milk frother.'],
            ['Chef\'s Knife 8"', 'Victorinox', 45.50, 0.20, 'Stainless steel blade with a non-slip handle.'],
            ['Cast Iron Skillet 26 cm', 'Lodge', 34.90, 2.30, 'Pre-seasoned skillet for stovetop, oven and campfire.'],
            ['Electric Kettle 1.7 L', 'Bosch', 49.99, 1.20, 'Boils a full kettle in under four minutes, with limescale filter.'],
            ['Glass Food Containers (set of 5)', 'Pyrex', 29.95, 3.10, 'Oven, microwave and dishwasher safe with snap-on lids.'],
        ],
        'Office' => [
            ['Standing Desk Converter', 'Flexispot', 179.00, 13.50, 'Gas-spring lift that turns any desk into a sit-stand desk.'],
            ['A5 Dotted Notebook', 'Leuchtturm1917', 19.95, 0.35, '251 numbered pages, index and two bookmarks.'],
            ['Gel Pens (12-pack)', 'Pilot', 14.49, 0.18, 'Smooth 0.7 mm gel ink in assorted colours.'],
            ['LED Desk Lamp', 'BenQ', 99.00, 1.80, 'Asymmetric light that lights the desk without screen glare.'],
        ],
        'Sports & Outdoors' => [
            ['Yoga Mat 6 mm', 'Manduka', 79.00, 2.30, 'Dense, non-slip mat that does not flatten over time.'],
            ['Adjustable Dumbbells (pair)', 'Bowflex', 399.00, 48.00, 'Dial from 2 to 24 kg per dumbbell.'],
            ['Trail Running Shoes', 'Salomon', 139.95, 0.62, 'Grippy outsole and quick-lace system for rough terrain.'],
            ['Insulated Water Bottle 750 ml', 'Hydro Flask', 39.95, 0.43, 'Keeps drinks cold for 24 hours or hot for 12.'],
            ['Two-Person Backpacking Tent', 'MSR', 449.95, 1.70, 'Freestanding three-season tent with two doors.'],
        ],
        'Books' => [
            ['Clean Code', 'Prentice Hall', 37.49, 0.68, 'A handbook of agile software craftsmanship.'],
            ['The Pragmatic Programmer', 'Addison-Wesley', 44.99, 0.75, '20th anniversary edition.'],
            ['Designing Data-Intensive Applications', "O'Reilly", 49.99, 1.10, 'The big ideas behind reliable, scalable systems.'],
            ['Refactoring', 'Addison-Wesley', 47.99, 0.90, 'Improving the design of existing code, second edition.'],
        ],
        // Left empty on purpose: shows that empty categories can be deleted.
        'Garden' => [],
    ];

    public function run(): void
    {
        $demo = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@shelfkeeper.test',
        ]);

        foreach (self::DEMO_CATALOG as $categoryName => $products) {
            $category = $demo->categories()->create(['name' => $categoryName]);

            foreach ($products as [$name, $brand, $price, $weight, $description]) {
                $demo->products()->create([
                    'category_id' => $category->id,
                    'name' => $name,
                    'brand' => $brand,
                    'price' => $price,
                    'weight' => $weight,
                    'description' => $description,
                ]);
            }
        }

        // Other users with random data, to show that each user only sees their own catalog.
        User::factory(2)->create()->each(function (User $user) {
            $categories = Category::factory(3)->for($user)->create();

            Product::factory(8)
                ->for($user)
                ->state(fn () => ['category_id' => $categories->random()->id])
                ->create();
        });
    }
}
