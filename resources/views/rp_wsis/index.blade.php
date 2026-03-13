@extends('layouts.app')
@section('title', 'R&P WSIS Dashboard | NIA Encoder')
@section('header_title', 'R&P WSIS Team')
@section('header_subtitle', 'Review and verify Feasibility Study reports.')

@section('content')

    @if(session('success'))
        <div
            class="bg-emerald-50 border border-emerald-200 rounded-md px-4 py-3 mb-6 text-emerald-700 text-sm font-medium flex items-center gap-2 animate-fade-up">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden animate-fade-up">
        <div class="p-5 border-b border-slate-200 bg-slate-50 flex justify-between items-center">
            <h3 class="text-base font-bold text-slate-800"><i class="fa-solid fa-list-check text-blue-600 mr-2"></i>
                Projects Pending Review</h3>
            <span
                class="bg-blue-100 text-blue-800 px-2.5 py-0.5 rounded-full text-xs font-semibold">{{ $resolutions->count() }}
                Pending</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr
                        class="bg-white border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="p-4 pl-6 w-1/3">Project Details</th>
                        <th class="p-4 w-1/3">Attached FS Reports</th>
                        <th class="p-4 text-right pr-6 w-1/3">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-slate-700 divide-y divide-slate-100">
                    @forelse($resolutions as $res)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 pl-6 align-top">
                                <p class="font-bold text-slate-900 text-base">{{ $res->irrigators_association }}</p>
                                <p class="text-xs text-slate-500 mt-1"><i
                                        class="fa-solid fa-location-dot mr-1 text-slate-400"></i> {{ $res->location }}</p>
                                <p class="text-xs text-blue-600 font-medium mt-1">{{ $res->category }}</p>
                            </td>

                            <td class="p-4 align-top">
                                <div class="flex flex-col gap-2">

                                    @if($res->fs_btor_path)
                                        <div
                                            class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded p-2">
                                            <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                                <i class="fa-solid fa-file-pdf text-rose-500 text-sm"></i> BTR Report
                                            </span>
                                            <div class="flex gap-1">
                                                <a href="{{ asset('storage/' . $res->fs_btor_path) }}" target="_blank"
                                                    class="text-[11px] font-medium bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 px-2 py-1 rounded transition"
                                                    title="View Online">
                                                    <i class="fa-solid fa-eye"></i> View
                                                </a>
                                                <a href="{{ asset('storage/' . $res->fs_btor_path) }}" download
                                                    class="text-[11px] font-medium bg-white border border-slate-200 hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 text-slate-600 px-2 py-1 rounded transition"
                                                    title="Download to Computer">
                                                    <i class="fa-solid fa-download"></i> Save
                                                </a>
                                            </div>
                                        </div>
                                    @endif

                                    @if($res->fs_pir_path)
                                        <div
                                            class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded p-2">
                                            <span class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                                                <i class="fa-solid fa-file-word text-blue-500 text-sm"></i> PIR Report
                                            </span>
                                            <div class="flex gap-1">
                                                <a href="{{ asset('storage/' . $res->fs_pir_path) }}" target="_blank"
                                                    class="text-[11px] font-medium bg-white border border-slate-200 hover:bg-slate-100 text-slate-600 px-2 py-1 rounded transition"
                                                    title="View Online">
                                                    <i class="fa-solid fa-eye"></i> View
                                                </a>
                                                <a href="{{ asset('storage/' . $res->fs_pir_path) }}" download
                                                    class="text-[11px] font-medium bg-white border border-slate-200 hover:bg-blue-50 hover:border-blue-200 hover:text-blue-700 text-slate-600 px-2 py-1 rounded transition"
                                                    title="Download to Computer">
                                                    <i class="fa-solid fa-download"></i> Save
                                                </a>
                                            </div>
                                        </div>
                                    @endif

                                    @if(!$res->fs_btor_path && !$res->fs_pir_path)
                                        <span
                                            class="text-xs text-rose-500 font-medium bg-rose-50 border border-rose-100 px-2 py-1 rounded inline-block">
                                            <i class="fa-solid fa-triangle-exclamation mr-1"></i> Files Missing
                                        </span>
                                    @endif
                                </div>
                            </td>

                            <td class="p-4 text-right pr-6 align-top">
                                <a href="{{ route('rp_wsis.review', $res->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-xs font-semibold transition-colors shadow-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-clipboard-check"></i> Evaluate Project
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-12 text-center text-slate-400">
                                <i class="fa-solid fa-check-double text-4xl mb-3 opacity-30"></i>
                                <p class="text-sm font-medium">All caught up!</p>
                                <p class="text-xs mt-1">There are no projects currently waiting for R&P review.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection