<?php
namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf as PDFService;
use App\Models\ActivityLog;
use App\Models\InboundOrderDetail;
use Illuminate\Support\Facades\DB;
use App\Models\OutboundOrderDetail;

class AdminController extends Controller
{
    public function index()
    {
        $produk     = Product::count();
        $TotalStock = Product::sum('stock_quantity');
        $today      = Carbon::today();

        $inboundToday = InboundOrderDetail::whereHas('inboundOrder', function ($query) use ($today) {
            $query->whereDate('received_date', $today)
                ->whereIn('status', ['Pending', 'Completed']);
        })->sum('quantity_received');

        $outboundToday = OutboundOrderDetail::whereHas('outboundOrder', function ($query) use ($today) {
            $query->whereDate('shipping_date', $today)
                ->whereIn('status', ['shipped', 'completed']);
        })
            ->sum('quantity_ordered');

        $months          = [];
        $inboundMonthly  = [];
        $outboundMonthly = [];

        for ($i = 5; $i >= 0; $i--) {
            $month           = Carbon::now()->subMonths($i);
            $months[]        = $month->translatedFormat('M Y');
            $inboundQuantity = InboundOrderDetail::whereHas('inboundOrder', function ($query) use ($month) {
                $query->whereMonth('received_date', $month->month)
                    ->whereYear('received_date', $month->year)
                    ->where('status', 'completed');
            })
                ->sum('quantity_received');
            $inboundMonthly[] = (int) $inboundQuantity;

            $outboundQuantity = OutboundOrderDetail::whereHas('outboundOrder', function ($query) use ($month) {
                $query->whereMonth('shipping_date', $month->month)
                    ->whereYear('shipping_date', $month->year)
                    ->whereIn('status', ['shipped', 'completed']);
            })
                ->sum('quantity_ordered');
            $outboundMonthly[] = (int) $outboundQuantity;
        }

        $stockByCategory = Product::select('categories.category_name as category_name', DB::raw('SUM(products.stock_quantity) as total_stock'))
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->groupBy('categories.category_name')
            ->orderBy('total_stock', 'desc')
            ->get();

        $pieChartLabels = $stockByCategory->pluck('category_name')->toArray();
        $pieChartData   = $stockByCategory->pluck('total_stock')->toArray();
        $pieChartColors = ['#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', '#858796', '#fd7e14', '#6f42c1'];
        $activities     = ActivityLog::with('user')->latest()->paginate(3);
        $criticalStocks = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')->orderBy('stock_quantity')->take(5)->get();
        return view('admin.dashboard', compact('produk', 'activities', 'TotalStock', 'inboundToday', 'outboundToday', 'months', 'inboundMonthly', 'outboundMonthly', 'pieChartLabels', 'pieChartData', 'pieChartColors','criticalStocks'));
    }

    public function generateGeneralReport()
    {
        $allCriticalProducts = Product::whereColumn('stock_quantity', '<=', 'min_stock_level')
                                      ->orderBy('stock_quantity', 'asc')
                                      ->get();
        $allActivities = ActivityLog::with('user')->latest()->take(20)->get();

        $reportTitle = "General Warehouse Report - " . Carbon::now()->format('d M Y');

        $pdf = PDFService::loadView('admin.report.pdf', compact('allCriticalProducts', 'allActivities', 'reportTitle'));

        //return $pdf->download('general_warehouse_report_' . Carbon::now()->format('Ymd_His') . '.pdf');
        // Atau jika ingin menampilkan di browser:
         return $pdf->stream('general_warehouse_report_' . Carbon::now()->format('Ymd_His') . '.pdf');
    }
}
