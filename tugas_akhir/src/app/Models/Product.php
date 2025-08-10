<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * Class Product
 *
 * Represents a product in the application.
 *
 * @package App\Models
 */
class Product extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'products';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'image',
        'name',         // Mengganti 'service_name' menjadi 'name'
        'description',
        'price',
        'quantity',     // Mengganti 'is_home_service' menjadi 'quantity'
    ];

    protected $appends = ['image_url']; // <-- 1. Tambahkan ini
    /**
     * The orders that belong to the product.
     *
     * This defines a many-to-many relationship between Product and Order,
     * using the 'order_product' table as the pivot.
     * It also specifies that 'quantity' and 'price' should be retrieved
     * from the pivot table.
     */
    public function orders()
    {
        return $this->belongsToMany(Order::class, 'order_product')
            ->withPivot('quantity', 'price')
            ->withTimestamps();
    }

    /**
     * Get the full URL for the product's image.
     *
     * @return string|null
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            // Menggunakan Storage::url() yang otomatis membuat link symlink yang benar
            return Storage::disk('public')->url($this->image);
        }
        
        // Jika tidak ada gambar, kembalikan URL placeholder
        return 'https://placehold.co/600x400/e2e8f0/e2e8f0?text=No+Image';
    }
}
