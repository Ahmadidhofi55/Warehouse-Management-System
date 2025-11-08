<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Product;
use App\Models\supplier;
use App\Models\InboundOrder;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\InboundOrderDetail;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class InboundOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.in.index');
    }

    public function index2()
    {
        return view('manager.in.index');
    }

    public function index3(Request $request)
    {
        $query = InboundOrder::with('supplier')->orderBy('expected_date', 'desc');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                  ->orWhereHas('supplier', function ($sq) use ($search) {
                      $sq->where('supplier_name', 'like', '%' . $search . '%');
                  });
            });
        }

        $inboundOrders = $query->paginate(10);

        $statuses = InboundOrder::select('status')->distinct()->pluck('status');

        return view('staff.in.index', compact('inboundOrders', 'statuses'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers   = Supplier::orderBy('supplier_name')->get();
        $products    = Product::orderBy('name')->get();
        $latestOrder = InboundOrder::orderBy('id', 'desc')->first();
        $nextId      = $latestOrder ? $latestOrder->id + 1 : 1;
        $orderNumber = 'INB-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        return view('admin.in.create', compact('suppliers', 'products', 'orderNumber'));
    }

    public function create2()
    {
        $suppliers   = Supplier::orderBy('supplier_name')->get();
        $products    = Product::orderBy('name')->get();
        $latestOrder = InboundOrder::orderBy('id', 'desc')->first();
        $nextId      = $latestOrder ? $latestOrder->id + 1 : 1;
        $orderNumber = 'INB-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        return view('manager.in.create', compact('suppliers', 'products', 'orderNumber'));
    }

   public function Show3($id)
    {
        // PERBAIKAN: Menggunakan relasi 'details' (bukan 'items')
        $inboundOrder = InboundOrder::with(['supplier', 'details.product'])
                                      ->findOrFail($id);

        return view('staff.in.show', compact('inboundOrder'));
    }

    /**
     *  Inbound Order Receive.
     */
  public function inboundOrdersReceive(Request $request, $id)
    {
        $inboundOrder = InboundOrder::with('details.product')->findOrFail($id);

        if ($inboundOrder->status === 'Completed') {
             return redirect()->route('staff.inboundorders.show', $inboundOrder->id)
                         ->with('error', 'This order is already completed.');
        }

        $request->validate([
            'received_quantities.*' => 'nullable|integer|min:0',
        ]);

        $allExpectedReceived = true;

        DB::transaction(function () use ($request, $inboundOrder, &$allExpectedReceived) {

            foreach ($inboundOrder->details as $detailItem) {
                $receivedQuantityInput = (int) $request->input('received_quantities.' . $detailItem->id, 0);

                $remainingToReceive = $detailItem->quantity_expected - $detailItem->quantity_received;
                $actualReceived = min($receivedQuantityInput, $remainingToReceive);

                if ($actualReceived > 0) {
                    $detailItem->quantity_received += $actualReceived;
                    $detailItem->save();

                    // Update stok produk
                    $product = $detailItem->product;
                    if ($product) {
                        $product->stock_quantity = ($product->stock_quantity ?? 0) + $actualReceived;
                        $product->save();
                    }
                }

                if ($detailItem->quantity_received < $detailItem->quantity_expected) {
                    $allExpectedReceived = false;
                }
            }
            if ($allExpectedReceived) {
                $inboundOrder->status = 'Completed';
                $inboundOrder->received_date = Carbon::now();
            } else {
                $totalReceived = $inboundOrder->details->sum('quantity_received');
                if ($totalReceived > 0) {
                    $inboundOrder->status = 'Partially Received';
                } else {
                    $inboundOrder->status = 'Pending';
                }
            }
            $inboundOrder->save();
        });

        return redirect()->route('staff.inboundorders.show', $inboundOrder->id)
                         ->with('success', 'Inbound order ' . $inboundOrder->order_number . ' updated successfully.');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'order_number'              => 'required|string|max:50|unique:inbound_orders,order_number',
            'supplier_id'               => 'required|exists:suppliers,id',
            'expected_date'             => 'required|date',
            'items'                     => 'required|array|min:1',
            'items.*.product_id'        => 'required|exists:products,id',
            'items.*.quantity_expected' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $inboundOrder = InboundOrder::create([
                'order_number'  => $validatedData['order_number'],
                'supplier_id'   => $validatedData['supplier_id'],
                'expected_date' => $validatedData['expected_date'],
                'status'        => 'Pending',
            ]);

            foreach ($validatedData['items'] as $itemData) {
                $inboundOrder->details()->create([
                    'product_id'        => $itemData['product_id'],
                    'quantity_expected' => $itemData['quantity_expected'],
                    'quantity_received' => 0,
                ]);
            }

            DB::commit();
            return redirect()->route('admin.inboundorders.index', $inboundOrder->id)->with('success', 'Inbound order created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create inbound order: ' . $e->getMessage());
        }
    }

    public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'order_number'              => 'required|string|max:50|unique:inbound_orders,order_number',
            'supplier_id'               => 'required|exists:suppliers,id',
            'expected_date'             => 'required|date',
            'items'                     => 'required|array|min:1',
            'items.*.product_id'        => 'required|exists:products,id',
            'items.*.quantity_expected' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $inboundOrder = InboundOrder::create([
                'order_number'  => $validatedData['order_number'],
                'supplier_id'   => $validatedData['supplier_id'],
                'expected_date' => $validatedData['expected_date'],
                'status'        => 'Pending',
            ]);

            foreach ($validatedData['items'] as $itemData) {
                $inboundOrder->details()->create([
                    'product_id'        => $itemData['product_id'],
                    'quantity_expected' => $itemData['quantity_expected'],
                    'quantity_received' => 0,
                ]);
            }

            DB::commit();
            return redirect()->route('manager.manager.inboundorders.index')->with('success', 'Inbound order created successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create inbound order: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $inboundOrder = InboundOrder::find($id);
        if (! $inboundOrder) {
            abort(404, 'Inbound Order not found!');
        }

        $inboundOrder->load(['supplier', 'details.product']);
        return view('admin.in.show', compact('inboundOrder'));
    }

    public function show2($id)
    {
        $inboundOrder = InboundOrder::find($id);
        if (! $inboundOrder) {
            abort(404, 'Inbound Order not found!');
        }

        $inboundOrder->load(['supplier', 'details.product']);
        return view('manager.in.show', compact('inboundOrder'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(InboundOrder $inboundOrder)
    {
        $suppliers = supplier::orderBy('supplier_name')->get();
        $products  = Product::orderBy('name')->get();
        $inboundOrder->load('details');
        return view('admin.in.edit', compact('inboundOrder', 'suppliers', 'products'));
        // return redirect()->route('admin.inbound_orders.show', $inboundOrder->id)->with('info', 'Editing is not implemented in this demo.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $inboundOrder  = InboundOrder::findOrFail($id);
        $validatedData = $request->validate([
            'items'                     => 'required|array',
            'items.*.detail_id'         => 'required|exists:inbound_order_details,id',
            'items.*.quantity_received' => 'required|integer|min:0',
        ]);

        if ($inboundOrder->status === 'Completed') {
            return redirect()->route('admin.inbound-orders.show', $inboundOrder->id)->with('error', 'This order is already completed and cannot be modified.');
        }

        DB::beginTransaction();
        try {
            $allReceived = true;
            foreach ($validatedData['items'] as $itemData) {
                $detail = InboundOrderDetail::find($itemData['detail_id']);
                if ($detail && $detail->inbound_order_id == $inboundOrder->id) {
                    $stockDifference = $itemData['quantity_received'] - $detail->quantity_received;

                    $detail->quantity_received = $itemData['quantity_received'];
                    $detail->save();
                    $product = Product::find($detail->product_id);
                    if ($product) {
                        $product->stock_quantity += $stockDifference;
                        $product->last_stock_update = now();
                        $product->save();
                    }

                    if ($detail->quantity_received < $detail->quantity_expected) {
                        $allReceived = false;
                    }
                }
            }

            $inboundOrder->status        = $allReceived ? 'Completed' : 'Receiving';
            $inboundOrder->received_date = now();
            $inboundOrder->save();

            DB::commit();
            return redirect()->route('admin.inboundorders.index', $inboundOrder->id)->with('success', 'Inbound order quantities received and stock updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to receive inbound order: ' . $e->getMessage());
        }
    }

    public function update2(Request $request, $id)
    {
        $inboundOrder  = InboundOrder::findOrFail($id);
        $validatedData = $request->validate([
            'items'                     => 'required|array',
            'items.*.detail_id'         => 'required|exists:inbound_order_details,id',
            'items.*.quantity_received' => 'required|integer|min:0',
        ]);

        if ($inboundOrder->status === 'Completed') {
            return redirect()->route('manager.manager.inboundorders.show', $inboundOrder->id)->with('error', 'This order is already completed and cannot be modified.');
        }

        DB::beginTransaction();
        try {
            $allReceived = true;
            foreach ($validatedData['items'] as $itemData) {
                $detail = InboundOrderDetail::find($itemData['detail_id']);
                if ($detail && $detail->inbound_order_id == $inboundOrder->id) {
                    $stockDifference = $itemData['quantity_received'] - $detail->quantity_received;

                    $detail->quantity_received = $itemData['quantity_received'];
                    $detail->save();
                    $product = Product::find($detail->product_id);
                    if ($product) {
                        $product->stock_quantity += $stockDifference;
                        $product->last_stock_update = now();
                        $product->save();
                    }

                    if ($detail->quantity_received < $detail->quantity_expected) {
                        $allReceived = false;
                    }
                }
            }

            $inboundOrder->status        = $allReceived ? 'Completed' : 'Receiving';
            $inboundOrder->received_date = now();
            $inboundOrder->save();

            DB::commit();
            return redirect()->route('manager.manager.inboundorders.index', $inboundOrder->id)->with('success', 'Inbound order quantities received and stock updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to receive inbound order: ' . $e->getMessage());
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(InboundOrder $inboundOrder)
    {
        try {
            $inboundOrder->delete();
            return redirect()->route('admin.inboundorders.index')->with('success', 'Inbound order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.inboundorders.index')->with('error', 'Failed to delete inbound order: ' . $e->getMessage());
        }
    }

    public function destroy2(InboundOrder $inboundOrder)
    {
        try {
            $inboundOrder->delete();
            return redirect()->route('admin.inboundorders.index')->with('success', 'Inbound order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.inboundorders.index')->with('error', 'Failed to delete inbound order: ' . $e->getMessage());
        }
    }

    /**
     * Server-side DataTables.
     */
    public function data()
    {
        $inboundOrders = InboundOrder::with(['supplier'])
            ->select('inbound_orders.*');

        return DataTables::of($inboundOrders)
            ->addIndexColumn()
            ->addColumn('supplier_name', function ($inboundOrder) {
                return $inboundOrder->supplier->supplier_name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($inboundOrder) {
                $badgeClass = 'secondary';
                switch ($inboundOrder->status) {
                    case 'Pending':$badgeClass   = 'info';break;
                    case 'Receiving':$badgeClass = 'warning';break;
                    case 'Completed':$badgeClass = 'success';break;
                }
                return '<span class="badge badge-' . $badgeClass . '">' . ucfirst($inboundOrder->status) . '</span>';
            })
            ->editColumn('expected_date', function ($inboundOrder) {
                return $inboundOrder->expected_date->format('d M Y');
            })
            ->editColumn('received_date', function ($inboundOrder) {
                return $inboundOrder->received_date ? $inboundOrder->received_date->format('d M Y') : 'N/A';
            })
            ->addColumn('action', function ($inboundOrder) {
                $viewUrl   = route('admin.inboundorders.show', $inboundOrder->id);
                $printUrl  = route('admin.inbound-orders.print_pdf', $inboundOrder->id);
                $deleteUrl = route('admin.inboundorders.destroy', $inboundOrder->id);

                $buttons = '';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-info btn-sm mr-1" title="View Details / Receive"><i class="fas fa-eye"></i></a>';
                $buttons .= '<a href="' . $printUrl . '" class="btn btn-secondary btn-sm mr-1" target="_blank" title="Print PDF"><i class="fas fa-print"></i></a>';
                $buttons .= '
                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                data-toggle="modal" data-target="#deleteInboundOrderModal"
                                data-id="' . $inboundOrder->id . '"
                                data-order_number="' . $inboundOrder->order_number . '"
                                title="Delete Order">
                            <i class="fas fa-trash"></i>
                        </button>';
                return $buttons;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function data2()
    {
        $inboundOrders = InboundOrder::with(['supplier'])
            ->select('inbound_orders.*');

        return DataTables::of($inboundOrders)
            ->addIndexColumn()
            ->addColumn('supplier_name', function ($inboundOrder) {
                return $inboundOrder->supplier->supplier_name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($inboundOrder) {
                $badgeClass = 'secondary';
                switch ($inboundOrder->status) {
                    case 'Pending':$badgeClass   = 'info';break;
                    case 'Receiving':$badgeClass = 'warning';break;
                    case 'Completed':$badgeClass = 'success';break;
                }
                return '<span class="badge badge-' . $badgeClass . '">' . ucfirst($inboundOrder->status) . '</span>';
            })
            ->editColumn('expected_date', function ($inboundOrder) {
                return $inboundOrder->expected_date->format('d M Y');
            })
            ->editColumn('received_date', function ($inboundOrder) {
                return $inboundOrder->received_date ? $inboundOrder->received_date->format('d M Y') : 'N/A';
            })
            ->addColumn('action', function ($inboundOrder) {
                $viewUrl   = route('manager.manager.inboundorders.show', $inboundOrder->id);
                $printUrl  = route('manager.manager.inboundorders.print_pdf', $inboundOrder->id);
                $deleteUrl = route('manager.manager.inboundorders.destroy', $inboundOrder->id);

                $buttons = '';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-info btn-sm mr-1" title="View Details / Receive"><i class="fas fa-eye"></i></a>';
                $buttons .= '<a href="' . $printUrl . '" class="btn btn-secondary btn-sm mr-1" target="_blank" title="Print PDF"><i class="fas fa-print"></i></a>';

                if ($inboundOrder->status === 'Pending') {
                    $buttons .= '
                        <button type="button" class="btn btn-danger btn-sm delete-btn"
                                data-toggle="modal" data-target="#deleteInboundOrderModal"
                                data-id="' . $inboundOrder->id . '"
                                data-order_number="' . $inboundOrder->order_number . '"
                                title="Delete Order">
                            <i class="fas fa-trash"></i>
                        </button>';
                }

                return $buttons;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }
    /**
     * Generate PDF for a specific Inbound Order.
     */
    public function printPdf(InboundOrder $inboundOrder)
    {
        $inboundOrder->load(['supplier', 'details.product']);

        $pdf = Pdf::loadView('admin.in.pdf', compact('inboundOrder'));

        //return $pdf->download('inbound-order-' . $inboundOrder->order_number . '.pdf');
        return $pdf->stream('inbound-order-' . $inboundOrder->order_number . '.pdf');
    }

    public function printPdf2(InboundOrder $inboundOrder)
    {
        $inboundOrder->load(['supplier', 'details.product']);

        $pdf = Pdf::loadView('manager.in.pdf', compact('inboundOrder'));

        //return $pdf->download('inbound-order-' . $inboundOrder->order_number . '.pdf');
        return $pdf->stream('inbound-order-' . $inboundOrder->order_number . '.pdf');
    }

}
