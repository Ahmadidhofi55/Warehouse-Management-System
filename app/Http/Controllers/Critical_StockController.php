<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class Critical_StockController extends Controller
{
    public function criticalStock()
    {
        $criticalProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')->orderBy('stock_quantity', 'asc')->paginate();
        return view('admin.critical_stock.index', compact('criticalProducts'));
    }

     public function criticalStock2()
    {
        $criticalProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')->orderBy('stock_quantity', 'asc')->paginate();
        return view('manager.critical_stock.index', compact('criticalProducts'));
    }
}
