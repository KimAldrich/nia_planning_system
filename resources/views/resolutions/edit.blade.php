@extends('layouts.app')

@section('title', 'Fix Resolution | FS Team')
@section('header_title', 'Revise Field Reports')
@section('header_subtitle', 'Address R&P WSIS feedback and re-attach corrected files.')

@section('content')

    <div class="bg-rose-50 border border-rose-200 rounded-xl p-6 mb-8 animate-fade-up flex gap-5 shadow-sm">
        <div class="mt-1">
            <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center border border-rose-100 shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-rose-500 text-xl"></i>
            </div>
        </div>
        <div>
            <h4 class="text-sm font-bold text-rose-900 uppercase tracking-wider">Revisions Required by R&P WSIS</h4>
            <p
                class="text-sm text-rose-700 mt-2 font-medium bg-white p-4 rounded-lg border border-rose-100 shadow-sm leading-relaxed">
                "{{ $resolution->rp_comments }}"
            </p>
        </div>
    </div>

    <form action="{{ route('resolutions.update', $resolution->id) }}" method="POST" enctype="multipart/form-data"
        class="flex flex-col gap-8">
        @csrf
        @method('PUT')

        <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden animate-fade-up delay-100">

            <div class="p-6 border-b border-zinc-100 bg-zinc-50/50">
                <h3 class="text-lg font-bold text-zinc-800"><i class="fa-solid fa-folder-open text-blue-500 mr-2"></i>
                    Re-attach Corrected Reports</h3>
            </div>

            <div class="p-8 grid grid-cols-1 md:grid-cols-2 gap-8">

                <div class="bg-zinc-50 p-6 rounded-xl border border-zinc-200">
                    <div class="flex justify-between items-start mb-4">
                        <label class="block text-xs font-bold text-zinc-600 uppercase">1. Back to Office Report
                            (BTOR)</label>
                        @if($resolution->fs_btor_path)
                            <a href="{{ asset('storage/' . $resolution->fs_btor_path) }}" target="_blank"
                                class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 transition">View
                                Current File</a>
                        @endif
                    </div>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-zinc-300 rounded-xl cursor-pointer bg-white hover:border-blue-500 hover:bg-blue-50 transition-all group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i
                                class="fa-solid fa-file-arrow-up text-2xl text-zinc-400 group-hover:text-blue-500 mb-2 transition-colors"></i>
                            <p class="text-sm font-semibold text-zinc-700 group-hover:text-blue-600" id="btor-filename">
                                Upload New BTOR</p>
                            <p class="text-[10px] text-zinc-400 mt-1">Leaves original file if empty</p>
                        </div>
                        <input type="file" name="fs_btor" class="hidden"
                            onchange="document.getElementById('btor-filename').innerText = this.files[0].name; document.getElementById('btor-filename').classList.add('text-blue-600')">
                    </label>
                </div>

                <div class="bg-zinc-50 p-6 rounded-xl border border-zinc-200">
                    <div class="flex justify-between items-start mb-4">
                        <label class="block text-xs font-bold text-zinc-600 uppercase">2. Project ID Report (PIR)</label>
                        @if($resolution->fs_pir_path)
                            <a href="{{ asset('storage/' . $resolution->fs_pir_path) }}" target="_blank"
                                class="text-[10px] font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded hover:bg-blue-100 transition">View
                                Current File</a>
                        @endif
                    </div>
                    <label
                        class="flex flex-col items-center justify-center w-full h-32 border-2 border-dashed border-zinc-300 rounded-xl cursor-pointer bg-white hover:border-blue-500 hover:bg-blue-50 transition-all group">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <i
                                class="fa-solid fa-file-arrow-up text-2xl text-zinc-400 group-hover:text-blue-500 mb-2 transition-colors"></i>
                            <p class="text-sm font-semibold text-zinc-700 group-hover:text-blue-600" id="pir-filename">
                                Upload New PIR</p>
                            <p class="text-[10px] text-zinc-400 mt-1">Leaves original file if empty</p>
                        </div>
                        <input type="file" name="fs_pir" class="hidden"
                            onchange="document.getElementById('pir-filename').innerText = this.files[0].name; document.getElementById('pir-filename').classList.add('text-blue-600')">
                    </label>
                </div>

            </div>
        </div>

        <input type="hidden" name="category" value="{{ $resolution->category }}">
        <input type="hidden" name="irrigators_association" value="{{ $resolution->irrigators_association }}">

        <div class="flex gap-4">
            <a href="{{ route('resolutions.index') }}"
                class="w-1/3 bg-white border border-zinc-300 hover:bg-zinc-50 text-zinc-700 font-bold py-4 rounded-xl text-center transition">Cancel</a>
            <button type="submit"
                class="w-2/3 bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition flex justify-center items-center gap-2">
                <i class="fa-solid fa-paper-plane"></i> Submit Revisions to R&P WSIS
            </button>
        </div>
    </form>
@endsection