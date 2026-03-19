<?php

namespace App\Http\Controllers;

use App\Models\Resolution;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RpWsisController extends Controller
{
    // 1. Show Inbox for R&P WSIS Team
    public function index()
    {
        // Fetch projects where FS has submitted the BTOR & PIR
        $resolutions = Resolution::where('workflow_status', 'pending_rp')->get();
        return view('rp_wsis.index', compact('resolutions'));
    }

    // 2. Show Review Page
    public function review($id)
    {
        $resolution = Resolution::findOrFail($id);
        return view('rp_wsis.review', compact('resolution'));
    }

    // 3. Process the Review (Approve or Send Back)
    public function process(Request $request, $id)
    {
        $resolution = Resolution::findOrFail($id);
        $message = "";

        $request->validate([
            'action' => 'required|in:approve,revise',
            'rp_comments' => 'required_if:action,revise', // Requires comments if rejecting
            'rp_permits' => 'nullable|file|mimes:pdf,jpg,png,zip|max:15360', // Optional clearances
        ]);

        // Save R&P Permits with original filename
        if ($request->hasFile('rp_permits')) {
            $file = $request->file('rp_permits');
            $filename = time() . '_PERMIT_' . $file->getClientOriginalName();
            $resolution->rp_permits_path = $file->storeAs('rp_permits', $filename, 'public');
        }

        // Save their suggestions/feedback
        $resolution->rp_comments = $request->rp_comments;
        $resolution->rp_reviewed_at = Carbon::now();

        if ($request->action === 'approve') {
            // Forward to Right of Way Team
            $resolution->workflow_status = 'pending_row';
            $resolution->save();
        } else {
            // Send back to Feasibility Study Team
            $resolution->workflow_status = 'rp_revision';
            $message = 'Project returned to FS Team for report revisions.';
        }

        $resolution->save();
        return redirect()->route('rp_wsis.index')->with('success', $message);
    }
}