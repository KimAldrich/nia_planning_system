@extends('layouts.app')
@section('title', 'Print & Track | FS Team')
@section('header_title', 'Feasibility Study Team')
@section('header_subtitle', 'Track your encoded projects and print records.')

@section('content')
    
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-6 py-4 mb-6 text-emerald-800 text-sm font-bold flex items-center gap-2 animate-fade-up">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="border-b border-zinc-200 mb-8 animate-fade-up">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('resolutions.create') }}" class="border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2 transition-colors">
                <span class="bg-zinc-100 text-zinc-500 w-5 h-5 rounded flex items-center justify-center text-[10px]">1</span> Encode Profile
            </a>
            <a href="{{ route('resolutions.index') }}" class="border-blue-600 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm flex items-center gap-2 transition-colors">
                <span class="bg-blue-100 text-blue-700 w-5 h-5 rounded flex items-center justify-center text-[10px]">2</span> Printing & Tracking
            </a>
            <a href="{{ route('resolutions.reports') }}" class="border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2 transition-colors">
                <span class="bg-zinc-100 text-zinc-500 w-5 h-5 rounded flex items-center justify-center text-[10px]">3</span> Submit BTOR & PIR
            </a>
        </nav>
    </div>

    <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm overflow-hidden animate-fade-up delay-100">
        <div class="p-6 border-b border-zinc-100 bg-zinc-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-zinc-800"><i class="fa-solid fa-list-check text-blue-500 mr-2"></i> Encoded Projects Tracking</h3>
            <span class="bg-zinc-200 text-zinc-700 px-3 py-1 rounded-full text-xs font-bold">{{ $all_projects->count() }} Total</span>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-zinc-100 text-xs font-bold text-zinc-500 uppercase tracking-wider">
                        <th class="p-4 pl-6">IA Name</th>
                        <th class="p-4">Location</th>
                        <th class="p-4">Current Status</th>
                        <th class="p-4 text-right pr-6">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-zinc-700 divide-y divide-zinc-50">
                    @forelse($all_projects as $res)
                        <tr class="hover:bg-zinc-50 transition">
                            <td class="p-4 pl-6 font-semibold text-zinc-900">{{ $res->irrigators_association }}</td>
                            <td class="p-4 text-zinc-500">{{ $res->location }}</td>
                            <td class="p-4">
                                @if($res->workflow_status == 'pending_fs_reports')
                                    <span class="text-amber-600 font-bold text-xs bg-amber-50 border border-amber-200 px-2 py-1 rounded"><i class="fa-solid fa-file-circle-exclamation"></i> Needs BTOR/PIR</span>
                                @elseif($res->workflow_status == 'rp_revision')
                                    <span class="text-rose-600 font-bold text-xs bg-rose-50 border border-rose-200 px-2 py-1 rounded"><i class="fa-solid fa-rotate-left"></i> R&P Rejected</span>
                                @elseif($res->workflow_status == 'pending_rp')
                                    <span class="text-blue-600 font-bold text-xs bg-blue-50 border border-blue-200 px-2 py-1 rounded"><i class="fa-solid fa-magnifying-glass"></i> R&P Reviewing</span>
                                @else
                                    <span class="text-emerald-600 font-bold text-xs bg-emerald-50 border border-emerald-200 px-2 py-1 rounded"><i class="fa-solid fa-check"></i> Passed to ROW</span>
                                @endif
                            </td>
                            <td class="p-4 text-right pr-6">
                                
                                @if($res->workflow_status == 'rp_revision')
                                    <a href="{{ route('resolutions.edit', $res->id) }}" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition inline-flex items-center gap-2 shadow-sm">
                                        <i class="fa-solid fa-screwdriver-wrench"></i> Fix Revisions
                                    </a>
                                
                                @else
                                    <button onclick="window.print()" class="bg-white border border-zinc-200 hover:border-zinc-300 hover:bg-zinc-50 text-zinc-700 px-4 py-2 rounded-lg text-xs font-bold transition inline-flex items-center gap-2 shadow-sm">
                                        <i class="fa-solid fa-print"></i> Print
                                    </button>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-folder-open text-4xl mb-3 opacity-20"></i>
                                <p>You haven't encoded any projects yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection