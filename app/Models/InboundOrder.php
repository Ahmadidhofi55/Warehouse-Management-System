<?php
namespace App\Models;

use App\Models\InboundOrderDetail;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InboundOrder extends Model
{
    use HasFactory;

    protected $table    = 'inbound_orders';
    protected $fillable = [
        'order_number',
        'supplier_id',
        'expected_date',
        'received_date',
        'status',
    ];

    protected $casts = [
        'expected_date' => 'date',
        'received_date' => 'date',
    ];
    /**
     * Order masuk ini berasal dari satu supplier.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Order masuk ini memiliki banyak detail produk.
     */
    public function details()
    {
        return $this->hasMany(InboundOrderDetail::class);
    }
}
