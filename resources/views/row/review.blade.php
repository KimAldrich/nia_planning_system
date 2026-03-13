@extends('layouts.app')

@section('title', 'Process R.O.W. | NIA Encoder')
@section('header_title', 'Right of Way Processing')
@section('header_subtitle', 'Verify land ownership and attach legal clearances.')

@section('content')

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <div class="xl:col-span-2 space-y-6">

            <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 overflow-hidden animate-fade-up">
                <div class="p-4 border-b border-zinc-100 bg-zinc-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-zinc-800"><i
                            class="fa-solid fa-clipboard-list text-zinc-400 mr-2"></i> Step 1: Feasibility Data</h3>
                </div>
                <div class="p-5 grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-zinc-400 uppercase">Irrigator's Association</p>
                        <p class="text-sm font-semibold text-zinc-800">{{ $resolution->irrigators_association }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-zinc-400 uppercase">Location</p>
                        <p class="text-sm font-semibold text-zinc-800">{{ $resolution->location }}</p>
                    </div>
                    <div class="col-span-2">
                        <p class="text-[10px] font-bold text-zinc-400 uppercase">FS Remarks</p>
                        <p class="text-xs text-zinc-700">{{ $resolution->remarks ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-emerald-200 overflow-hidden animate-fade-up delay-100">
                <div class="p-4 border-b border-emerald-100 bg-emerald-50/50 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-emerald-800"><i class="fa-solid fa-droplet mr-2"></i> Step 2: R&P WSIS
                        Clearance</h3>
                    <span class="text-[10px] font-bold text-emerald-600 uppercase">Approved on
                        {{ \Carbon\Carbon::parse($resolution->rp_reviewed_at)->format('M d, Y') }}</span>
                </div>
                <div class="p-5">
                    <p class="text-[10px] font-bold text-zinc-400 uppercase mb-1">R&P Remarks / Conditions</p>
                    <p class="text-sm text-zinc-800 bg-emerald-50/30 p-3 rounded-lg border border-emerald-100">
                        {{ $resolution->rp_comments ?? 'No specific conditions provided by R&P WSIS.' }}
                    </p>

                    @if($resolution->rp_permits_path)
                        <div class="mt-4">
                            <a href="{{ asset('storage/' . $resolution->rp_permits_path) }}" target="_blank"
                                class="inline-flex items-center gap-2 text-xs font-bold text-emerald-700 hover:text-emerald-900 bg-emerald-100 px-3 py-1.5 rounded-lg transition">
                                <i class="fa-solid fa-paperclip"></i> View R&P Attached Permits
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="xl:col-span-1">
            <div
                class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden sticky top-24 animate-fade-up delay-200">
                <div class="p-6 border-b border-amber-100 bg-amber-50/50">
                    <h3 class="text-lg font-bold text-amber-900"><i class="fa-solid fa-route mr-2"></i> R.O.W. Panel</h3>
                </div>

                <form action="{{ route('row.process', $resolution->id) }}" method="POST" enctype="multipart/form-data"
                    class="p-6 flex flex-col gap-6">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-zinc-600 uppercase mb-2">Right of Way Status /
                            Remarks</label>
                        <textarea name="row_comments" rows="4"
                            class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 focus:bg-white focus:ring-4 focus:ring-amber-50 outline-none transition resize-none"
                            placeholder="Enter land ownership status, required deeds, etc...">{{ old('row_comments', $resolution->row_comments) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-zinc-600 uppercase mb-2">Attach Legal Documents
                            (Deeds/Agreements)</label>
                        <label
                            class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-zinc-300 rounded-xl cursor-pointer bg-zinc-50 hover:border-amber-500 hover:bg-amber-50 transition group">
                            <div class="flex flex-col items-center justify-center pt-3 pb-4">
                                <i
                                    class="fa-solid fa-file-contract text-xl text-zinc-400 group-hover:text-amber-500 mb-1 transition"></i>
                                <p class="text-xs font-semibold text-zinc-600 group-hover:text-amber-700" id="filename">
                                    Upload Legal Docs</p>
                            </div>
                            <input type="file" name="row_documents" class="hidden"
                                onchange="document.getElementById('filename').innerText = this.files[0].name; document.getElementById('filename').classList.add('text-amber-600')">
                        </label>
                    </div>

                    <div class="flex flex-col gap-3 mt-2 border-t border-zinc-100 pt-6">
                        <button type="submit" name="action" value="approve"
                            class="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-3 px-4 rounded-xl shadow-md transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-stamp"></i> Clear R.O.W. & Forward
                        </button>

                        <button type="submit" name="action" value="revise"
                            class="w-full bg-white border-2 border-rose-200 hover:bg-rose-50 text-rose-600 font-bold py-3 px-4 rounded-xl transition flex items-center justify-center gap-2">
                            <i class="fa-solid fa-backward-step"></i> Return to R&P (Issue)
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>

@endsection