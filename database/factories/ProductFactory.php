<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\WoodType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = 'Kusen '.fake()->unique()->words(2, true);
        $category = Category::query()->first() ?? Category::query()->create([
            'name' => 'Pintu',
            'slug' => 'pintu-'.Str::lower(Str::random(4)),
            'is_active' => true,
        ]);
        $wood = WoodType::query()->first() ?? WoodType::query()->create([
            'name' => 'Jati',
            'slug' => 'jati-'.Str::lower(Str::random(4)),
            'price_per_m2' => 450000,
            'color_hex' => '#A36A2E',
            'is_active' => true,
        ]);

        return [
            'category_id' => $category->id,
            'wood_type_id' => $wood->id,
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'description' => 'Desain kusen kayu berkualitas buatan bengkel PD. Nur Jaya.',
            'image_path' => null,
            'default_height_cm' => 210,
            'default_width_cm' => 90,
            'stock' => 10,
            'min_stock_threshold' => 5,
            'is_active' => true,
        ];
    }
}
