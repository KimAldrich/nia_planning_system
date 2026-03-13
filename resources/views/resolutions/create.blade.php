@extends('layouts.app')

@section('title', 'Encode Resolution | FS Team')
@section('header_title', 'Feasibility Study Team')
@section('header_subtitle', 'Encode the initial profile of the resolution.')

@section('content')

    <div class="border-b border-zinc-200 mb-8 animate-fade-up">
        <nav class="-mb-px flex space-x-8">
            <a href="{{ route('resolutions.create') }}"
                class="border-blue-600 text-blue-600 whitespace-nowrap py-4 px-1 border-b-2 font-bold text-sm flex items-center gap-2">
                <span
                    class="bg-blue-100 text-blue-700 w-5 h-5 rounded flex items-center justify-center text-[10px]">1</span>
                Encode Profile
            </a>
            <a href="{{ route('resolutions.index') }}"
                class="border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2 transition-colors">
                <span
                    class="bg-zinc-100 text-zinc-500 w-5 h-5 rounded flex items-center justify-center text-[10px]">2</span>
                Printing & Tracking
            </a>
            <a href="{{ route('resolutions.reports') }}"
                class="border-transparent text-zinc-500 hover:text-zinc-700 hover:border-zinc-300 whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm flex items-center gap-2 transition-colors">
                <span
                    class="bg-zinc-100 text-zinc-500 w-5 h-5 rounded flex items-center justify-center text-[10px]">3</span>
                Submit BTOR & PIR
            </a>
        </nav>
    </div>

    <form action="{{ route('resolutions.store') }}" method="POST" class="flex flex-col gap-6">
        @csrf

        <div class="bg-white rounded-2xl shadow-sm border border-zinc-100 overflow-hidden">

            <div class="p-8 lg:p-12 lg:grid lg:grid-cols-4 lg:gap-12 border-b border-zinc-100 animate-fade-up">
                <div class="mb-6 lg:mb-0 lg:col-span-1">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-blue-50 text-blue-600 font-bold text-xs">01</span>
                        <h2 class="text-base font-bold text-zinc-900">Project Profile</h2>
                    </div>
                </div>

                <div class="lg:col-span-3 grid grid-cols-1 md:grid-cols-12 gap-6">
                    <div class="col-span-12 md:col-span-4">
                        <label class="field-label">Category <span class="text-rose-500">*</span></label>
                        <div class="select-wrapper">
                            <select name="category" class="styled-input appearance-none cursor-pointer" required>
                                <option value="" disabled selected>Select...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            <i class="fa-solid fa-chevron-down select-arrow text-sm"></i>
                        </div>
                    </div>

                    <div class="col-span-12 md:col-span-8">
                        <label class="field-label">Irrigator's Association Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="irrigators_association" class="styled-input" required>
                    </div>

                    <div class="col-span-12 md:col-span-4">
                        <label class="field-label">IA President</label>
                        <input type="text" name="ia_president" class="styled-input">
                    </div>

                    <div class="col-span-12 md:col-span-4">
                        <label class="field-label">Municipality <span class="text-rose-500">*</span></label>
                        <div class="select-wrapper">
                            <select id="municipalitySelect" class="styled-input" onchange="fetchBarangays(this.value)"
                                required>
                                <option value="">Loading...</option>
                            </select>
                            <i class="fa-solid fa-map-pin select-arrow text-sm"></i>
                        </div>
                        <input type="hidden" name="municipality_name" id="municipality_name">
                    </div>

                    <div class="col-span-12 md:col-span-4">
                        <label class="field-label">Barangay <span class="text-rose-500">*</span></label>
                        <div class="select-wrapper">
                            <select id="barangaySelect" class="styled-input" disabled required>
                                <option value="">Awaiting Municipality...</option>
                            </select>
                            <i class="fa-solid fa-location-dot select-arrow text-sm"></i>
                        </div>
                        <input type="hidden" name="barangay_name" id="barangay_name">
                    </div>
                </div>
            </div>

            <div class="p-8 lg:p-12 lg:grid lg:grid-cols-4 lg:gap-12 animate-fade-up delay-100">
                <div class="mb-6 lg:mb-0 lg:col-span-1">
                    <div class="flex items-center gap-3">
                        <span
                            class="flex h-7 w-7 items-center justify-center rounded-lg bg-zinc-100 text-zinc-600 font-bold text-xs">02</span>
                        <h2 class="text-base font-bold text-zinc-900">Project Details</h2>
                    </div>
                </div>

                <div class="lg:col-span-3 grid grid-cols-1 gap-8">
                    <div>
                        <label class="field-label">Remarks / Description</label>
                        <textarea name="remarks" class="styled-input h-full min-h-[120px] py-4 resize-none"
                            placeholder="Enter any additional remarks or project description here..."></textarea>
                    </div>

                    <div>
                        <button type="submit"
                            class="w-full h-14 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl shadow-lg transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                            <i class="fa-solid fa-floppy-disk"></i>
                            <span>Save Encoded Resolution</span>
                        </button>
                    </div>
                </div>
            </div>

        </div>
    </form>
@endsection

@push('scripts')
    <script>
        const apiBase = "https://psgc.gitlab.io/api";
        const pangasinanCode = "015500000";

        document.addEventListener("DOMContentLoaded", function () {
            fetch(`${apiBase}/provinces/${pangasinanCode}/cities-municipalities/`)
                .then(response => response.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    const muniSelect = document.getElementById('municipalitySelect');
                    muniSelect.innerHTML = '<option value="">Select Municipality...</option>';
                    data.forEach(muni => {
                        let option = document.createElement('option');
                        option.value = muni.code;
                        option.text = muni.name;
                        option.setAttribute('data-name', muni.name);
                        muniSelect.appendChild(option);
                    });
                });
        });

        function fetchBarangays(muniCode) {
            const barangaySelect = document.getElementById('barangaySelect');
            const muniNameInput = document.getElementById('municipality_name');
            barangaySelect.innerHTML = '<option value="">Loading...</option>';
            barangaySelect.disabled = true;

            if (!muniCode) return;

            const muniSelect = document.getElementById('municipalitySelect');
            muniNameInput.value = muniSelect.options[muniSelect.selectedIndex].getAttribute('data-name');

            fetch(`${apiBase}/cities-municipalities/${muniCode}/barangays/`)
                .then(response => response.json())
                .then(data => {
                    data.sort((a, b) => a.name.localeCompare(b.name));
                    barangaySelect.innerHTML = '<option value="">Select Barangay...</option>';
                    data.forEach(brgy => {
                        let option = document.createElement('option');
                        option.value = brgy.name;
                        option.text = brgy.name;
                        barangaySelect.appendChild(option);
                    });
                    barangaySelect.disabled = false;
                });
        }

        document.getElementById('barangaySelect').addEventListener('change', function () {
            document.getElementById('barangay_name').value = this.value;
        });
    </script>
@endpush