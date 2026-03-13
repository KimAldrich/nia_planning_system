@extends('layouts.app')
@section('title', 'System Dashboard | NIA Encoder')
@section('header_title', 'System Dashboard')
@section('header_subtitle', "Welcome back! Here's the live system status.")

@section('content')

    @php
        $total_resolutions = $resolutions->count();
        $verified_projects = $resolutions->whereNotIn('workflow_status', ['pending_fs_reports', 'rp_revision'])->count();
        $pending_reviews = $resolutions->whereIn('workflow_status', ['pending_rp', 'rp_revision'])->count();
        $recent_resolutions = $resolutions->take(5);
    @endphp

    <div class="bg-gradient-to-r from-blue-700 to-blue-900 rounded-2xl p-8 text-white shadow-lg mb-8 animate-fade-up relative overflow-hidden">
        <i class="fa-solid fa-chart-line text-[150px] absolute -right-10 -bottom-10 text-white opacity-10"></i>
        
        <div class="relative z-10 flex flex-col md:flex-row justify-between md:items-center gap-6">
            <div>
                <h2 class="text-2xl font-extrabold mb-1">Welcome back, {{ auth()->user()->name }}!</h2>
                <p class="text-blue-200 text-sm">You are logged in under the <span class="font-bold text-white uppercase">{{ str_replace('_', ' ', auth()->user()->role) }}</span> team.</p>
            </div>
            
            <div>
                @if(auth()->user()->role === 'fs')
                    <a href="{{ route('resolutions.index') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                        <span>Go to Feasibility Dashboard</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @elseif(auth()->user()->role === 'rp_wsis')
                    <a href="{{ route('rp_wsis.index') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                        <span>Go to R&P WSIS Dashboard</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @elseif(auth()->user()->role === 'row')
                    <a href="{{ route('row.index') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                        <span>Go to Right of Way Dashboard</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @elseif(auth()->user()->role === 'programming')
                    <a href="{{ route('programming.index') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                        <span>Go to Programming Dashboard</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @elseif(auth()->user()->role === 'contracts')
                    <a href="{{ route('contracts.index') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                        <span>Go to Contract Dashboard</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @elseif(auth()->user()->role === 'pcr')
                    <a href="{{ route('pcr.index') }}" class="bg-white text-blue-700 hover:bg-blue-50 px-6 py-3 rounded-xl font-bold shadow-md transition-all flex items-center gap-2">
                        <span>Go to PCR Dashboard</span> <i class="fa-solid fa-arrow-right"></i>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 animate-fade-up delay-100">

        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm border-l-4 border-l-blue-600 hover:-translate-y-1 hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-zinc-500 uppercase tracking-wide">Total Resolutions</p>
                    <h3 class="text-3xl font-extrabold text-zinc-900 mt-2">{{ number_format($total_resolutions) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-xl">
                    <i class="fa-solid fa-file-lines"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-zinc-400 uppercase mt-4">Total recorded in system</p>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm border-l-4 border-l-emerald-500 hover:-translate-y-1 hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-zinc-500 uppercase tracking-wide">In Progress</p>
                    <h3 class="text-3xl font-extrabold text-zinc-900 mt-2">{{ number_format($verified_projects) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-emerald-50 flex items-center justify-center text-emerald-500 text-xl">
                    <i class="fa-solid fa-check-double"></i>
                </div>
            </div>
            @php $percent = $total_resolutions > 0 ? ($verified_projects / $total_resolutions) * 100 : 0; @endphp
            <div class="w-full bg-zinc-100 rounded-full h-1.5 mt-4" title="{{ round($percent) }}% Completion Rate">
                <div class="bg-emerald-500 h-1.5 rounded-full" style="width: {{ $percent }}%"></div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm border-l-4 border-l-amber-500 hover:-translate-y-1 hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-zinc-500 uppercase tracking-wide">Pending Review</p>
                    <h3 class="text-3xl font-extrabold text-zinc-900 mt-2">{{ number_format($pending_reviews) }}</h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-amber-50 flex items-center justify-center text-amber-500 text-xl">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                </div>
            </div>
            <p class="text-xs font-medium text-amber-600 mt-4 flex items-center gap-1">
                <i class="fa-solid fa-triangle-exclamation"></i> Action required by teams
            </p>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 p-6 shadow-sm border-l-4 border-l-indigo-500 hover:-translate-y-1 hover:shadow-md transition-all">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-xs font-bold text-zinc-500 uppercase tracking-wide">Active Teams</p>
                    <h3 class="text-3xl font-extrabold text-zinc-900 mt-2">5</h3>
                </div>
                <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-500 text-xl">
                    <i class="fa-solid fa-users-rectangle"></i>
                </div>
            </div>
            <p class="text-[10px] font-bold text-zinc-400 uppercase mt-4">Across all departments</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 animate-fade-up delay-200 mt-8">

        <div class="lg:col-span-2 bg-white border border-zinc-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="p-6 border-b border-zinc-100 bg-zinc-50/50 flex justify-between items-center">
                <h3 class="text-lg font-bold text-zinc-800"><i class="fa-solid fa-globe text-blue-500 mr-2"></i> Overall Project Tracking</h3>
            </div>
            
            <div class="overflow-x-auto flex-grow">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-white border-b border-zinc-100 text-xs font-bold text-zinc-500 uppercase tracking-wider">
                            <th class="p-4 pl-6">IA Name / Location</th>
                            <th class="p-4">Current Status</th>
                            <th class="p-4">Attached Files</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-zinc-700 divide-y divide-zinc-50">
                        @forelse($resolutions as $res)
                            <tr class="hover:bg-zinc-50 transition">
                                <td class="p-4 pl-6">
                                    <p class="font-bold text-zinc-900 text-base">{{ $res->irrigators_association }}</p>
                                    <p class="text-xs text-zinc-500 mt-1"><i class="fa-solid fa-location-dot mr-1"></i> {{ $res->location }}</p>
                                </td>
                                <td class="p-4">
                                    @if($res->workflow_status == 'pending_fs_reports')
                                        <span class="bg-amber-50 text-amber-700 border border-amber-200 px-3 py-1.5 rounded-lg text-xs font-bold"><i class="fa-solid fa-file-pen mr-1"></i> FS: Encoding Reports</span>
                                    @elseif($res->workflow_status == 'rp_revision')
                                        <span class="bg-rose-50 text-rose-700 border border-rose-200 px-3 py-1.5 rounded-lg text-xs font-bold"><i class="fa-solid fa-rotate-left mr-1"></i> Returned to FS</span>
                                    @elseif($res->workflow_status == 'pending_rp')
                                        <span class="bg-blue-50 text-blue-700 border border-blue-200 px-3 py-1.5 rounded-lg text-xs font-bold"><i class="fa-solid fa-magnifying-glass mr-1"></i> R&P: Reviewing Reports</span>
                                    @elseif($res->workflow_status == 'pending_contract')
                                        <span class="bg-purple-50 text-purple-700 border border-purple-200 px-3 py-1.5 rounded-lg text-xs font-bold"><i class="fa-solid fa-file-signature mr-1"></i> At Contract Mgmt</span>
                                    @else
                                        <span class="bg-zinc-100 text-zinc-700 border border-zinc-200 px-3 py-1.5 rounded-lg text-xs font-bold">{{ strtoupper(str_replace('_', ' ', $res->workflow_status)) }}</span>
                                    @endif
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-2">
                                        @if($res->fs_btor_path)
                                            <span title="BTOR Uploaded" class="bg-blue-50 border border-blue-200 text-blue-700 w-8 h-8 flex items-center justify-center rounded-lg select-none"><span class="text-[10px] font-bold">BTR</span></span>
                                        @endif
                                        @if($res->fs_pir_path)
                                            <span title="PIR Uploaded" class="bg-blue-50 border border-blue-200 text-blue-700 w-8 h-8 flex items-center justify-center rounded-lg select-none"><span class="text-[10px] font-bold">PIR</span></span>
                                        @endif
                                        @if($res->programming_iow_path)
                                            <span title="Items of Work Uploaded" class="bg-emerald-50 border border-emerald-200 text-emerald-700 w-8 h-8 flex items-center justify-center rounded-lg select-none"><span class="text-[10px] font-bold">IoW</span></span>
                                        @endif
                                        @if(!$res->fs_btor_path && !$res->fs_pir_path && !$res->programming_iow_path)
                                            <span class="text-[10px] text-zinc-400 font-bold uppercase border border-zinc-200 px-2 py-1 rounded bg-zinc-50 select-none">No Files Yet</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-12 text-center text-zinc-400">No projects found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm p-6 flex flex-col h-full">
            <h3 class="text-lg font-bold text-zinc-800 mb-6">Quick Launch</h3>

            <div class="space-y-4 flex-grow">
                
                @if(auth()->user()->role === 'fs')
                <a href="{{ route('resolutions.create') }}" class="block p-4 rounded-xl border border-zinc-200 hover:border-blue-400 hover:bg-blue-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center text-lg group-hover:bg-blue-600 group-hover:text-white transition">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-zinc-800">New Feasibility Entry</h4>
                            <p class="text-[11px] text-zinc-500 mt-0.5">Encode new resolution data</p>
                        </div>
                    </div>
                </a>
                @endif

                <a href="#" class="block p-4 rounded-xl border border-zinc-200 hover:border-emerald-400 hover:bg-emerald-50 transition group">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center text-lg group-hover:bg-emerald-600 group-hover:text-white transition">
                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-zinc-800">Generate Master Report</h4>
                            <p class="text-[11px] text-zinc-500 mt-0.5">Export data to Excel/PDF</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="mt-auto pt-6">
                <div class="p-4 bg-zinc-50 rounded-xl border border-zinc-100">
                    <h4 class="text-[10px] font-bold text-zinc-400 uppercase tracking-wider mb-3">System Health</h4>
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-zinc-600">Database Connection</span>
                        <span class="text-emerald-600 font-bold flex items-center gap-1.5"><i class="fa-solid fa-check"></i> Online</span>
                    </div>
                    <div class="flex items-center justify-between text-xs mt-2">
                        <span class="font-medium text-zinc-600">Last Database Write</span>
                        <span class="text-zinc-500">{{ $resolutions->first() ? $resolutions->first()->updated_at->diffForHumans() : 'Never' }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection