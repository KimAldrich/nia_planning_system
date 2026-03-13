@extends('layouts.app')
@section('title', 'Programming Dashboard')
@section('header_title', 'Programming Team')
@section('header_subtitle', 'Manage and upload the Items of Work (IoW) soft copies for projects.')

@section('content')
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl px-6 py-4 mb-6 text-emerald-800 text-sm font-bold flex items-center gap-2">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-zinc-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-zinc-100 bg-zinc-50/50 flex justify-between items-center">
            <h3 class="text-lg font-bold text-zinc-800"><i class="fa-solid fa-file-excel text-emerald-600 mr-2"></i> Items of Work Repository</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-white border-b border-zinc-100 text-xs font-bold text-zinc-500 uppercase tracking-wider">
                        <th class="p-4 pl-6">IA Name</th>
                        <th class="p-4">Location</th>
                        <th class="p-4">File Status</th>
                        <th class="p-4 text-right pr-6">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm text-zinc-700 divide-y divide-zinc-50">
                    @forelse($resolutions as $res)
                        <tr class="hover:bg-zinc-50 transition">
                            <td class="p-4 pl-6 font-semibold text-zinc-900">{{ $res->irrigators_association }}</td>
                            <td class="p-4 text-zinc-500">{{ $res->location }}</td>
                            <td class="p-4">
                                @if($res->programming_iow_path)
                                    <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 px-2 py-1 rounded text-xs font-bold"><i class="fa-solid fa-check mr-1"></i> Uploaded</span>
                                @else
                                    <span class="bg-rose-50 text-rose-700 border border-rose-200 px-2 py-1 rounded text-xs font-bold"><i class="fa-solid fa-xmark mr-1"></i> Missing</span>
                                @endif
                            </td>
                            <td class="p-4 text-right pr-6">
                                <a href="{{ route('programming.upload', $res->id) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition shadow-sm inline-flex items-center gap-2">
                                    <i class="fa-solid fa-upload"></i> {{ $res->programming_iow_path ? 'Replace/Edit File' : 'Upload File' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-8 text-center text-zinc-400">No projects available yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection