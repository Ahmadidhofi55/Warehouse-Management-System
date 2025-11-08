<?php
namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Yajra\DataTables\Facades\DataTables;

class activitylogController extends Controller
{
    /**
     * Display a listing of the activity logs.
     * Shows the main table view.
     */
    public function index()
    {
        return view('admin.activity_log.index');
    }

    /**
     * Display the specified activity log entry.
     * Shows the detailed view for a single log entry.
     */
    public function show(string $id)
    {
        $activityLog = ActivityLog::findOrFail($id);
        return view('admin.activity_log.show', compact('activityLog'));
    }

    public function destroy(string $id)
    {
        $activityLog = ActivityLog::findOrFail($id);
        $activityLog->delete();

        return redirect()->route('admin.activitylog.index')->with('success', 'Activity log entry deleted successfully.');
    }
    /**
     * Process datatables ajax request.
     * Returns data in JSON format for the DataTables in the index view.
     */
    public function data()
    {
        $query = ActivityLog::with('user');

        return DataTables::of($query)
            ->addColumn('user_name', function (ActivityLog $activityLog) {
                return $activityLog->user->name ?? 'System';
            })
            ->addColumn('detail', function (ActivityLog $activityLog) {
                return '';
            })
            ->rawColumns(['detail'])
            ->make(true);
    }
}
