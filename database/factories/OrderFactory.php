<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\WoodType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $wood = WoodType::query()->first() ?? WoodType::query()->create([
            'name' => 'Jati',
            'slug' => 'jati-factory',
            'price_per_m2' => 450000,
            'color_hex' => '#A36A2E',
            'is_active' => true,
        ]);
        $height = 210;
        $width = 90;
        $area = round(($height / 100) * ($width / 100), 2);
        $qty = 2;
        $total = (int) round($area * $qty * $wood->price_per_m2);

        return [
            'order_code' => Order::generateOrderCode(),
            'user_id' => User::factory(),
            'customer_name' => fake()->name(),
            'customer_whatsapp' => '0812-3456-7890',
            'design_source' => 'template',
            'product_id' => Product::factory(),
            'custom_design_path' => null,
            'wood_type_id' => $wood->id,
            'height_cm' => $height,
            'width_cm' => $width,
            'area_m2' => $area,
            'quantity' => $qty,
            'price_per_m2_snapshot' => $wood->price_per_m2,
            'total_price' => $total,
            'dp_amount' => (int) round($total * 0.5),
            'deadline_date' => now()->addDays(6)->toDateString(),
            'is_rush_order' => false,
            'customer_notes' => null,
            'status' => Order::STATUS_MENUNGGU_KONFIRMASI,
            'stock_deducted' => false,
        ];
    }
}
