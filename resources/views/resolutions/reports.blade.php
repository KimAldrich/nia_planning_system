@extends('layouts.app')
@section('title', 'Submit Reports | FS Team')
@section('header_title', 'Feasibility Study Team')

@section('content')
    <div class="border-b border-zinc-200 mb-8">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('resolutions.create') }}"
                class="border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                <span
                    class="bg-zinc-100 text-zinc-500 w-5 h-5 rounded flex items-center justify-center text-[10px]">1</span>
                Encode Profile
            </a>
            <a href="{{ route('resolutions.index') }}"
                class="border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2">
                <span
                    class="bg-zinc-100 text-zinc-500 w-5 h-5 rounded flex items-center justify-center text-[10px]">2</span>
                Printing & Tracking
            </a>
            <a href="{{ route('resolutions.reports') }}"
                class="border-blue-600 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm flex items-center gap-2">
                <span
                    class="bg-blue-100 text-blue-700 w-5 h-5 rounded flex items-center justify-center text-[10px]">3</span>
                Submit BTOR & PIR
            </a>
        </nav>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 rounded-xl px-6 py-4 mb-6 text-rose-800 text-sm font-bold">
            <i class="fa-solid fa-triangle-exclamation"></i> Please ensure both files are attached.
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-blue-200 p-8">
        <h3 class="text-lg font-bold text-blue-900 mb-6"><i class="fa-solid fa-cloud-arrow-up mr-2"></i> Attach Field
            Reports & Submit</h3>

        <form action="{{ route('resolutions.store_reports') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-6 max-w-2xl">
            @csrf

            <div>
                <label class="field-label">Select Project</label>
                <div class="select-wrapper">
                    <select name="resolution_id" class="styled-input appearance-none border-zinc-300" required>
                        <option value="" disabled selected>-- Choose Encoded Project --</option>
                        @foreach($pending_reports as $res)
                            <option value="{{ $res->id }}">{{ $res->irrigators_association }} ({{ $res->location }})</option>
                        @endforeach
                    </select>
                    <i class="fa-solid fa-chevron-down select-arrow text-sm"></i>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="field-label">Back to Office Report (BTOR)</label>
                    <input type="file" name="fs_btor"
                        class="w-full border border-zinc-200 rounded-xl p-2 bg-zinc-50 text-sm" required>
                </div>
                <div>
                    <label class="field-label">Project ID Report (PIR)</label>
                    <input type="file" name="fs_pir" class="w-full border border-zinc-200 rounded-xl p-2 bg-zinc-50 text-sm"
                        required>
                </div>
            </div>

            <div class="pt-4">
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition-all">
                    Submit to R&P WSIS Team <i class="fa-solid fa-paper-plane ml-2"></i>
                </button>
            </div>
        </form>
    </div>
@endsection