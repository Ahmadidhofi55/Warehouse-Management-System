<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'sku',
        'name',
        'description',
        'category_id',
        'unit_id',
        'supplier_id',
        'price',
        'weight',
        'dimensions',
        'min_stock_level',
        'max_stock_level',
        'status',
        'stock_quantity',
        'last_stock_update',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the unit that owns the Product.
     */
    public function unit()
    {
        return $this->belongsTo(unit::class);
    }

    /**
     * Get the supplier that owns the Product.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function productLocations()
    {
        return $this->hasMany(ProductLocation::class);
    }
}
