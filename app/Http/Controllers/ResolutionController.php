<?php

namespace App\Http\Controllers;

use App\Models\Resolution;
use Illuminate\Http\Request;

class ResolutionController extends Controller
{
    // TAB 2: Print & Track
    public function index()
    {
        // Fetch all projects encoded by the FS team
        $all_projects = Resolution::orderBy('created_at', 'desc')->get();

        return view('resolutions.index', compact('all_projects'));
    }

    // TAB 1: Show Encode Form
    public function create()
    {
        $categories = ['Canal Lining', 'Access Road', 'Structures', 'Water Pumps', 'Solar Pumps', 'Shallow Tube Well', 'Embankment Protection', 'Others'];
        return view('resolutions.create', compact('categories'));
    }

    // TAB 1: Save Encoded Resolution
    public function store(Request $request)
    {
        $request->validate([
            'category' => 'required',
            'irrigators_association' => 'required|string|max:255',
            'municipality_name' => 'required',
            'barangay_name' => 'required',
        ]);

        // Grab all inputs (including ia_president and remarks)
        $data = $request->all();

        // Set status to wait for the BTOR/PIR in Tab 3
        $data['workflow_status'] = 'pending_fs_reports';

        // Combine Brgy and Municipality for the location column
        $data['location'] = "Brgy. " . $request->barangay_name . ", " . $request->municipality_name;

        Resolution::create($data);

        return redirect()->route('resolutions.index')->with('success', 'Resolution Encoded! It is now available in the Printing Tab. Proceed to Tab 3 when ready to submit field reports.');
    }

    // TAB 3: Show Submit Reports Form
    public function reports()
    {
        // Only show projects that haven't been sent to R&P yet, or need revision
        $pending_reports = Resolution::whereIn('workflow_status', ['pending_fs_reports', 'rp_revision'])->get();
        return view('resolutions.reports', compact('pending_reports'));
    }

    // TAB 3: Save BTOR/PIR and send to R&P
    public function storeReports(Request $request)
    {
        $request->validate([
            'resolution_id' => 'required|exists:resolutions,id',
            // CHANGE: Replaced 'mimes' with 'extensions'
            'fs_btor' => 'required|file|extensions:pdf,jpg,jpeg,png,doc,docx|max:40000',
            'fs_pir' => 'required|file|extensions:pdf,jpg,jpeg,png,doc,docx|max:40000',
        ]);

        $resolution = Resolution::findOrFail($request->resolution_id);

        if ($request->hasFile('fs_btor')) {
            $file = $request->file('fs_btor');
            $filename = time() . '_BTOR_' . $file->getClientOriginalName();
            $resolution->fs_btor_path = $file->storeAs('fs_reports', $filename, 'public');
        }

        // Save PIR with original filename
        if ($request->hasFile('fs_pir')) {
            $file = $request->file('fs_pir');
            $filename = time() . '_PIR_' . $file->getClientOriginalName();
            $resolution->fs_pir_path = $file->storeAs('fs_reports', $filename, 'public');
        }

        // Send to R&P
        $resolution->workflow_status = 'pending_rp';
        $resolution->save();

        return redirect()->route('resolutions.index')->with('success', 'BTOR and PIR successfully submitted to R&P WSIS for verification.');
    }

    // 4. Show the Edit Form for Returned Projects
    public function edit($id)
    {
        $resolution = Resolution::findOrFail($id);
        $categories = ['Canal Lining', 'Access Road', 'Structures', 'Water Pumps', 'Solar Pumps', 'Shallow Tube Well', 'Embankment Protection', 'Others'];
        return view('resolutions.edit', compact('resolution', 'categories'));
    }

    // 5. Update and Resubmit
    public function update(Request $request, $id)
    {
        $resolution = Resolution::findOrFail($id);

        $request->validate([
            'category' => 'required',
            'irrigators_association' => 'required|string|max:255',
            // CHANGE: Replaced 'mimes' with 'extensions'
            'fs_btor' => 'nullable|file|extensions:pdf,jpg,jpeg,png,doc,docx|max:40000',
            'fs_pir' => 'nullable|file|extensions:pdf,jpg,jpeg,png,doc,docx|max:40000',
        ]);

        $resolution->category = $request->category;
        $resolution->irrigators_association = $request->irrigators_association;

        // Location formatting update
        if ($request->barangay_name && $request->municipality_name) {
            $resolution->location = "Brgy. " . $request->barangay_name . ", " . $request->municipality_name;
        }

        // Replace BTOR if a new one is uploaded
        if ($request->hasFile('fs_btor')) {
            $file = $request->file('fs_btor');
            $filename = time() . '_BTOR_' . $file->getClientOriginalName();
            $resolution->fs_btor_path = $file->storeAs('fs_reports', $filename, 'public');
        }

        // Replace PIR if a new one is uploaded
        if ($request->hasFile('fs_pir')) {
            $file = $request->file('fs_pir');
            $filename = time() . '_PIR_' . $file->getClientOriginalName();
            $resolution->fs_pir_path = $file->storeAs('fs_reports', $filename, 'public');
        }

        // Change status back to pending R&P Review!
        $resolution->workflow_status = 'pending_rp';
        $resolution->save();

        return redirect()->route('resolutions.index')->with('success', 'Project revised and new reports submitted back to R&P WSIS Team.');
    }

    public function createReports($id)
    {
        $resolution = Resolution::findOrFail($id);
        return view('resolutions.reports', compact('resolution'));
    }

    // public function storeReports(Request $request, $id)
    // {
    //     $resolution = Resolution::findOrFail($id);

    //     $request->validate([
    //         'fs_btor' => 'required|file|mimes:pdf|max:15360',
    //         'fs_pir' => 'required|file|mimes:pdf|max:15360',
    //     ]);

    //     if ($request->hasFile('fs_btor')) {
    //         $resolution->fs_btor_path = $request->file('fs_btor')->store('fs_reports', 'public');
    //     }
    //     if ($request->hasFile('fs_pir')) {
    //         $resolution->fs_pir_path = $request->file('fs_pir')->store('fs_reports', 'public');
    //     }

    //     // Send to R&P for Report Review
    //     $resolution->workflow_status = 'pending_rp_reports';
    //     $resolution->save();

    //     return redirect()->route('resolutions.index')->with('success', 'Field Reports submitted to R&P WSIS for verification.');
    // }

    public function storeReportsDirect(Request $request)
    {
        $request->validate([
            'resolution_id' => 'required|exists:resolutions,id',
            // CHANGE: Replaced 'mimes' with 'extensions'
            'fs_btor' => 'required|file|extensions:pdf,jpg,jpeg,png,doc,docx|max:40000',
            'fs_pir' => 'required|file|extensions:pdf,jpg,jpeg,png,doc,docx|max:40000',
        ], [
            'resolution_id.required' => 'Please select a project from the dropdown.',
            'fs_btor.required' => 'You must attach the Back to Office Report (BTOR).',
            'fs_pir.required' => 'You must attach the Project Identification Report (PIR).',
        ]);

        $resolution = Resolution::findOrFail($request->resolution_id);

        if ($request->hasFile('fs_btor')) {
            $file = $request->file('fs_btor');
            $filename = time() . '_BTOR_' . $file->getClientOriginalName();
            $resolution->fs_btor_path = $file->storeAs('fs_reports', $filename, 'public');
        }

        // Save PIR with original filename
        if ($request->hasFile('fs_pir')) {
            $file = $request->file('fs_pir');
            $filename = time() . '_PIR_' . $file->getClientOriginalName();
            $resolution->fs_pir_path = $file->storeAs('fs_reports', $filename, 'public');
        }

        // Send to R&P for Report Review
        $resolution->workflow_status = 'pending_rp_reports';
        $resolution->save();

        return redirect()->route('resolutions.index')->with('success', 'Field Reports successfully submitted to R&P WSIS for verification.')->with('active_tab', 'reports');
    }
}