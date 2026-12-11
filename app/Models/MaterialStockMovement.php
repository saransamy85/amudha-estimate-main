<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MaterialStockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_stock_id',
        'movement_type',
        'quantity',
        'previous_stock',
        'new_stock',
        'reference_type',
        'reference_id',
        'customer_id',
        'remarks',
        'movement_date',
        'user_name',
    ];

    protected $casts = [
        'quantity' => 'float',
        'previous_stock' => 'float',
        'new_stock' => 'float',
        'movement_date' => 'date',
    ];

    public function stock()
    {
        return $this->belongsTo(MaterialStock::class, 'material_stock_id');
    }

    public function customer()
    {
        return $this->belongsTo(customers::class, 'customer_id');
    }
}
