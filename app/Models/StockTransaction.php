<?php

namespace App\Models;

use App\Models\User;
use App\Models\Location;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class StockTransaction extends Model
{
     use HasFactory;

    // Menonaktifkan timestamps `created_at` dan `updated_at` karena kita punya `transaction_time`
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'location_id',
        'user_id',
        'transaction_type',
        'quantity_change',
        'reference_order_id',
        'transaction_time',
    ];

    /**
     * Transaksi ini merujuk ke satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Transaksi ini terjadi di satu lokasi.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    /**
     * Transaksi ini dicatat oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
