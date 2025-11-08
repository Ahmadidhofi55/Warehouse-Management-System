<?php

namespace App\Models;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OutboundOrder extends Model
{
    use HasFactory;

    protected $table ="outbound_orders";
    protected $fillable = [
        'order_number',
        'customer_id',
        'order_date',
        'shipping_date',
        'status',
    ];

    protected $casts = [
        'order_date' => 'date',
        'shipping_date' => 'date',
    ];
    /**
     * Order keluar ini ditujukan untuk satu customer.
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Order keluar ini memiliki banyak detail produk.
     */
    public function details()
    {
        return $this->hasMany(OutboundOrderDetail::class);
    }
}
