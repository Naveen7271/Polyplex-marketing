<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductTechnology extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'title',
        'description',
        'image',
        'alt',
        'sort_order',
    ];

    /**
     * Get the product this technology record belongs to.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Get predefined technology compatibility presets.
     *
     * @return array<string, array<string, string>>
     */
    public static function getPresets(): array
    {
        return BrandCompatibility::getPresets();
    }
}
