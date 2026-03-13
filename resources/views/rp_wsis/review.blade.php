@extends('layouts.app')

@section('title', 'Review Reports | R&P WSIS')
@section('header_title', 'Verify Field Reports')
@section('header_subtitle', 'Review the BTOR and PIR submitted by the Feasibility Team.')

@section('content')

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <div class="xl:col-span-2 space-y-6 animate-fade-up">
            <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden">
                <div class="p-6 border-b border-zinc-100 bg-zinc-50/50 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-zinc-800"><i class="fa-solid fa-list-check text-blue-500 mr-2"></i>
                        Project Details</h3>
                </div>

                <div class="p-6 grid grid-cols-2 gap-y-6 gap-x-8">
                    <div>
                        <p class="text-xs font-bold text-zinc-400 uppercase mb-1">Irrigator's Association</p>
                        <p class="font-semibold text-zinc-800">{{ $resolution->irrigators_association }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-zinc-400 uppercase mb-1">Project Category</p>
                        <p class="font-semibold text-zinc-800">{{ $resolution->category }}</p>
                    </div>
                    <div class="col-span-2 border-t border-zinc-100 pt-6">
                        <p class="text-xs font-bold text-zinc-600 uppercase mb-4"><i class="fa-solid fa-paperclip mr-1"></i>
                            Attached Field Reports</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            @if($resolution->fs_btor_path)
                                <a href="{{ asset('storage/' . $resolution->fs_btor_path) }}" target="_blank"
                                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 p-5 rounded-xl border border-blue-200 font-bold flex flex-col items-center justify-center gap-2 transition text-center group">
                                    <i
                                        class="fa-solid fa-file-pdf text-3xl text-rose-500 group-hover:scale-110 transition-transform"></i>
                                    <span>Read BTOR</span>
                                </a>
                            @else
                                <div
                                    class="bg-zinc-50 text-zinc-400 p-5 rounded-xl border border-zinc-200 flex flex-col items-center justify-center gap-2 text-center">
                                    <i class="fa-solid fa-file-circle-xmark text-3xl"></i>
                                    <span>No BTOR Attached</span>
                                </div>
                            @endif

                            @if($resolution->fs_pir_path)
                                <a href="{{ asset('storage/' . $resolution->fs_pir_path) }}" target="_blank"
                                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 p-5 rounded-xl border border-blue-200 font-bold flex flex-col items-center justify-center gap-2 transition text-center group">
                                    <i
                                        class="fa-solid fa-file-pdf text-3xl text-rose-500 group-hover:scale-110 transition-transform"></i>
                                    <span>Read PIR</span>
                                </a>
                            @else
                                <div
                                    class="bg-zinc-50 text-zinc-400 p-5 rounded-xl border border-zinc-200 flex flex-col items-center justify-center gap-2 text-center">
                                    <i class="fa-solid fa-file-circle-xmark text-3xl"></i>
                                    <span>No PIR Attached</span>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="xl:col-span-1">
            <div
                class="bg-white rounded-2xl shadow-sm border border-emerald-200 overflow-hidden sticky top-24 animate-fade-up delay-100">
                <div class="p-6 border-b border-emerald-100 bg-emerald-50/50">
                    <h3 class="text-lg font-bold text-emerald-900"><i class="fa-solid fa-clipboard-check mr-2"></i>
                        Verification Panel</h3>
                </div>

                <form action="{{ route('rp_wsis.process', $resolution->id) }}" method="POST" enctype="multipart/form-data"
                    class="p-6 flex flex-col gap-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-zinc-600 uppercase mb-2">Suggestions & Remarks</label>
                        <textarea name="rp_comments" rows="5"
                            class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-50 outline-none transition resize-none"
                            placeholder="Enter findings based on the BTOR and PIR...">{{ old('rp_comments', $resolution->rp_comments) }}</textarea>
                        <p class="text-[10px] text-zinc-400 mt-1">*Required if returning to FS team for revisions.</p>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-600 uppercase mb-2">Attach Clearances
                            (Optional)</label>
                        <label
                            class="flex flex-col items-center justify-center w-full h-20 border-2 border-dashed border-zinc-300 rounded-xl cursor-pointer bg-zinc-50 hover:border-emerald-500 hover:bg-emerald-50 transition group">
                            <div class="flex flex-col items-center justify-center pt-2 pb-2">
                                <i
                                    class="fa-solid fa-file-arrow-up text-lg text-zinc-400 group-hover:text-emerald-500 mb-1 transition"></i>
                                <p class="text-[11px] font-semibold text-zinc-600 group-hover:text-emerald-700"
                                    id="filename">Upload Documents</p>
                            </div>
                            <input type="file" name="rp_permits" class="hidden"
                                onchange="document.getElementById('filename').innerText = this.files[0].name; document.getElementById('filename').classList.add('text-emerald-600')">
                        </label>
                    </div>

                    <div class="flex flex-col gap-3 mt-2 border-t border-zinc-100 pt-6">
                        <button type="submit" name="action" value="approve"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 px-4 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-check-double"></i> Verify Reports & Forward
                        </button>

                        <button type="submit" name="action" value="revise"
                            class="w-full bg-white border-2 border-rose-200 hover:bg-rose-50 text-rose-600 font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-rotate-left"></i> Return to FS for Revision
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection