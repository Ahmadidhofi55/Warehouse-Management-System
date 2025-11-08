<?php
namespace App\Models;

use App\Models\InboundOrder;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InboundOrderDetail extends Model
{
    use HasFactory;

    protected $table    = 'inbound_order_details';
    protected $fillable = [
        'inbound_order_id',
        'product_id',
        'quantity_expected',
        'quantity_received',
    ];

    /**
     * Detail ini milik satu order masuk.
     */
    public function inboundOrder()
    {
        return $this->belongsTo(InboundOrder::class);
    }

    /**
     * Detail ini merujuk ke satu produk.
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
