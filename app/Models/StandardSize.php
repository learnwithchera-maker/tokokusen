<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['category_id', 'name', 'height_cm', 'width_cm', 'notes', 'is_active'])]
class StandardSize extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'height_cm' => 'integer',
            'width_cm' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the category associated with this standard size.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
