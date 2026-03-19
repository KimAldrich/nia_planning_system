@extends('layouts.app')
@section('title', 'Verify Field Reports')
@section('header_title', 'Verify BTOR & PIR')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 p-6">
                <h3 class="text-lg font-bold text-zinc-800 mb-4">Uploaded Field Reports</h3>
                <div class="grid grid-cols-2 gap-4">
                    <a href="{{ asset('storage/app/public/' . $resolution->fs_btor_path) }}" target="_blank"
                        class="bg-blue-50 text-blue-700 p-4 rounded-xl border border-blue-100 font-bold flex items-center justify-center gap-2"><i
                            class="fa-solid fa-file-pdf"></i> View BTOR</a>
                    <a href="{{ asset('storage/' . $resolution->fs_pir_path) }}" target="_blank"
                        class="bg-blue-50 text-blue-700 p-4 rounded-xl border border-blue-100 font-bold flex items-center justify-center gap-2"><i
                            class="fa-solid fa-file-pdf"></i> View PIR</a>
                </div>
            </div>
        </div>

        <div class="xl:col-span-1 bg-white rounded-2xl shadow-sm border border-emerald-200 p-6">
            <form action="{{ route('rp_wsis.process_reports', $resolution->id) }}" method="POST">
                @csrf
                <label class="block text-xs font-bold text-zinc-600 uppercase mb-2">Report Feedback</label>
                <textarea name="rp_report_comments" rows="4"
                    class="w-full p-3 bg-zinc-50 border border-zinc-200 rounded-xl mb-6"
                    placeholder="Enter revisions needed..."></textarea>
Z
                <button type="submit" name="action" value="approve"
                    class="w-full bg-emerald-600 text-white font-bold py-3 rounded-xl mb-3">Approve & Forward to
                    R.O.W.</button>Z
                <button type="submit" name="action" value="revise"
                    class="w-full bg-white border-2 border-rose-200 text-rose-600 font-bold py-3 rounded-xl">Reject & Return
                    to FS</button>
            </form>
        </div>Z
    </div>
@endsection