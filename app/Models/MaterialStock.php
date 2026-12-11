<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialStock extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_code',
        'item_name',
        'category',
        'unit',
        'current_stock',
        'min_stock_level',
        'location',
        'description',
        'created_by',
    ];

    protected $casts = [
        'current_stock' => 'float',
        'min_stock_level' => 'float',
    ];

    public function movements()
    {
        return $this->hasMany(MaterialStockMovement::class, 'material_stock_id');
    }

    public function dispatchItems()
    {
        return $this->hasMany(MaterialDispatchItem::class, 'material_stock_id');
    }

    public function getStockStatusAttribute(): string
    {
        if ((float) $this->current_stock <= 0) {
            return 'Out of Stock';
        }

        if ((float) $this->min_stock_level > 0 && (float) $this->current_stock <= (float) $this->min_stock_level) {
            return 'Low Stock';
        }

        return 'In Stock';
    }
}
