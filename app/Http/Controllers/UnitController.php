<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.unit.index');
    }

     public function index2()
    {
        return view('manager.unit.index');
    }

    /**
     * Server-side DataTables.
     */
    public function data()
    {
        $units = Unit::select(['id', 'name', 'short_code', 'description', 'is_active', 'created_at']);

        return DataTables::of($units)
            ->addIndexColumn()
            ->editColumn('is_active', function ($unit) {
                return $unit->is_active ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>';
            })
            ->addColumn('action', function ($unit) {
                $showUrl      = route('admin.units.show', $unit->id);
                $editUrl      = route('admin.units.edit', $unit->id);
                $deleteButton = '
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $unit->id . '" title="Delete Unit">
                        <i class="fas fa-trash"></i>
                    </button>';

                return '
                    <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Unit">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Unit">
                        <i class="fas fa-edit"></i>
                    </a>
                    ' . $deleteButton;
            })
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    public function data2()
    {
        $units = Unit::select(['id', 'name', 'short_code', 'description', 'is_active', 'created_at']);

        return DataTables::of($units)
            ->addIndexColumn()
            ->editColumn('is_active', function ($unit) {
                return $unit->is_active ? '<span class="badge badge-success">Active</span>' : '<span class="badge badge-danger">Inactive</span>';
            })
            ->addColumn('action', function ($unit) {
                $showUrl      = route('manager.units.show', $unit->id);
                $editUrl      = route('manager.units.edit', $unit->id);
                $deleteButton = '
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="' . $unit->id . '" title="Delete Unit">
                        <i class="fas fa-trash"></i>
                    </button>';

                return '
                    <a href="' . $showUrl . '" class="btn btn-info btn-sm" title="View Unit">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="' . $editUrl . '" class="btn btn-warning btn-sm" title="Edit Unit">
                        <i class="fas fa-edit"></i>
                    </a>
                    ' . $deleteButton;
            })
            ->rawColumns(['is_active', 'action'])
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unit.create');
    }

     public function create2()
    {
        return view('manager.unit.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'        => 'required|string|max:50|unique:units,name',
            'short_code'  => 'nullable|string|max:10|unique:units,short_code',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $unit = Unit::create($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Supplier: ' . $unit->name,
        ]);
        return redirect()->route('units.index')->with('success', 'Unit created successfully.');
    }

     public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'name'        => 'required|string|max:50|unique:units,name',
            'short_code'  => 'nullable|string|max:10|unique:units,short_code',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $unit = Unit::create($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Created Supplier: ' . $unit->name,
        ]);
        return redirect()->route('manager.units.index')->with('success', 'Unit created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Unit $unit)
    {
        return view('admin.unit.show', compact('unit'));
    }

     public function show2(Unit $unit)
    {
        return view('manager.unit.show', compact('unit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Unit $unit)
    {
        return view('admin.unit.edit', compact('unit'));
    }

     public function edit2(Unit $unit)
    {
        return view('manager.unit.edit', compact('unit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unit $unit)
    {
        $validatedData = $request->validate([
            'name'        => ['required', 'string', 'max:50', Rule::unique('units')->ignore($unit->id)],
            'short_code'  => ['nullable', 'string', 'max:10', Rule::unique('units')->ignore($unit->id)],
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $unit->update($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' updated supplier: ' . $unit->name,
        ]);
        return redirect()->route('admin.units.index')->with('success', 'Unit updated successfully.');
    }

      public function update2(Request $request, Unit $unit)
    {
        $validatedData = $request->validate([
            'name'        => ['required', 'string', 'max:50', Rule::unique('units')->ignore($unit->id)],
            'short_code'  => ['nullable', 'string', 'max:10', Rule::unique('units')->ignore($unit->id)],
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);

        $unit->update($validatedData);
        ActivityLog::create([
            'user_id' => Auth::id(),
            'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' updated supplier: ' . $unit->name,
        ]);
        return redirect()->route('manager.units.index')->with('success', 'Unit updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unit $unit)
    {
        try {
            $unit->delete();
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Unit: ' . $unit->name,
            ]);
            return redirect()->route('admin.units.index')->with('success', 'Unit deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('admin.units.index')->with('error', 'Cannot delete unit because it is currently used by products.');
            }
            throw $e;
        }
    }

      public function destroy2(Unit $unit)
    {
        try {
            $unit->delete();
            ActivityLog::create([
                'user_id' => Auth::id(),
                'action'  => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Unit: ' . $unit->name,
            ]);
            return redirect()->route('manager.units.index')->with('success', 'Unit deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('manager.units.index')->with('error', 'Cannot delete unit because it is currently used by products.');
            }
            throw $e;
        }
    }
}
