<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Yajra\DataTables\Facades\DataTables;

class InventoryController extends Controller
{
    public function index()
    {
        return view('admin.inventory.index');
    }

    public function index2()
    {
        return view('manager.inventory.index');
    }
    public function data()
    {
        $products = Product::with('category')
            ->select(['id', 'name', 'sku', 'stock_quantity', 'category_id', 'created_at']);
        return DataTables::of($products)
            ->addColumn('category_name', function ($product) {
                return $product->category->category_name ?? 'N/A';
            })
            ->addColumn('action', function ($product) {
                $viewUrl = route('admin.products.show', $product->id);
                return '<a href="' . $viewUrl . '" class="btn btn-info btn-sm" title="View Details"><i class="fas fa-eye"></i></a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function data2()
    {
        $products = Product::with('category')
            ->select(['id', 'name', 'sku', 'stock_quantity', 'category_id', 'created_at']);
        return DataTables::of($products)
            ->addColumn('category_name', function ($product) {
                return $product->category->category_name ?? 'N/A';
            })
            ->addColumn('action', function ($product) {
                $viewUrl = route('admin.products.show', $product->id);
                return '<a href="' . $viewUrl . '" class="btn btn-info btn-sm" title="View Details"><i class="fas fa-eye"></i></a>';
            })
            ->rawColumns(['action'])
            ->make(true);
    }
}
