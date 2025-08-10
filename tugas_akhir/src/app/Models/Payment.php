<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Payment
 *
 * Represents a payment transaction for an order.
 *
 * @package App\Models
 */
class Payment extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'payments';

    /**
     * The attributes that are mass assignable.
     * Updated to match the 'payments' table schema, including integration fields.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id', // Changed from 'booking_id'
        'payment_date',
        'payment_amount',
        'payment_method',
        'payment_status',
        'transaction_id', // Added for payment gateway integration
        'payment_token',  // Added for payment gateway integration
        'payment_details',// Added for storing gateway response
    ];

    /**
     * The attributes that should be cast.
     * 'payment_details' is cast to an array/object for easier handling.
     *
     * @var array
     */
    protected $casts = [
        'payment_date' => 'datetime',
        'payment_details' => 'array',
    ];

    /**
     * Get the order that this payment belongs to.
     * The relationship is renamed from 'booking' to 'order'.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}
