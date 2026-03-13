<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RowController extends Controller
{
    // 1. Show the ROW Dashboard
    public function index()
    {
        $resolutions = \App\Models\Resolution::where('workflow_status', 'pending_row')->orderBy('updated_at', 'desc')->get();
        return view('row.index', compact('resolutions'));
    }

    // 2. Clear Right of Way and send to the next team (e.g., Programming/Contracts)
    public function process($id)
    {
        $resolution = \App\Models\Resolution::findOrFail($id);

        // After ROW clears it, forward to Contracts (or Programming, whichever is next in your workflow)
        $resolution->workflow_status = 'pending_contract';
        $resolution->save();

        return redirect()->route('row.index')->with('success', 'Right of Way cleared! Project forwarded to the next team.');
    }
}