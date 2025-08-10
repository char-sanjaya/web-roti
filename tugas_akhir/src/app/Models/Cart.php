<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Cart
 *
 * Represents an item in a user's shopping cart.
 *
 * @package App\Models
 */
class Cart extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'carts';

    /**
     * The attributes that are mass assignable.
     * Updated to use 'product_id' instead of 'service_id'.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity'
    ];

    /**
     * Get the user that owns the cart item.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product associated with the cart item.
     * The relationship method is renamed from 'service' to 'product'
     * and now points to the Product model.
     */
    public function product()
    {
        // Explicitly defining the foreign key 'product_id' for clarity.
        return $this->belongsTo(Product::class, 'product_id');
    }
}
