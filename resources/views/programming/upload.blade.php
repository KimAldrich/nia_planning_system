@extends('layouts.app')
@section('title', 'Upload Items of Work')
@section('header_title', 'Upload Items of Work')

@section('content')
    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 rounded-xl px-6 py-4 mb-6 text-rose-800 text-sm font-bold">
            <i class="fa-solid fa-triangle-exclamation"></i> Upload Failed. Ensure the file is a valid Document/Spreadsheet.
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 p-8 max-w-2xl">
        <h3 class="text-lg font-bold text-zinc-800 mb-2">Project: <span
                class="text-blue-600">{{ $resolution->irrigators_association }}</span></h3>
        <p class="text-sm text-zinc-500 mb-8">Location: {{ $resolution->location }}</p>

        @if($resolution->programming_iow_path)
            <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-xl flex items-center justify-between">
                <span class="text-sm font-bold text-blue-800"><i class="fa-solid fa-file-excel mr-2"></i> File already
                    exists!</span>
                <a href="{{ asset('storage/' . $resolution->programming_iow_path) }}" download
                    class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded font-bold hover:bg-blue-700">Download Current</a>
            </div>
            <p class="text-xs text-rose-500 font-bold mb-2 uppercase tracking-wider">Uploading a new file will replace the
                current one.</p>
        @endif

        <form action="{{ route('programming.store', $resolution->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label
                class="flex flex-col items-center justify-center w-full h-40 border-2 border-dashed border-zinc-300 rounded-xl cursor-pointer bg-zinc-50 hover:border-emerald-500 hover:bg-emerald-50 transition group mb-6">
                <div class="flex flex-col items-center justify-center pt-5 pb-6">
                    <i
                        class="fa-solid fa-file-excel text-4xl text-zinc-400 group-hover:text-emerald-500 mb-3 transition"></i>
                    <p class="text-sm font-semibold text-zinc-700 group-hover:text-emerald-700" id="filename">Click to
                        Select Items of Work (Excel/Doc/PDF)</p>
                </div>
                <input type="file" name="iow_file" class="hidden" required
                    onchange="document.getElementById('filename').innerText = this.files[0].name; document.getElementById('filename').classList.add('text-emerald-600')">
            </label>

            <button type="submit"
                class="w-full bg-zinc-800 hover:bg-zinc-900 text-white font-bold py-4 rounded-xl shadow-md transition text-lg flex justify-center items-center gap-2">
                <i class="fa-solid fa-cloud-arrow-up"></i> Upload to System
            </button>
        </form>
    </div>
@endsection