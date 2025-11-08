<?php
namespace App\Http\Controllers;

use App\Models\InboundOrder;
use App\Models\OutboundOrder;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $pendingInbound = InboundOrder::where('status', 'Pending')
            ->orWhere('status', 'Scheduled')
            ->count();

        $pendingOutbound = OutboundOrder::where('status', 'Pending')
            ->orWhere('status', 'Processing')
            ->count();

        $today        = Carbon::today();
        $inboundToday = InboundOrder::whereDate('expected_date', $today)
            ->whereIn('status', ['Scheduled', 'Pending', 'Partially Received'])
            ->count();

        $outboundToday = OutboundOrder::whereDate('order_date', $today)
            ->whereIn('status', ['Pending', 'Processing', 'Partially Shipped'])
            ->count();

        $inboundOrderList = InboundOrder::with('supplier')
            ->whereDate('expected_date', $today)
            ->whereIn('status', ['Scheduled', 'Pending', 'Partially Received'])
            ->orderBy('expected_date', 'asc')
            ->get();

        $outboundOrderList = OutboundOrder::with('customer')
            ->whereDate('order_date', $today)
            ->whereIn('status', ['Pending', 'Processing', 'Partially Shipped'])
            ->orderBy('order_date', 'asc')
            ->get();

        return view('staff.home', compact(
            'pendingInbound',
            'pendingOutbound',
            'inboundToday',
            'outboundToday',
            'inboundOrderList',
            'outboundOrderList',
            'today'
        ));
    }

}
