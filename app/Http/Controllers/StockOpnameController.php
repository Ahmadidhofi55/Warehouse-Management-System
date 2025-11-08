<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class StockOpnameController extends Controller
{
    /**
     * Display the Stock Opname page.
     */
    public function index()
    {
        return view('admin.stock_opname.index');
    }

     public function index2()
    {
        return view('manager.stock_opname.index');
    }

    /**
     * Fetch product data for DataTables (server-side processing)
     * for Stock Opname purposes.
     */
    public function getProductsData(Request $request)
    {
        if ($request->ajax()) {
            $data = Product::select(['id', 'name', 'sku', 'stock_quantity']);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('physical_stock_input', function (Product $product) {
                    return '<input type="number" name="physical_stock[' . $product->id . ']" ' .
                    'class="form-control form-control-sm physical-stock-input" ' .
                    'value="' . $product->stock_quantity . '" min="0" data-product-id="' . $product->id . '">';
                })
                ->addColumn('system_stock', function (Product $product) {
                    return '<span class="system-stock-value" data-product-id="' . $product->id . '">' . $product->stock_quantity . '</span>';
                })
                ->addColumn('difference', function (Product $product) {
                    return '<span class="difference-value text-muted" data-product-id="' . $product->id . '"></span>';
                })
                ->rawColumns(['physical_stock_input', 'system_stock', 'difference'])
                ->make(true);
        }
    }

      public function getProductsData2(Request $request)
    {
        if ($request->ajax()) {
            $data = Product::select(['id', 'name', 'sku', 'stock_quantity']);

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('physical_stock_input', function (Product $product) {
                    return '<input type="number" name="physical_stock[' . $product->id . ']" ' .
                    'class="form-control form-control-sm physical-stock-input" ' .
                    'value="' . $product->stock_quantity . '" min="0" data-product-id="' . $product->id . '">';
                })
                ->addColumn('system_stock', function (Product $product) {
                    return '<span class="system-stock-value" data-product-id="' . $product->id . '">' . $product->stock_quantity . '</span>';
                })
                ->addColumn('difference', function (Product $product) {
                    return '<span class="difference-value text-muted" data-product-id="' . $product->id . '"></span>';
                })
                ->rawColumns(['physical_stock_input', 'system_stock', 'difference'])
                ->make(true);
        }
    }

    /**
     * Stores the results of the Stock Opname.
     * This implementation is very basic; you will need to expand it.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'physical_stock'   => 'required|array',
            'physical_stock.*' => 'required|integer|min:0',
        ]);

        foreach ($validatedData['physical_stock'] as $productId => $physicalStock) {
            $product = Product::find($productId);
            if ($product) {
                $product->stock_quantity = $physicalStock;
                $product->save();
                $product->update(['last_stock_update' => now()]);
                Log::info("Stock Opname: Product ID {$productId}, Physical: {$physicalStock}, System: {$product->stock_quantity}");
            }
        }

        return redirect()->route('admin.stockopname.index')->with('success', 'Stock opname submitted successfully! (Processing logic to be implemented)');
    }
      public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'physical_stock'   => 'required|array',
            'physical_stock.*' => 'required|integer|min:0',
        ]);

        foreach ($validatedData['physical_stock'] as $productId => $physicalStock) {
            $product = Product::find($productId);
            if ($product) {
                $product->stock_quantity = $physicalStock;
                $product->save();
                $product->update(['last_stock_update' => now()]);
                Log::info("Stock Opname: Product ID {$productId}, Physical: {$physicalStock}, System: {$product->stock_quantity}");
            }
        }

        return redirect()->route('manager.stockopname.index')->with('success', 'Stock opname submitted successfully! (Processing logic to be implemented)');
    }
}
