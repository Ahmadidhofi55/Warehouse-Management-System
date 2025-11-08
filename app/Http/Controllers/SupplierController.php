<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.suplier.index');
    }

      public function index2()
    {
        return view('manager.suplier.index');
    }

    public function data()
    {
        try {
            $suppliers = Supplier::select([
                'id',
                'supplier_name',
                'contact_person',
                'phone',
                'address',
                'created_at',
            ]);

            return DataTables::of($suppliers)
                ->addIndexColumn()
                ->editColumn('address', function ($supplier) {
                    $addressText = $supplier->address ?? '';

                    $words = explode(' ', $addressText);

                    $limitedWords = array_slice($words, 0, 3);

                    $shortAddress = implode(' ', $limitedWords);

                    if (count($words) > 4) {
                        $shortAddress .= '...';
                    }

                    return $shortAddress;
                })
                ->addColumn('action', function ($supplier) {
                    $showUrl = route('admin.suppliers.show', $supplier->id);
                    $editUrl = route('admin.suppliers.edit', $supplier->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $supplier->id . '" title="Delete Supplier">
                            <i class="fas fa-trash"></i>
                        </button>';
                    return '
                        <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Supplier">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Supplier">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Supplier Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw'            => request()->input('draw', 1),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'An internal server error occurred while fetching data. Check server logs for details.',
                'debug_message'   => $e->getMessage(),
                'debug_file'      => $e->getFile(),
                'debug_line'      => $e->getLine(),
            ], 500);
        }
    }

      public function data2()
    {
        try {
            $suppliers = Supplier::select([
                'id',
                'supplier_name',
                'contact_person',
                'phone',
                'address',
                'created_at',
            ]);

            return DataTables::of($suppliers)
                ->addIndexColumn()
                ->editColumn('address', function ($supplier) {
                    $addressText = $supplier->address ?? '';

                    $words = explode(' ', $addressText);

                    $limitedWords = array_slice($words, 0, 3);

                    $shortAddress = implode(' ', $limitedWords);

                    if (count($words) > 4) {
                        $shortAddress .= '...';
                    }

                    return $shortAddress;
                })
                ->addColumn('action', function ($supplier) {
                    $showUrl = route('manager.suppliers.show', $supplier->id);
                    $editUrl = route('manager.suppliers.edit', $supplier->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $supplier->id . '" title="Delete Supplier">
                            <i class="fas fa-trash"></i>
                        </button>';
                    return '
                        <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Supplier">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Supplier">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Supplier Error: ' . $e->getMessage(), [
                'file'  => $e->getFile(),
                'line'  => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw'            => request()->input('draw', 1),
                'recordsTotal'    => 0,
                'recordsFiltered' => 0,
                'data'            => [],
                'error'           => 'An internal server error occurred while fetching data. Check server logs for details.',
                'debug_message'   => $e->getMessage(),
                'debug_file'      => $e->getFile(),
                'debug_line'      => $e->getLine(),
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     * Menampilkan form untuk membuat supplier baru.
     */
    public function create()
    {
        return view('admin.suplier.create');
    }

     public function create2()
    {
        return view('manager.suplier.create');
    }


    /**
     * Store a newly created resource in storage.
     * Menyimpan data supplier baru ke database.
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        $validatedData = $request->validate([
            'supplier_name'  => 'required|string|max:255|unique:suppliers,supplier_name',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
        ]);

        $supplier = Supplier::create($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Supplier: ' . $supplier->supplier_name,
        ]);
        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function store2(Request $request)
    {
        // Validasi input dari form
        $validatedData = $request->validate([
            'supplier_name'  => 'required|string|max:255|unique:suppliers,supplier_name',
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
        ]);

        $supplier = Supplier::create($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Supplier: ' . $supplier->supplier_name,
        ]);
        return redirect()->route('manager.suppliers.index')->with('success', 'Supplier created successfully.');
    }

    /**
     * Display the specified resource.
     * Menampilkan detail dari satu supplier.
     */
    public function show(Supplier $supplier)
    {
        return view('admin.suplier.show', compact('supplier'));
    }

    public function show2(Supplier $supplier)
    {
        return view('manager.suplier.show', compact('supplier'));
    }

    /**
     * Show the form for editing the specified resource.
     * Menampilkan form untuk mengedit supplier.
     */
    public function edit(Supplier $supplier)
    {
        return view('admin.suplier.edit', compact('supplier'));
    }

     public function edit2(Supplier $supplier)
    {
        return view('manager.suplier.edit', compact('supplier'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        $oldSupplierData = $supplier->toArray();
        $validatedData   = $request->validate([
            'supplier_name'  => ['required', 'string', 'max:255', Rule::unique('suppliers')->ignore($supplier->id)],
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
        ]);

        $supplier->update($validatedData);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' updated supplier: ' . $supplier->supplier_name,
        ]);
        return redirect()->route('admin.suppliers.index')->with('success', 'Supplier updated successfully.');
    }

     public function update2(Request $request, Supplier $supplier)
    {
        $oldSupplierData = $supplier->toArray();
        $validatedData   = $request->validate([
            'supplier_name'  => ['required', 'string', 'max:255', Rule::unique('suppliers')->ignore($supplier->id)],
            'contact_person' => 'nullable|string|max:255',
            'phone'          => 'nullable|string|max:20',
            'address'        => 'nullable|string',
        ]);

        $supplier->update($validatedData);

        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' updated supplier: ' . $supplier->supplier_name,
        ]);
        return redirect()->route('manager.suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     * Menghapus supplier dari database.
     */
    public function destroy(supplier $supplier)
    {
        try {
            $supplierName = $supplier->supplier_name;
            $supplierId   = $supplier->id;
            $supplier->delete();
            //activity log
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted supplier: ' . $supplier->supplier_name,
            ]);
            return redirect()->route('admin.suppliers.index')->with('success', 'Supplier deleted successfully.');
        } catch (QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('admin.settings.index')->with('error', 'Cannot delete supplier because it is currently associated with products or other records.');
            }
            throw $e;
        }
    }

      public function destroy2(supplier $supplier)
    {
        try {
            $supplierName = $supplier->supplier_name;
            $supplierId   = $supplier->id;
            $supplier->delete();
            //activity log
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted supplier: ' . $supplier->supplier_name,
            ]);
            return redirect()->route('manager.suppliers.index')->with('success', 'Supplier deleted successfully.');
        } catch (QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('manager.settings.index')->with('error', 'Cannot delete supplier because it is currently associated with products or other records.');
            }
            throw $e;
        }
    }
}
