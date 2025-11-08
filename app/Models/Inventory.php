<?php

namespace App\Models;

use App\Models\Product;
use App\Models\Location;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Inventory extends Model
{
     use HasFactory;

    // Nama tabel secara eksplisit
    protected $table = 'inventory';

    protected $fillable = [
        'product_id',
        'location_id',
        'quantity_on_hand',
    ];

    /**
     * Inventaris ini merujuk ke satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Inventaris ini berada di satu lokasi.
     */
    public function location()
    {
        return $this->belongsTo(Location::class);
    }
}
