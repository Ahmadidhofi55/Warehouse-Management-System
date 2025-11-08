<?php

namespace App\Models;

use App\Models\OutboundOrder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Customer extends Model
{
     use HasFactory;

    protected $fillable = [
        'customer_name',
        'contact_person',
        'phone',
        'address',
    ];

    /**
     * Satu customer bisa memiliki banyak order keluar (outbound).
     */
    public function outboundOrders()
    {
        return $this->hasMany(OutboundOrder::class);
    }
}
