<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * Class OrderProduct
 *
 * This is a custom pivot model representing the relationship
 * between an Order and a Product.
 *
 * @package App\Models
 */
class OrderProduct extends Pivot
{
    use HasFactory;

    /**
     * The table associated with the model.
     * This is explicitly set to the pivot table name.
     *
     * @var string
     */
    protected $table = 'order_product';

    /**
     * The attributes that are mass assignable.
     * These columns exist on the 'order_product' pivot table.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    /**
     * Indicates if the IDs are auto-incrementing.
     * Pivot tables often have composite primary keys, so we set this to true
     * because our 'order_product' table has a standard 'id' primary key.
     *
     * @var bool
     */
    public $incrementing = true;
}
