<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\OutboundOrder;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\Facades\DataTables;

class OutboundOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.out.index');
    }

    public function index2()
    {
        return view('manager.out.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customers = Customer::orderBy('customer_name')->get();
        $products  = Product::where('stock_quantity', '>', 0)->orderBy('name')->get();

        $latestOrder = OutboundOrder::orderBy('id', 'desc')->first();
        $nextId      = $latestOrder ? $latestOrder->id + 1 : 1;
        $orderNumber = 'OUT-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        return view('admin.out.create', compact('customers', 'products', 'orderNumber'));
    }

    public function create2()
    {
        $customers = Customer::orderBy('customer_name')->get();
        $products  = Product::where('stock_quantity', '>', 0)->orderBy('name')->get();

        $latestOrder = OutboundOrder::orderBy('id', 'desc')->first();
        $nextId      = $latestOrder ? $latestOrder->id + 1 : 1;
        $orderNumber = 'OUT-' . str_pad($nextId, 6, '0', STR_PAD_LEFT);

        return view('manager.out.create', compact('customers', 'products', 'orderNumber'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'order_number'             => 'required|string|max:50|unique:outbound_orders,order_number',
            'customer_id'              => 'required|exists:customers,id',
            'order_date'               => 'required|date',
            'items'                    => 'required|array|min:1',
            'items.*.product_id'       => 'required|exists:products,id',
            'items.*.quantity_ordered' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            foreach ($validatedData['items'] as $itemData) {
                $product = Product::find($itemData['product_id']);
                if ($product->stock_quantity < $itemData['quantity_ordered']) {
                    throw new \Exception('Not enough stock for product: ' . $product->name . '. Available: ' . $product->stock_quantity);
                }
            }

            $outboundOrder = OutboundOrder::create([
                'order_number' => $validatedData['order_number'],
                'customer_id'  => $validatedData['customer_id'],
                'order_date'   => $validatedData['order_date'],
                'status'       => 'Pending',
            ]);

            foreach ($validatedData['items'] as $itemData) {
                $outboundOrder->details()->create([
                    'product_id'       => $itemData['product_id'],
                    'quantity_ordered' => $itemData['quantity_ordered'],
                ]);
            }

            DB::commit();
            return redirect()->route('admin.outboundorders.index', $outboundOrder->id)->with('success', 'Outbound order created successfully. Ready for processing.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create outbound order: ' . $e->getMessage());
        }
    }

    public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'order_number'             => 'required|string|max:50|unique:outbound_orders,order_number',
            'customer_id'              => 'required|exists:customers,id',
            'order_date'               => 'required|date',
            'items'                    => 'required|array|min:1',
            'items.*.product_id'       => 'required|exists:products,id',
            'items.*.quantity_ordered' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            foreach ($validatedData['items'] as $itemData) {
                $product = Product::find($itemData['product_id']);
                if ($product->stock_quantity < $itemData['quantity_ordered']) {
                    throw new \Exception('Not enough stock for product: ' . $product->name . '. Available: ' . $product->stock_quantity);
                }
            }

            $outboundOrder = OutboundOrder::create([
                'order_number' => $validatedData['order_number'],
                'customer_id'  => $validatedData['customer_id'],
                'order_date'   => $validatedData['order_date'],
                'status'       => 'Pending',
            ]);

            foreach ($validatedData['items'] as $itemData) {
                $outboundOrder->details()->create([
                    'product_id'       => $itemData['product_id'],
                    'quantity_ordered' => $itemData['quantity_ordered'],
                ]);
            }

            DB::commit();
            return redirect()->route('manager.manager.outboundorders.index', $outboundOrder->id)->with('success', 'Outbound order created successfully. Ready for processing.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', 'Failed to create outbound order: ' . $e->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $outboundOrder = OutboundOrder::findOrFail($id);
        $outboundOrder->load(['customer', 'details.product']);
        return view('admin.out.show', compact('outboundOrder'));
    }

    public function show2($id)
    {
        $outboundOrder = OutboundOrder::findOrFail($id);
        $outboundOrder->load(['customer', 'details.product']);
        return view('manager.out.show', compact('outboundOrder'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(OutboundOrder $outboundOrder)
    {
        return redirect()->route('admin.outboundorders.show', $outboundOrder->id)->with('info', 'Editing is not allowed. Process the shipment or cancel the order.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $outboundOrder = outboundOrder::findOrFail($id);

        if ($outboundOrder->status !== 'Pending' && $outboundOrder->status !== 'Picking' && $outboundOrder->status !== 'Packed') {
            return redirect()->route('admin.outboundorders.index', $outboundOrder->id)->with('error', 'This order is already shipped or cancelled.');
        }

        DB::beginTransaction();
        try {
            foreach ($outboundOrder->details as $detail) {
                $product = Product::find($detail->product_id);
                if (! $product) {
                    throw new \Exception('Product not found for item: ' . ($detail->product->name ?? 'ID ' . $detail->product_id));
                }

                if ($product->stock_quantity < $detail->quantity_ordered) {
                    throw new \Exception('Stock level changed. Not enough stock for product: ' . $product->name . '. Available: ' . $product->stock_quantity);
                }

                $product->stock_quantity -= $detail->quantity_ordered;
                $product->last_stock_update = now();
                $product->save();
            }

            $outboundOrder->status        = 'Shipped';
            $outboundOrder->shipping_date = now();
            $outboundOrder->save();

            DB::commit();
            return redirect()->route('admin.outboundorders.index', $outboundOrder->id)->with('success', 'Order has been marked as SHIPPED and stock has been deducted.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to ship order: ' . $e->getMessage());
        }
    }

    public function update2(Request $request, $id)
    {
        $outboundOrder = outboundOrder::findOrFail($id);

        if ($outboundOrder->status !== 'Pending' && $outboundOrder->status !== 'Picking' && $outboundOrder->status !== 'Packed') {
            return redirect()->route('manager.manager.outboundorders.index', $outboundOrder->id)->with('error', 'This order is already shipped or cancelled.');
        }

        DB::beginTransaction();
        try {
            foreach ($outboundOrder->details as $detail) {
                $product = Product::find($detail->product_id);
                if (! $product) {
                    throw new \Exception('Product not found for item: ' . ($detail->product->name ?? 'ID ' . $detail->product_id));
                }

                if ($product->stock_quantity < $detail->quantity_ordered) {
                    throw new \Exception('Stock level changed. Not enough stock for product: ' . $product->name . '. Available: ' . $product->stock_quantity);
                }

                $product->stock_quantity -= $detail->quantity_ordered;
                $product->last_stock_update = now();
                $product->save();
            }

            $outboundOrder->status        = 'Shipped';
            $outboundOrder->shipping_date = now();
            $outboundOrder->save();

            DB::commit();
            return redirect()->route('manager.manager.outboundorders.index')->with('success', 'Order has been marked as SHIPPED and stock has been deducted.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to ship order: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(OutboundOrder $outboundOrder)
    {
        if ($outboundOrder->status !== 'Pending') {
            return redirect()->route('admin.outboundorders.index')->with('error', 'Cannot delete an order that is already being processed.');
        }

        try {
            $outboundOrder->delete();
            return redirect()->route('admin.outboundorders.index')->with('success', 'Outbound order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.outboundorders.index')->with('error', 'Failed to delete outbound order: ' . $e->getMessage());
        }
    }

    public function destroy2(OutboundOrder $outboundOrder)
    {
        if ($outboundOrder->status !== 'Pending') {
            return redirect()->route('manager.manager.outboundorders.index')->with('error', 'Cannot delete an order that is already being processed.');
        }

        try {
            $outboundOrder->delete();
            return redirect()->route('manager.manager.outboundorders.index')->with('success', 'Outbound order deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('manager.manager.outboundorders.index')->with('error', 'Failed to delete outbound order: ' . $e->getMessage());
        }
    }

    /**
     * Server-side DataTables.
     */
    public function data()
    {
        $outboundOrders = OutboundOrder::with(['customer'])
            ->select('outbound_orders.*');

        return DataTables::of($outboundOrders)
            ->addIndexColumn()
            ->addColumn('customer_name', function ($outboundOrder) {
                return $outboundOrder->customer->customer_name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($outboundOrder) {
                $badgeClass = 'secondary';
                switch ($outboundOrder->status) {
                    case 'Pending':$badgeClass = 'info';break;
                    case 'Picking':$badgeClass = 'warning';break;
                    case 'Packed':$badgeClass  = 'primary';break;
                    case 'Shipped':$badgeClass = 'success';break;
                }
                return '<span class="badge badge-' . $badgeClass . '">' . ucfirst($outboundOrder->status) . '</span>';
            })
            ->editColumn('order_date', function ($outboundOrder) {
                return $outboundOrder->order_date->format('d M Y');
            })
            ->editColumn('shipping_date', function ($outboundOrder) {
                return $outboundOrder->shipping_date ? $outboundOrder->shipping_date->format('d M Y') : 'N/A';
            })
            ->addColumn('action', function ($outboundOrder) {
                $viewUrl      = route('admin.outboundorders.show', $outboundOrder->id);
                $printUrl     = route('admin.outbound-orders.print_pdf', $outboundOrder->id);
                $deleteButton = '
                    <button type="button" class="btn btn-danger btn-sm delete-btn"
                            data-toggle="modal" data-target="#deleteConfirmationModal"
                            data-id="' . $outboundOrder->id . '"
                            data-order_number="' . $outboundOrder->order_number . '"
                            title="Delete Order">
                        <i class="fas fa-trash"></i>
                    </button>';

                $buttons = '';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-info btn-sm mr-1" title="View/Process"><i class="fas fa-eye"></i></a>';
                $buttons .= '<a href="' . $printUrl . '" class="btn btn-secondary btn-sm mr-1" target="_blank" title="Print PDF"><i class="fas fa-print"></i></a>';

                if ($outboundOrder->status === 'Pending') {
                    $buttons .= $deleteButton;
                }

                return $buttons;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    public function data2()
    {
        $outboundOrders = OutboundOrder::with(['customer'])
            ->select('outbound_orders.*');

        return DataTables::of($outboundOrders)
            ->addIndexColumn()
            ->addColumn('customer_name', function ($outboundOrder) {
                return $outboundOrder->customer->customer_name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($outboundOrder) {
                $badgeClass = 'secondary';
                switch ($outboundOrder->status) {
                    case 'Pending':$badgeClass = 'info';break;
                    case 'Picking':$badgeClass = 'warning';break;
                    case 'Packed':$badgeClass  = 'primary';break;
                    case 'Shipped':$badgeClass = 'success';break;
                }
                return '<span class="badge badge-' . $badgeClass . '">' . ucfirst($outboundOrder->status) . '</span>';
            })
            ->editColumn('order_date', function ($outboundOrder) {
                return $outboundOrder->order_date->format('d M Y');
            })
            ->editColumn('shipping_date', function ($outboundOrder) {
                return $outboundOrder->shipping_date ? $outboundOrder->shipping_date->format('d M Y') : 'N/A';
            })
            ->addColumn('action', function ($outboundOrder) {
                $viewUrl      = route('manager.manager.outboundorders.show', $outboundOrder->id);
                $printUrl     = route('manager.manager.outboundorders.print_pdf', $outboundOrder->id);
                $deleteButton = '
                    <button type="button" class="btn btn-danger btn-sm delete-btn"
                            data-toggle="modal" data-target="#deleteConfirmationModal"
                            data-id="' . $outboundOrder->id . '"
                            data-order_number="' . $outboundOrder->order_number . '"
                            title="Delete Order">
                        <i class="fas fa-trash"></i>
                    </button>';

                $buttons = '';
                $buttons .= '<a href="' . $viewUrl . '" class="btn btn-info btn-sm mr-1" title="View/Process"><i class="fas fa-eye"></i></a>';
                $buttons .= '<a href="' . $printUrl . '" class="btn btn-secondary btn-sm mr-1" target="_blank" title="Print PDF"><i class="fas fa-print"></i></a>';

                if ($outboundOrder->status === 'Pending') {
                    $buttons .= $deleteButton;
                }

                return $buttons;
            })
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }

    /**
     * Generate PDF for a specific Outbound Order.
     */
    public function printPdf(OutboundOrder $outboundOrder)
    {
        $outboundOrder->load(['customer', 'details.product']);
        $pdf = Pdf::loadView('admin.out.pdf', compact('outboundOrder'));
        //return $pdf->download('outbound-order-' . $outboundOrder->order_number . '.pdf');
        return $pdf->stream('outbound-order-' . $outboundOrder->order_number . '.pdf');
    }

    public function printPdf2(OutboundOrder $outboundOrder)
    {
        $outboundOrder->load(['customer', 'details.product']);
        $pdf = Pdf::loadView('manager.out.pdf', compact('outboundOrder'));
        //return $pdf->download('outbound-order-' . $outboundOrder->order_number . '.pdf');
        return $pdf->stream('outbound-order-' . $outboundOrder->order_number . '.pdf');
    }

    public function outboundOrdersIndex(Request $request)
    {
        $query = OutboundOrder::with('customer')->orderBy('order_date', 'desc');

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $outboundOrders = $query->paginate(10);
        $statuses       = OutboundOrder::select('status')->distinct()->pluck('status');

        return view('staff.out.index', compact('outboundOrders', 'statuses'));
    }

    public function outboundOrdersShow($id)
    {
        $outboundOrder = OutboundOrder::with(['customer', 'details.product'])
            ->findOrFail($id);

        return view('staff.out.show', compact('outboundOrder'));
    }

    public function outboundOrdersProcess(Request $request, $id)
    {
        $request->validate([
            'new_status' => 'required|string|in:Picking,Packed,Shipped',
        ]);

        $order     = OutboundOrder::with('details.product')->findOrFail($id);
        $newStatus = $request->new_status;

        if ($order->status == 'Shipped') {
            return redirect()->back()->with('error', 'Order is already shipped and cannot be changed.');
        }
        if ($order->status == 'Pending' && $newStatus == 'Packed') {
            return redirect()->back()->with('error', 'Cannot mark as Packed directly from Pending. Start Picking first.');
        }
        if ($order->status == 'Pending' && $newStatus == 'Shipped') {
            return redirect()->back()->with('error', 'Cannot mark as Shipped directly from Pending. Start Picking first.');
        }
        if ($order->status == 'Picking' && $newStatus == 'Shipped') {
            return redirect()->back()->with('error', 'Cannot mark as Shipped directly from Picking. Mark as Packed first.');
        }

        if ($order->status == 'Packed' && $newStatus == 'Picking') {
            return redirect()->back()->with('error', 'Order is already packed.');
        }
        if ($order->status == 'Picking' && $newStatus == 'Pending') {
            return redirect()->back()->with('error', 'Order is already being picked.');
        }

        try {
            DB::transaction(function () use ($order, $newStatus) {
                if ($newStatus == 'Packed' && $order->status != 'Packed') {
                    foreach ($order->details as $detail) {
                        $product = $detail->product;
                        if (! $product) {
                            throw ValidationException::withMessages(['process' => 'Product not found for item ' . $detail->id]);
                        }

                        if ($product->stock_quantity < $detail->quantity_ordered) {
                            throw ValidationException::withMessages([
                                'process' => 'Not enough stock for product: ' . $product->name .
                                '. Required: ' . $detail->quantity_ordered .
                                ', Available: ' . $product->stock_quantity,
                            ]);
                        }

                        $product->stock_quantity -= $detail->quantity_ordered;
                        $product->save();
                    }
                }

                if ($newStatus == 'Shipped' && $order->status != 'Shipped') {
                    foreach ($order->details as $detail) {
                        $product = $detail->product;
                        if (! $product) {
                            throw ValidationException::withMessages(['process' => 'Product not found for item ' . $detail->id]);
                        }
                        if ($product->stock_quantity < $detail->quantity_ordered) {
                            throw ValidationException::withMessages([
                                'process' => 'Not enough stock for product: ' . $product->name .
                                '. Required: ' . $detail->quantity_ordered .
                                ', Available: ' . $product->stock_quantity,
                            ]);
                        }
                        $product->stock_quantity -= $detail->quantity_ordered;
                        $product->save();
                    }
                }

                $order->status = $newStatus;

                if ($newStatus == 'Shipped') {
                    $order->shipping_date = Carbon::now();
                }

                $order->save();
            });

        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'An error occurred: ' . $e->getMessage());
        }

        return redirect()->route('staff.outboundorders.show', $order->id)
            ->with('success', 'Order status updated to ' . $newStatus . '.');
    }
}
