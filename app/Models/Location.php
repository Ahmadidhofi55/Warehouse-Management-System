<?php

namespace App\Models;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_code',
        'warehouse_id',
    ];

    /**
     * Setiap lokasi dimiliki oleh satu gudang.
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }
}
