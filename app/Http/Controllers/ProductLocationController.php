<?php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductLocation;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class ProductLocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.product_location.index');
    }

    public function index2()
    {
        return view('manager.product_location.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products   = Product::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('warehouse_name')->get();
        return view('admin.product_location.create', compact('products', 'warehouses'));
    }

    public function create2()
    {
        $products   = Product::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('warehouse_name')->get();
        return view('manager.product_location.create', compact('products', 'warehouses'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'warehouse_id'  => 'required|exists:warehouses,id',
            'rack_number'   => 'required|string|max:50',
            'shelf_code'    => 'nullable|string|max:50',
            'special_notes' => 'nullable|string|max:255',
        ]);

        try {
            ProductLocation::create($validatedData);
            return redirect()->route('manager.productlocation.index')->with('success', 'Product location added successfully!');
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry') && str_contains($e->getMessage(), 'for key \'product_locations_product_id_warehouse_id_rack_number_unique\'')) {
                return redirect()->back()->withInput()->with('error', 'A product location with the same Product, Warehouse, and Rack Number already exists.');
            }
            return redirect()->back()->withInput()->with('error', 'Failed to add product location: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'warehouse_id'  => 'required|exists:warehouses,id',
            'rack_number'   => 'required|string|max:50',
            'shelf_code'    => 'nullable|string|max:50',
            'special_notes' => 'nullable|string|max:255',
        ]);

        try {
            ProductLocation::create($validatedData);
            return redirect()->route('admin.product_locations.index')->with('success', 'Product location added successfully!');
        } catch (\Exception $e) {
            if (str_contains($e->getMessage(), 'Duplicate entry') && str_contains($e->getMessage(), 'for key \'product_locations_product_id_warehouse_id_rack_number_unique\'')) {
                return redirect()->back()->withInput()->with('error', 'A product location with the same Product, Warehouse, and Rack Number already exists.');
            }
            return redirect()->back()->withInput()->with('error', 'Failed to add product location: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(ProductLocation $productLocation)
    {
        $productLocation->load(['product', 'warehouse']);
        return view('admin.product_location.show', compact('productLocation'));
    }

    public function show2($id)
    {
        $productLocation = ProductLocation::findOrFail($id);
        $productLocation->load(['product', 'warehouse']);
        return view('manager.product_location.show', compact('productLocation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProductLocation $productLocation)
    {
        $products   = Product::orderBy('name')->get();
        $warehouses = Warehouse::orderBy('warehouse_name')->get();
        return view('admin.product_location.edit', compact('productLocation', 'products', 'warehouses'));
    }

    public function edit2($id)
    {
        $productLocation = ProductLocation::findOrFail($id);
        $products        = Product::orderBy('name')->get();
        $warehouses      = Warehouse::orderBy('warehouse_name')->get();
        return view('manager.product_location.edit', compact('productLocation', 'products', 'warehouses'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $productLocation = ProductLocation::findOrFail($id);
        $validatedData   = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'warehouse_id'  => 'required|exists:warehouses,id',
            'rack_number'   => [
                'required',
                'string',
                'max:50',
                Rule::unique('product_locations')->where(function ($query) use ($request) {
                    return $query->where('product_id', $request->input('product_id'))
                        ->where('warehouse_id', $request->input('warehouse_id'));
                })->ignore($productLocation->id),
            ],
            'shelf_code'    => 'nullable|string|max:50',
            'special_notes' => 'nullable|string|max:255',
        ], [
            'rack_number.unique' => 'A product location with the same Product, Warehouse, and Rack Number already exists.',
        ]);

        try {
            $productLocation->update($validatedData);
            dd($productLocation);
            return redirect()->route('admin.product_locations.index')->with('success', 'Product location updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update product location: ' . $e->getMessage());
        }
    }

    public function update2(Request $request, $id)
    {
        $productLocation = ProductLocation::findOrFail($id);
        $validatedData   = $request->validate([
            'product_id'    => 'required|exists:products,id',
            'warehouse_id'  => 'required|exists:warehouses,id',
            'rack_number'   => [
                'required',
                'string',
                'max:50',
                Rule::unique('product_locations')->where(function ($query) use ($request) {
                    return $query->where('product_id', $request->input('product_id'))
                        ->where('warehouse_id', $request->input('warehouse_id'));
                })->ignore($productLocation->id),
            ],
            'shelf_code'    => 'nullable|string|max:50',
            'special_notes' => 'nullable|string|max:255',
        ], [
            'rack_number.unique' => 'A product location with the same Product, Warehouse, and Rack Number already exists.',
        ]);

        try {
            $productLocation->update($validatedData);
            dd($productLocation);
            return redirect()->route('manager.productlocation.index')->with('success', 'Product location updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', 'Failed to update product location: ' . $e->getMessage());
        }
    }

/**
 * Remove the specified resource from storage.
 */
    public function destroy(ProductLocation $productLocation)
    {
        try {
            $productLocation->delete();
            if (request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Product location deleted successfully.']);
            }
            return redirect()->route('admin.product_locations.index')->with('success', 'Product location deleted successfully!');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete product location: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', 'Failed to delete product location: ' . $e->getMessage());
        }
    }

    public function destroy2(ProductLocation $productLocation)
    {
        try {
            $productLocation->delete();
            if (request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Product location deleted successfully.']);
            }
            return redirect()->route('manager.productlocation.index')->with('success', 'Product location deleted successfully!');
        } catch (\Exception $e) {
            if (request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Failed to delete product location: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', 'Failed to delete product location: ' . $e->getMessage());
        }
    }

/**
 * Server-side DataTables for Product Locations.
 */
    public function data()
    {
        $productLocations = ProductLocation::with(['product', 'warehouse'])
            ->select('product_locations.*');

        return DataTables::of($productLocations)
            ->addIndexColumn()
            ->addColumn('product_name', function ($productLocation) {
                return $productLocation->product->name ?? 'N/A';
            })
            ->addColumn('warehouse_name', function ($productLocation) {
                return $productLocation->warehouse->warehouse_name ?? 'N/A';
            })
            ->addColumn('action', function ($productLocation) {
                $viewUrl   = route('admin.product_locations.show', $productLocation->id);
                $editUrl   = route('admin.product_locations.edit', $productLocation->id);
                $deleteUrl = route('admin.product_locations.destroy', $productLocation->id);

                $buttons = '';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-info btn-sm mr-1" title="View"><i class="fas fa-eye"></i></a>';
                $buttons .= '<a href="' . $editUrl . '" class="btn btn-warning btn-sm mr-1" title="Edit"><i class="fas fa-edit"></i></a>';
                $buttons .= '
                    <button type="button" class="btn btn-danger btn-sm delete-btn"
                            data-toggle="modal" data-target="#deleteProductLocationModal"
                            data-id="' . $productLocation->id . '"
                            data-product_name="' . ($productLocation->product->name ?? 'N/A') . '"
                            data-warehouse_name="' . ($productLocation->warehouse->name ?? 'N/A') . '"
                            data-rack_number="' . $productLocation->rack_number . '"
                            title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>';
                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function data2()
    {
        $productLocations = ProductLocation::with(['product', 'warehouse'])
            ->select('product_locations.*');

        return DataTables::of($productLocations)
            ->addIndexColumn()
            ->addColumn('product_name', function ($productLocation) {
                return $productLocation->product->name ?? 'N/A';
            })
            ->addColumn('warehouse_name', function ($productLocation) {
                return $productLocation->warehouse->warehouse_name ?? 'N/A';
            })
            ->addColumn('action', function ($productLocation) {
                $viewUrl   = route('manager.productlocation.show', $productLocation->id);
                $editUrl   = route('manager.productlocation.edit', $productLocation->id);
                $deleteUrl = route('manager.productlocation.destroy', $productLocation->id);

                $buttons = '';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-info btn-sm mr-1" title="View"><i class="fas fa-eye"></i></a>';
                $buttons .= '<a href="' . $editUrl . '" class="btn btn-warning btn-sm mr-1" title="Edit"><i class="fas fa-edit"></i></a>';
                $buttons .= '
                    <button type="button" class="btn btn-danger btn-sm delete-btn"
                            data-toggle="modal" data-target="#deleteProductLocationModal"
                            data-id="' . $productLocation->id . '"
                            data-product_name="' . ($productLocation->product->name ?? 'N/A') . '"
                            data-warehouse_name="' . ($productLocation->warehouse->warehouse_name ?? 'N/A') . '"
                            data-rack_number="' . $productLocation->rack_number . '"
                            title="Delete">
                        <i class="fas fa-trash"></i>
                    </button>';
                return $buttons;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function productLocationIndex(Request $request)
    {
        $products   = collect(); 
        $searchTerm = $request->input('search');

        if ($searchTerm) {
            $products = Product::with(['productLocations.warehouse'])
                ->where('name', 'like', '%' . $searchTerm . '%')
                ->orWhere('sku', 'like', '%' . $searchTerm . '%')
                ->get();
        }

        return view('staff.product_location.index', compact('products', 'searchTerm'));
    }
}
