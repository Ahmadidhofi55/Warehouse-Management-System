<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class unit extends Model
{
      use HasFactory;

    protected $fillable = [
        'name',
        'short_code',
        'description',
        'is_active',
    ];

    /**
     * Get the products that belong to the unit.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
