<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class WarehouseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.warehouse.index');
    }

    public function index2()
    {
        return view('manager.warehouse.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $lastWarehouse = Warehouse::latest('id')->first();
        $nextId        = $lastWarehouse ? $lastWarehouse->id + 1 : 1;
        $generatedCode = 'WH-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        return view('admin.warehouse.create', compact('generatedCode'));
    }

    public function create2()
    {
        $lastWarehouse = Warehouse::latest('id')->first();
        $nextId        = $lastWarehouse ? $lastWarehouse->id + 1 : 1;
        $generatedCode = 'WH-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);
        return view('manager.warehouse.create', compact('generatedCode'));
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'warehouse_code' => 'required|string|max:20|unique:warehouses,warehouse_code',
            'warehouse_name' => 'required|string|max:255',
            'address'        => 'nullable|string',
        ]);

        try {
           $warehouse = Warehouse::create($request->all());
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Warehouse: ' . $warehouse->warehouse_name,
            ]);
            return redirect()->route('admin.warehouses.index')->with('success', 'Warehouse created successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating warehouse: ' . $e->getMessage(), ['request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to create warehouse: ' . $e->getMessage());
        }
    }

     public function store2(Request $request)
    {
        $request->validate([
            'warehouse_code' => 'required|string|max:20|unique:warehouses,warehouse_code',
            'warehouse_name' => 'required|string|max:255',
            'address'        => 'nullable|string',
        ]);

        try {
           $warehouse = Warehouse::create($request->all());
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Warehouse: ' . $warehouse->warehouse_name,
            ]);
            return redirect()->route('manager.warehouses.index')->with('success', 'Warehouse created successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating warehouse: ' . $e->getMessage(), ['request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to create warehouse: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Warehouse $warehouse)
    {
        return view('admin.warehouse.show', compact('warehouse'));
    }

     public function show2(Warehouse $warehouse)
    {
        return view('manager.warehouse.show', compact('warehouse'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Warehouse $warehouse)
    {
        return view('admin.warehouse.edit', compact('warehouse'));
    }

     public function edit2(Warehouse $warehouse)
    {
        return view('manager.warehouse.edit', compact('warehouse'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'warehouse_code' => 'required|string|max:20|unique:warehouses,warehouse_code,' . $warehouse->id,
            'warehouse_name' => 'required|string|max:255',
            'address'        => 'nullable|string',
        ]);

        try {
            $warehouse->update($request->all());
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Warehouse: ' . $warehouse->warehouse_name,
            ]);
            return redirect()->route('admin.warehouses.index')->with('success', 'Warehouse updated successfully!');
        } catch (\Exception $e) {
            Log::error('Error updating warehouse: ' . $e->getMessage(), ['warehouse_id' => $warehouse->id, 'request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to update warehouse: ' . $e->getMessage());
        }
    }

     public function update2(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'warehouse_code' => 'required|string|max:20|unique:warehouses,warehouse_code,' . $warehouse->id,
            'warehouse_name' => 'required|string|max:255',
            'address'        => 'nullable|string',
        ]);

        try {
            $warehouse->update($request->all());
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Warehouse: ' . $warehouse->warehouse_name,
            ]);
            return redirect()->route('manager.warehouses.index')->with('success', 'Warehouse updated successfully!');
        } catch (\Exception $e) {
            Log::error('Error updating warehouse: ' . $e->getMessage(), ['warehouse_id' => $warehouse->id, 'request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to update warehouse: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
        public function destroy(Warehouse $warehouse)
    {
        try {
            $warehouseName = $warehouse->warehouse_name;
            $warehouse->delete();
            $warehouse = ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Warehouse: ' . $warehouseName,
            ]);
            return redirect()->route('admin.warehouses.index')->with('success', 'Warehouse "' . $warehouseName . '" deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Error deleting warehouse: ' . $e->getMessage(), ['warehouse_id' => $warehouse->id, 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->route('admin.warehouses.index')->with('error', 'Failed to delete warehouse: ' . $e->getMessage());
        }
    }

    public function destroy2(Warehouse $warehouse)
    {
        try {
            $warehouseName = $warehouse->warehouse_name;
            $warehouse->delete();
            $warehouse = ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Warehouse: ' . $warehouseName,
            ]);
            return redirect()->route('manager.warehouses.index')->with('success', 'Warehouse "' . $warehouseName . '" deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Error deleting warehouse: ' . $e->getMessage(), ['warehouse_id' => $warehouse->id, 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->route('manager.warehouses.index')->with('error', 'Failed to delete warehouse: ' . $e->getMessage());
        }
    }

    public function data()
    {
        try {
            $warehouses = Warehouse::select([
                'id',
                'warehouse_code',
                'warehouse_name',
                'address',
                'created_at',
            ]);

            return DataTables::of($warehouses)
                ->addIndexColumn()
                ->editColumn('address', function ($warehouse) {
                    $addressText  = $warehouse->address ?? '';
                    $words        = explode(' ', $addressText);
                    $limitedWords = array_slice($words, 0, 4);
                    $shortAddress = implode(' ', $limitedWords);

                    if (count($words) > 4) {
                        $shortAddress .= '...';
                    }
                    return $shortAddress;
                })
                ->addColumn('action', function ($warehouse) {
                    $showUrl = route('admin.warehouses.show', $warehouse->id);
                    $editUrl = route('admin.warehouses.edit', $warehouse->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $warehouse->id . '" title="Delete Warehouse">
                            <i class="fas fa-trash"></i>
                        </button>';
                    return '
                        <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Warehouse">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Warehouse">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Warehouse Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw'            => request()->input('draw', 1),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'An internal server error occurred while fetching warehouse data. Check server logs for details.',
                'debug_message'   => $e->getMessage(),
                'debug_file'      => $e->getFile(),
                'debug_line'      => $e->getLine(),
            ], 500);
        }
    }

      public function data2()
    {
        try {
            $warehouses = Warehouse::select([
                'id',
                'warehouse_code',
                'warehouse_name',
                'address',
                'created_at',
            ]);

            return DataTables::of($warehouses)
                ->addIndexColumn()
                ->editColumn('address', function ($warehouse) {
                    $addressText  = $warehouse->address ?? '';
                    $words        = explode(' ', $addressText);
                    $limitedWords = array_slice($words, 0, 4);
                    $shortAddress = implode(' ', $limitedWords);

                    if (count($words) > 4) {
                        $shortAddress .= '...';
                    }
                    return $shortAddress;
                })
                ->addColumn('action', function ($warehouse) {
                    $showUrl = route('manager.warehouses.show', $warehouse->id);
                    $editUrl = route('manager.warehouses.edit', $warehouse->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $warehouse->id . '" title="Delete Warehouse">
                            <i class="fas fa-trash"></i>
                        </button>';
                    return '
                        <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Warehouse">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Warehouse">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Warehouse Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw'            => request()->input('draw', 1),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'An internal server error occurred while fetching warehouse data. Check server logs for details.',
                'debug_message'   => $e->getMessage(),
                'debug_file'      => $e->getFile(),
                'debug_line'      => $e->getLine(),
            ], 500);
        }
    }
}
