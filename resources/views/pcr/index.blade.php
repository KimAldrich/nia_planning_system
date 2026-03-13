@extends('layouts.app')
@section('title', 'Project Completion Dashboard | NIA Encoder')
@section('header_title', 'Project Completion Report (PCR) Team')
@section('header_subtitle', 'Select a project to encode the Final Statement and download Items of Work.')

@section('content')
    <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm overflow-hidden animate-fade-up">
        <div class="p-6 border-b border-zinc-100 bg-zinc-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-zinc-800"><i class="fa-solid fa-list-check text-blue-500 mr-2"></i> Projects
                Ready for PCR</h3>
            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">{{ $resolutions->count() }}
                Projects</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-zinc-100 text-xs font-bold text-zinc-500 uppercase tracking-wider">
                        <th class="p-4 pl-6">IA Name</th>
                        <th class="p-4">Location</th>
                        <th class="p-4">Category</th>
                        <th class="p-4 text-right pr-6">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-zinc-700 divide-y divide-zinc-50">
                    @forelse($resolutions as $res)
                        <tr class="hover:bg-blue-50/30 transition">
                            <td class="p-4 pl-6 font-semibold text-zinc-900">{{ $res->irrigators_association }}</td>
                            <td class="p-4 text-zinc-500">{{ $res->location }}</td>
                            <td class="p-4">{{ $res->category }}</td>
                            <td class="p-4 text-right pr-6 flex items-center justify-end gap-2">

                                <a href="{{ route('pcr.encode', $res->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition shadow-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-file-pen"></i> Encode Statement
                                </a>

                                @if($res->programming_iow_path)
                                    <a href="{{ asset('storage/' . $res->programming_iow_path) }}" download
                                        class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-3 py-2 rounded-lg text-xs font-bold transition shadow-sm inline-flex items-center gap-2">
                                        <i class="fa-solid fa-download"></i> Get IoW
                                    </a>
                                @else
                                    <span class="text-[10px] text-zinc-400 font-bold uppercase px-2">No IoW Yet</span>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-folder-open text-4xl mb-3 opacity-20"></i>
                                <p>No projects are currently ready for Project Completion.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection