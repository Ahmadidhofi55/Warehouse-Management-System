<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Barryvdh\DomPDF\Facade\Pdf as PDFService;
use App\Models\InboundOrderDetail;
use App\Models\OutboundOrderDetail;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ManagerController extends Controller
{
    public function index()
    {
        $produk     = Product::count();
        $TotalStock = Product::sum('stock_quantity');

        $today = Carbon::today()->toDateString();

        $inboundToday = InboundOrderDetail::whereHas('inboundOrder', function ($query) use ($today) {
            $query->whereDate('received_date', $today)
                ->whereIn('status', ['Receiving', 'Completed']);
        })->sum('quantity_received');

        $outboundToday = OutboundOrderDetail::whereHas('outboundOrder', function ($query) use ($today) {
            $query->whereDate('shipping_date', $today)
                ->whereIn('status', ['Shipped', 'Completed']);
        })->sum('quantity_ordered');

        $months          = [];
        $inboundMonthly  = [];
        $outboundMonthly = [];

        for ($i = 12; $i >= 0; $i--) {
            $month    = Carbon::now()->subMonths($i);
            $months[] = $month->format('M Y');

            $inboundMonthly[] = InboundOrderDetail::whereHas('inboundOrder', function ($query) use ($month) {
                $query->whereMonth('received_date', $month->month)
                    ->whereYear('received_date', $month->year)
                    ->whereIn('status', ['Receiving', 'Completed']);
            })->sum('quantity_received');

            $outboundMonthly[] = OutboundOrderDetail::whereHas('outboundOrder', function ($query) use ($month) {
                $query->whereMonth('shipping_date', $month->month)
                    ->whereYear('shipping_date', $month->year)
                    ->whereIn('status', ['Shipped', 'Completed']);
            })->sum('quantity_ordered');
        }

        $stockByCategory = Product::join('categories', 'products.category_id', '=', 'categories.id')
            ->select('categories.category_name', DB::raw('SUM(products.stock_quantity) as total_stock'))
            ->groupBy('categories.category_name')
            ->pluck('total_stock', 'category_name');

        $pieChartLabels = $stockByCategory->keys()->toArray();
        $pieChartData   = $stockByCategory->values()->toArray();
        $pieChartColors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#5a5c69'];
        $pieChartColors = array_slice($pieChartColors, 0, count($pieChartLabels));
        $activities     = ActivityLog::with('user')
            ->latest()
            ->take(5)
            ->get();
        $criticalStocks = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')
            ->where('min_stock_level', '>', 0)
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();

        return view('manager.dashboard', compact(
            'produk',
            'TotalStock',
            'inboundToday',
            'outboundToday',
            'months',
            'inboundMonthly',
            'outboundMonthly',
            'pieChartLabels',
            'pieChartData',
            'pieChartColors',
            'activities',
            'criticalStocks'
        ));
    }

    public function generateGeneralReport()
    {
        $allCriticalProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')
                                      ->orderBy('stock_quantity', 'asc')
                                      ->get();
        $allActivities = ActivityLog::with('user')->latest()->take(20)->get();

        $reportTitle = "General Warehouse Report - " . Carbon::now()->format('d M Y');

        $pdf = PDFService::loadView('manager.report.pdf', compact('allCriticalProducts', 'allActivities', 'reportTitle'));

        //return $pdf->download('general_warehouse_report_' . Carbon::now()->format('Ymd_His') . '.pdf');
        // Atau jika ingin menampilkan di browser:
         return $pdf->stream('general_warehouse_report_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }
}
