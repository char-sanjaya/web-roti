<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Order
 *
 * Represents an order in the application.
 *
 * @package App\Models
 */
class Order extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'orders';

    /**
     * The attributes that are mass assignable.
     * This array is updated to match the 'orders' table schema.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_number',
        'user_id',
        'name',
        'address',
        'phone',
        'status',
        'order_date',
        'subtotal',
        'shipping_fee',
        'total_price',
        'payment_status',
        'payment_method',
    ];
    protected $casts = [
        'order_date' => 'date', // <-- Baris ini akan mengubah string menjadi objek tanggal
    ];
    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The products that belong to the order.
     * This relationship is renamed from 'services' to 'products'.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    /**
     * Get the payment associated with the order.
     */
    public function payment()
    {
        // Explicitly defining the foreign key 'order_id' for clarity.
        return $this->hasOne(Payment::class, 'order_id');
    }

    /**
     * Get the transaction history for the order.
     */
    public function transactionHistories()
    {
        // Explicitly defining the foreign key 'order_id' for clarity.
        return $this->hasMany(TransactionHistory::class, 'order_id');
    }
}
