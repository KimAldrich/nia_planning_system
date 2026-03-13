<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProgrammingController extends Controller
{
    // 1. Dashboard showing all projects
    public function index()
    {
        $resolutions = \App\Models\Resolution::orderBy('created_at', 'desc')->get();
        return view('programming.index', compact('resolutions'));
    }

    // 2. Show the Upload/Edit Form
    public function upload($id)
    {
        $resolution = \App\Models\Resolution::findOrFail($id);
        return view('programming.upload', compact('resolution'));
    }

    // 3. Save or Overwrite the File
    public function store(Request $request, $id)
    {
        $resolution = \App\Models\Resolution::findOrFail($id);

        $request->validate([
            'iow_file' => 'required|file|extensions:xlsx,xls,csv,pdf,doc,docx|max:40000',
        ]);

        if ($request->hasFile('iow_file')) {
            $file = $request->file('iow_file');
            // Keep original filename with a timestamp to prevent overwriting bugs
            $filename = time() . '_IOW_' . $file->getClientOriginalName();
            $resolution->programming_iow_path = $file->storeAs('programming_files', $filename, 'public');
            $resolution->save();
        }

        return redirect()->route('programming.index')->with('success', 'Items of Work successfully uploaded for ' . $resolution->irrigators_association);
    }
}