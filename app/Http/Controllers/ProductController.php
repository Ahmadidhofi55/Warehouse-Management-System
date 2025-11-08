<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\unit;
use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class ProductController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.product.index');
    }

    public function index2()
    {
        return view('manager.product.index');
    }

    /**
     * Server-side DataTables.
     */
    public function data()
    {
        try {
            $products = Product::with(['category', 'unit', 'supplier'])
                ->select('products.*');

            return DataTables::of($products)
                ->addIndexColumn()
                ->addColumn('category.name', function ($product) {
                    return $product->category ? $product->category->category_name : 'N/A';
                })
                ->addColumn('unit.name', function ($product) {
                    return $product->unit ? $product->unit->name : 'N/A';
                })
                ->addColumn('supplier.supplier_name', function ($product) {
                    if ($product->supplier) {
                        $supplierName = $product->supplier->supplier_name;
                        $words        = explode(' ', $supplierName);
                        $limitedWords = array_slice($words, 0, 2);
                        $shortName    = implode(' ', $limitedWords);
                        if (count($words) > 2) {
                            $shortName .= '...';
                        }
                        return $shortName;
                    }
                    return 'N/A';
                })

                ->addColumn('action', function ($product) {
                    $showUrl = route('admin.products.show', $product->id);
                    $editUrl = route('admin.products.edit', $product->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $product->id . '" title="Delete Product">
                            <i class="fas fa-trash"></i>
                        </button>';

                    return '
                        <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Product">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Product">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Product Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw'            => request()->input('draw', 1),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'An internal server error occurred while fetching product data. Check server logs for details.',
                'debug_message'   => $e->getMessage(),
                'debug_file'      => $e->getFile(),
                'debug_line'      => $e->getLine(),
            ], 500);
        }
    }

    public function data2()
    {
        try {
            $products = Product::with(['category', 'unit', 'supplier'])
                ->select('products.*');

            return DataTables::of($products)
                ->addIndexColumn()
                ->addColumn('category.name', function ($product) {
                    return $product->category ? $product->category->category_name : 'N/A';
                })
                ->addColumn('unit.name', function ($product) {
                    return $product->unit ? $product->unit->name : 'N/A';
                })
                ->addColumn('supplier.supplier_name', function ($product) {
                    if ($product->supplier) {
                        $supplierName = $product->supplier->supplier_name;
                        $words        = explode(' ', $supplierName);
                        $limitedWords = array_slice($words, 0, 2);
                        $shortName    = implode(' ', $limitedWords);
                        if (count($words) > 2) {
                            $shortName .= '...';
                        }
                        return $shortName;
                    }
                    return 'N/A';
                })

                ->addColumn('action', function ($product) {
                    $showUrl = route('manager.products.show', $product->id);
                    $editUrl = route('manager.products.edit', $product->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $product->id . '" title="Delete Product">
                            <i class="fas fa-trash"></i>
                        </button>';

                    return '
                        <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Product">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Product">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Product Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw'            => request()->input('draw', 1),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'An internal server error occurred while fetching product data. Check server logs for details.',
                'debug_message'   => $e->getMessage(),
                'debug_file'      => $e->getFile(),
                'debug_line'      => $e->getLine(),
            ], 500);
        }
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        $units      = Unit::all();
        $suppliers  = Supplier::all();
        return view('admin.product.create', compact('categories', 'units', 'suppliers'));
    }

    public function create2()
    {
        $categories = Category::all();
        $units      = Unit::all();
        $suppliers  = Supplier::all();
        return view('manager.product.create', compact('categories', 'units', 'suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'sku'             => 'required|string|max:50|unique:products,sku',
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'unit_id'         => 'required|exists:units,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'price'           => 'required|numeric|min:0',
            'weight'          => 'nullable|numeric|min:0',
            'dimensions'      => 'nullable|string|max:100',
            'min_stock_level' => 'required|integer|min:0',
            'max_stock_level' => 'nullable|integer|min:0',
            'status'          => 'required|in:active,inactive,discontinued',
            'stock_quantity'  => 'required|integer|min:0',
        ]);

        $validatedData['last_stock_update'] = now();

        $product = Product::create($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Product: ' . $product->name,
        ]);
        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'sku'             => 'required|string|max:50|unique:products,sku',
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'unit_id'         => 'required|exists:units,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'price'           => 'required|numeric|min:0',
            'weight'          => 'nullable|numeric|min:0',
            'dimensions'      => 'nullable|string|max:100',
            'min_stock_level' => 'required|integer|min:0',
            'max_stock_level' => 'nullable|integer|min:0',
            'status'          => 'required|in:active,inactive,discontinued',
            'stock_quantity'  => 'required|integer|min:0',
        ]);

        $validatedData['last_stock_update'] = now();

        $product = Product::create($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Product: ' . $product->name,
        ]);
        return redirect()->route('manager.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.product.show', compact('product'));
    }

    public function show2(Product $product)
    {
        return view('manager.product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        $units      = Unit::all();
        $suppliers  = Supplier::all();
        return view('admin.product.edit', compact('product', 'categories', 'units', 'suppliers'));
    }

    public function edit2(Product $product)
    {
        $categories = Category::all();
        $units      = Unit::all();
        $suppliers  = Supplier::all();
        return view('manager.product.edit', compact('product', 'categories', 'units', 'suppliers'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'sku'             => ['required', 'string', 'max:50', Rule::unique('products')->ignore($product->id)],
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'unit_id'         => 'required|exists:units,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'price'           => 'required|numeric|min:0',
            'weight'          => 'nullable|numeric|min:0',
            'dimensions'      => 'nullable|string|max:100',
            'min_stock_level' => 'required|integer|min:0',
            'max_stock_level' => 'nullable|integer|min:0',
            'status'          => 'required|in:active,inactive,discontinued',
            'stock_quantity'  => 'required|integer|min:0',
        ]);
        if ($product->stock_quantity != $validatedData['stock_quantity']) {
            $validatedData['last_stock_update'] = now();
        }
        $product->update($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Product: ' . $product->name,
        ]);
        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function update2(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'sku'             => ['required', 'string', 'max:50', Rule::unique('products')->ignore($product->id)],
            'name'            => 'required|string|max:255',
            'description'     => 'nullable|string',
            'category_id'     => 'nullable|exists:categories,id',
            'unit_id'         => 'required|exists:units,id',
            'supplier_id'     => 'nullable|exists:suppliers,id',
            'price'           => 'required|numeric|min:0',
            'weight'          => 'nullable|numeric|min:0',
            'dimensions'      => 'nullable|string|max:100',
            'min_stock_level' => 'required|integer|min:0',
            'max_stock_level' => 'nullable|integer|min:0',
            'status'          => 'required|in:active,inactive,discontinued',
            'stock_quantity'  => 'required|integer|min:0',
        ]);
        if ($product->stock_quantity != $validatedData['stock_quantity']) {
            $validatedData['last_stock_update'] = now();
        }
        $product->update($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Product: ' . $product->name,
        ]);
        return redirect()->route('manager.products.index')->with('success', 'Product updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Product: ' . $product->name,
        ]);
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully.');
    }

    public function destroy2(Product $product)
    {
        $product->delete();
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Product: ' . $product->name,
        ]);
        return redirect()->route('manager.products.index')->with('success', 'Product deleted successfully.');
    }

    public function productStockIndex(Request $request)
    {
        $query = Product::with(['category', 'supplier', 'unit'])
                        ->orderBy('name', 'asc');
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        if ($request->has('low_stock') && $request->low_stock == '1') {
            $query->whereColumn('stock_quantity', '<=', 'min_stock_level') 
                  ->orWhere(function ($q) {
                      $q->whereNull('min_stock_level')
                        ->orWhere('min_stock_level', 0)
                        ->where('stock_quantity', '<=', 10);
                  });
        }

        $products = $query->paginate(10);

        return view('staff.product_stock.index', compact('products'));
    }

   public function stockOpnameIndex(Request $request)
    {
        $query = Product::with(['category', 'supplier', 'unit'])
                        ->orderBy('name', 'asc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('sku', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }
        
        $products = $query->paginate(10);

        return view('staff.stock_opname.index', compact('products'));
    }

    public function stockOpnameAdjustStore(Request $request)
    {
        $request->validate([
            'physical_stocks' => 'required|array',
            'physical_stocks.*' => 'nullable|integer|min:0', 
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id',
            'opname_notes' => 'nullable|string|max:500', 
        ]);

        $adjustedCount = 0;
        try {
            DB::transaction(function () use ($request, &$adjustedCount) {
                foreach ($request->product_ids as $productId) {
                    $physicalStockInput = $request->input("physical_stocks.{$productId}");
                    if (isset($physicalStockInput)) {
                        $product = Product::find($productId);

                        if ($product && (int)$physicalStockInput !== $product->stock_quantity) {
                            $oldStock = $product->stock_quantity;
                            $product->stock_quantity = (int)$physicalStockInput;
                            $product->last_stock_update = Carbon::now();
                            $product->save();
                            $adjustedCount++;
                        }
                    }
                }
            });
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to adjust stock: ' . $e->getMessage())->withInput();
        }

        if ($adjustedCount > 0) {
            return redirect()->route('staff.productstock.index')->with('success', $adjustedCount . ' products stock adjusted successfully!');
        } else {
            return redirect()->route('staff.productstock.index')->with('info', 'No stock changes were made.');
        }
    }
}
