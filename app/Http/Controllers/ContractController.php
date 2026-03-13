<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function index()
    {
        // Fetch projects for the Contract Management Team
        $resolutions = \App\Models\Resolution::orderBy('updated_at', 'desc')->get();

        return view('contracts.index', compact('resolutions'));
    }
}