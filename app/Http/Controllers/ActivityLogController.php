<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::with('user')->orderBy('created_at', 'desc');

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by table
        if ($request->filled('table_name')) {
            $query->where('table_name', $request->table_name);
        }

        // Filter by date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $logs = $query->paginate(20);

        $tables  = ActivityLog::distinct()->pluck('table_name');
        $actions = ['created', 'updated', 'deleted'];

        return view('activity-logs.index', compact('logs', 'tables', 'actions'));
    }

    public function show(ActivityLog $activityLog)
    {
        $activityLog->load('user');
        return view('activity-logs.show', compact('activityLog'));
    }

    // Logs are read-only — no create/edit/update/destroy
    public function create()   { abort(403); }
    public function store()    { abort(403); }
    public function edit()     { abort(403); }
    public function update()   { abort(403); }
    public function destroy()  { abort(403); }
}