<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.customer.index');
    }

     public function index2()
    {
        return view('manager.customer.index');
    }

    /**
     * Show the form for creating a new resource.

     */
    public function create()
    {
        return view('admin.customer.create');
    }

     public function create2()
    {
        return view('manager.customer.create');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255|unique:customers,customer_name',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $cutomer =Customer::create($request->all());
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Created Customer: ' . $cutomer->customer_name,
        ]);
            return redirect()->route('admin.customers.index')->with('success', 'Customer created successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating customer: ' . $e->getMessage(), ['request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to create customer: ' . $e->getMessage());
        }
    }

     public function store2(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255|unique:customers,customer_name',
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $cutomer =Customer::create($request->all());
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Created Customer: ' . $cutomer->customer_name,
        ]);
            return redirect()->route('manager.customers.index')->with('success', 'Customer created successfully!');
        } catch (\Exception $e) {
            Log::error('Error creating customer: ' . $e->getMessage(), ['request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to create customer: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Customer $customer)
    {
        return view('admin.customer.show', compact('customer'));
    }

     public function show2(Customer $customer)
    {
        return view('manager.customer.show', compact('customer'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customer.edit', compact('customer'));
    }

     public function edit2(Customer $customer)
    {
        return view('manager.customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255|unique:customers,customer_name,' . $customer->id,
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $customer->update($request->all());
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . 'Updated Customer: ' . $customer->customer_name,
        ]);
            return redirect()->route('admin.customers.index')->with('success', 'Customer updated successfully!');
        } catch (\Exception $e) {
            Log::error('Error updating customer: ' . $e->getMessage(), ['customer_id' => $customer->id, 'request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to update customer: ' . $e->getMessage());
        }
    }

     public function update2(Request $request, Customer $customer)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255|unique:customers,customer_name,' . $customer->id,
            'contact_person' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        try {
            $customer->update($request->all());
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . 'Updated Customer: ' . $customer->customer_name,
        ]);
            return redirect()->route('manager.customers.index')->with('success', 'Customer updated successfully!');
        } catch (\Exception $e) {
            Log::error('Error updating customer: ' . $e->getMessage(), ['customer_id' => $customer->id, 'request' => $request->all(), 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->back()->withInput()->with('error', 'Failed to update customer: ' . $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Customer $customer)
    {
        try {
            $customerName = $customer->customer_name;
            $customer->delete();
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Customer: ' . $customer->customer_name,
        ]);
            return redirect()->route('admin.customers.index')->with('success', 'Customer "' . $customerName . '" deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Error deleting customer: ' . $e->getMessage(), ['customer_id' => $customer->id, 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->route('admin.customers.index')->with('error', 'Failed to delete customer: ' . $e->getMessage());
        }
    }

     public function destroy2(Customer $customer)
    {
        try {
            $customerName = $customer->customer_name;
            $customer->delete();
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Customer: ' . $customer->customer_name,
        ]);
            return redirect()->route('manager.customers.index')->with('success', 'Customer "' . $customerName . '" deleted successfully!');
        } catch (\Exception $e) {
            Log::error('Error deleting customer: ' . $e->getMessage(), ['customer_id' => $customer->id, 'file' => $e->getFile(), 'line' => $e->getLine()]);
            return redirect()->route('manager.customers.index')->with('error', 'Failed to delete customer: ' . $e->getMessage());
        }
    }

    /**
     * Mengembalikan data customer untuk DataTables.
     */
    public function data()
    {
        try {
            $customers = Customer::select([
                'id',
                'customer_name',
                'contact_person',
                'phone',
                'address',
                'created_at',
            ]);

            return DataTables::of($customers)
                ->addIndexColumn()
                ->editColumn('address', function($customer) {
                    $addressText = $customer->address ?? '';
                    $words = explode(' ', $addressText);
                    $limitedWords = array_slice($words, 0, 3);
                    $shortAddress = implode(' ', $limitedWords);

                    if (count($words) > 4) {
                        $shortAddress .= '...';
                    }
                    return $shortAddress;
                })
                ->addColumn('action', function($customer){
                    $showUrl = route('admin.customers.show', $customer->id);
                    $editUrl = route('admin.customers.edit', $customer->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="'.$customer->id.'" title="Delete Customer">
                            <i class="fas fa-trash"></i>
                        </button>';
                    return '
                        <a href="'.$showUrl.'" class="btn btn-info btn-sm" title="View Customer">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="'.$editUrl.'" class="btn btn-warning btn-sm" title="Edit Customer">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Customer Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw' => request()->input('draw', 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'An internal server error occurred while fetching customer data. Check server logs for details.',
                'debug_message' => $e->getMessage(),
                'debug_file' => $e->getFile(),
                'debug_line' => $e->getLine(),
            ], 500);
        }
    }

     public function data2()
    {
        try {
            $customers = Customer::select([
                'id',
                'customer_name',
                'contact_person',
                'phone',
                'address',
                'created_at',
            ]);

            return DataTables::of($customers)
                ->addIndexColumn()
                ->editColumn('address', function($customer) {
                    $addressText = $customer->address ?? '';
                    $words = explode(' ', $addressText);
                    $limitedWords = array_slice($words, 0, 3);
                    $shortAddress = implode(' ', $limitedWords);

                    if (count($words) > 4) {
                        $shortAddress .= '...';
                    }
                    return $shortAddress;
                })
                ->addColumn('action', function($customer){
                    $showUrl = route('manager.customers.show', $customer->id);
                    $editUrl = route('manager.customers.edit', $customer->id);

                    $deleteButton = '
                        <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="'.$customer->id.'" title="Delete Customer">
                            <i class="fas fa-trash"></i>
                        </button>';
                    return '
                        <a href="'.$showUrl.'" class="btn btn-info btn-sm" title="View Customer">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="'.$editUrl.'" class="btn btn-warning btn-sm" title="Edit Customer">
                            <i class="fas fa-edit"></i>
                        </a>
                        ' . $deleteButton;
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            Log::error('DataTables Customer Error: ' . $e->getMessage(), [
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'draw' => request()->input('draw', 1),
                'recordsTotal' => 0,
                'recordsFiltered' => 0,
                'data' => [],
                'error' => 'An internal server error occurred while fetching customer data. Check server logs for details.',
                'debug_message' => $e->getMessage(),
                'debug_file' => $e->getFile(),
                'debug_line' => $e->getLine(),
            ], 500);
        }
    }
}
