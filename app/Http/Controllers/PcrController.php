<?php

namespace App\Http\Controllers;

use App\Models\Resolution;
use App\Models\ItemOfWork;
use App\Models\PcrItem;
use Illuminate\Http\Request;
class PcrController extends Controller
{
    public function index()
    {
        // Fetch projects (You can filter this later by workflow_status if needed)
        $resolutions = Resolution::orderBy('created_at', 'desc')->get();

        return view('pcr.index', compact('resolutions'));
    }
    // 1. Show the dynamic encoding form
    public function encode($id)
    {
        $resolution = Resolution::findOrFail($id);

        // Grab all past items to use as suggestions
        $suggestions = ItemOfWork::orderBy('description')->get();

        // Grab any items already saved for this project
        $saved_items = PcrItem::where('resolution_id', $id)->get();

        return view('pcr.encode', compact('resolution', 'suggestions', 'saved_items'));
    }

    // 2. Save the dynamic rows
    public function store(Request $request, $id)
    {
        $resolution = Resolution::findOrFail($id);

        // Clear old items for this project and rewrite them
        PcrItem::where('resolution_id', $id)->delete();

        if ($request->has('items')) {
            foreach ($request->items as $row) {
                // Skip empty rows
                if (empty($row['description']))
                    continue;

                // MAGIC TRICK: If description is new, save it to dictionary!
                ItemOfWork::firstOrCreate(
                    ['description' => strtoupper($row['description'])],
                    ['unit' => $row['unit']]
                );

                // Save to the project's PCR statement
                PcrItem::create([
                    'resolution_id' => $id,
                    'item_no' => $row['item_no'],
                    'description' => strtoupper($row['description']),
                    'unit' => $row['unit'],
                    'quantity' => $row['quantity'],
                    'unit_cost' => $row['unit_cost'],
                    'total_amount' => $row['quantity'] * $row['unit_cost'], // Auto-calculate backend
                ]);
            }
        }

        return redirect()->route('pcr.encode', $id)->with('success', 'Final Statement of Project encoded successfully!');
    }

    // 3. Print the Excel Format
    public function print($id)
    {
        $resolution = Resolution::findOrFail($id);
        $items = PcrItem::where('resolution_id', $id)->get();
        $total_cost = $items->sum('total_amount');

        return view('pcr.print', compact('resolution', 'items', 'total_cost'));
    }
}