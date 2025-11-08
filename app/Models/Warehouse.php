<?php

namespace App\Models;

use App\Models\ProductLocation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Warehouse extends Model
{
    use HasFactory;

    protected $table = 'warehouses';

     /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'warehouse_code',
        'warehouse_name',
        'address',
    ];

    /**
     * Satu gudang memiliki banyak lokasi penyimpanan.
     */
    public function locations()
    {
        return $this->hasMany(Location::class);
    }

    /**
     * Get the product locations associated with the warehouse.
     */
   /**
     * Get the product locations associated with the warehouse.
     */
    public function productLocations()
    {
        return $this->hasMany(ProductLocation::class, 'warehouse_id', 'id');
    }
    
    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($warehouse) {
            if (empty($warehouse->warehouse_code)) {
                $lastWarehouse = static::latest('id')->first();
                $nextId = $lastWarehouse ? $lastWarehouse->id + 1 : 1;
                $warehouse->warehouse_code = 'WH-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
