@extends('layouts.app')
@section('title', 'Contract Management | NIA Encoder')
@section('header_title', 'Contract Management Team')
@section('header_subtitle', 'Download the official Items of Work (IoW) files provided by the Programming Team.')

@section('content')
    <div class="bg-white border border-purple-200 rounded-2xl shadow-sm overflow-hidden animate-fade-up">
        <div class="p-6 border-b border-purple-100 bg-purple-50/30 flex justify-between items-center">
            <h3 class="text-lg font-bold text-purple-900"><i class="fa-solid fa-file-contract text-purple-600 mr-2"></i> Projects & Contract Files</h3>
            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold">{{ $resolutions->count() }} Projects</span>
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
                        <tr class="hover:bg-purple-50/30 transition">
                            <td class="p-4 pl-6 font-semibold text-zinc-900">{{ $res->irrigators_association }}</td>
                            <td class="p-4 text-zinc-500">{{ $res->location }}</td>
                            <td class="p-4">{{ $res->category }}</td>
                            <td class="p-4 text-right pr-6">
                                
                                @if($res->programming_iow_path)
                                    <a href="{{ asset('storage/' . $res->programming_iow_path) }}" download class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-xs font-bold transition shadow-sm inline-flex items-center gap-2">
                                        <i class="fa-solid fa-file-arrow-down"></i> Download IoW
                                    </a>
                                @else
                                    <span class="bg-rose-50 text-rose-600 border border-rose-200 px-3 py-2 rounded text-[10px] font-bold uppercase tracking-wider">
                                        <i class="fa-solid fa-hourglass-half mr-1"></i> Waiting for Programming
                                    </span>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-10 text-center text-zinc-400">
                                <i class="fa-solid fa-folder-open text-4xl mb-3 opacity-20"></i>
                                <p>No projects available yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection