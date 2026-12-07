<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'shop_name',
    'whatsapp_number',
    'address',
    'bank_name',
    'bank_account_number',
    'bank_account_holder',
    'default_dp_percentage',
    'normal_lead_days',
    'rush_threshold_days',
])]
class ShopSetting extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'default_dp_percentage' => 'integer',
            'normal_lead_days' => 'integer',
            'rush_threshold_days' => 'integer',
        ];
    }

    /**
     * Retrieve the active shop configuration or create sensible defaults.
     */
    public static function current(): self
    {
        $setting = self::query()->first();
        if ($setting !== null) {
            return $setting;
        }

        return self::query()->create([
            'shop_name' => 'PD. Nur Jaya',
            'whatsapp_number' => '0812-3456-7890',
            'address' => 'Jl. Raya Pagaden No. 45, Subang, Jawa Barat',
            'bank_name' => 'Bank BRI',
            'bank_account_number' => '0123-01-004567-53-9',
            'bank_account_holder' => 'PD. Nur Jaya Kusen',
            'default_dp_percentage' => 50,
            'normal_lead_days' => 5,
            'rush_threshold_days' => 3,
        ]);
    }
}
