<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Class TransactionHistory
 *
 * Tracks the assignment of an order to a worker and its progress.
 *
 * @package App\Models
 */
class TransactionHistory extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'transaction_histories';

    /**
     * The attributes that are mass assignable.
     * Updated to use 'order_id' to match the database schema.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_id', // Changed from 'booking_id'
        'worker_id',
        'status',
        'confirmation_status',
    ];

    /**
     * Get the order associated with this history record.
     * The relationship is renamed from 'booking' to 'order'.
     */
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    /**
     * Get the worker assigned to this transaction.
     */
    public function worker()
    {
        return $this->belongsTo(Worker::class, 'worker_id');
    }
}
