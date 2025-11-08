<?php

namespace App\Models;

use App\Models\Product;
use App\Models\OutboundOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OutboundOrderDetail extends Model
{
    use HasFactory;

    // Nama tabel secara eksplisit
    protected $table = 'outbound_order_details';

    protected $fillable = [
        'outbound_order_id',
        'product_id',
        'quantity_ordered',
    ];

    /**
     * Detail ini milik satu order keluar.
     */
    public function outboundOrder()
    {
        return $this->belongsTo(OutboundOrder::class);
    }

    /**
     * Detail ini merujuk ke satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
