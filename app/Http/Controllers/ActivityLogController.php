<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index()
    {
        $logs = \App\Models\ActivityLog::latest()->paginate(20);
        return view('activity_logs.index', compact('logs'));
    }
}

