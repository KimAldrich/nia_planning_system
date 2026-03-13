@extends('layouts.app')
@section('title', 'Encode Final Statement')

@section('content')

    <datalist id="item-dictionary">
        @foreach($suggestions as $suggest)
            <option value="{{ $suggest->description }}" data-unit="{{ $suggest->unit }}"></option>
        @endforeach
    </datalist>

    <div class="bg-white rounded-2xl shadow-sm border border-zinc-200 p-6 mb-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-zinc-800">Final Statement: {{ $resolution->irrigators_association }}</h3>
            <a href="{{ route('pcr.print', $resolution->id) }}" target="_blank"
                class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition">
                <i class="fa-solid fa-print"></i> Print Excel Format
            </a>
        </div>

        <form action="{{ route('pcr.store', $resolution->id) }}" method="POST">
            @csrf

            <div class="overflow-x-auto border border-zinc-200 rounded-xl mb-6">
                <table class="w-full text-left border-collapse" id="pcr-table">
                    <thead>
                        <tr class="bg-zinc-100 text-xs font-bold text-zinc-600 uppercase tracking-wider">
                            <th class="p-3 border-r border-zinc-200 w-16 text-center">No.</th>
                            <th class="p-3 border-r border-zinc-200">Item of Work (Type to search)</th>
                            <th class="p-3 border-r border-zinc-200 w-24">Unit</th>
                            <th class="p-3 border-r border-zinc-200 w-32">Quantity</th>
                            <th class="p-3 border-r border-zinc-200 w-40">Unit Cost</th>
                            <th class="p-3 border-r border-zinc-200 w-40">Total Amount</th>
                            <th class="p-3 w-12 text-center"><i class="fa-solid fa-trash text-zinc-400"></i></th>
                        </tr>
                    </thead>
                    <tbody id="pcr-body">
                    </tbody>
                    <tfoot>
                        <tr class="bg-zinc-50">
                            <td colspan="7" class="p-3">
                                <button type="button" onclick="addRow()"
                                    class="text-blue-600 font-bold text-sm hover:text-blue-800 transition flex items-center gap-2">
                                    <i class="fa-solid fa-plus-circle"></i> Add Item of Work
                                </button>
                            </td>
                        </tr>
                        <tr class="bg-zinc-800 text-white font-bold">
                            <td colspan="5" class="p-4 text-right uppercase text-sm">Grand Total</td>
                            <td colspan="2" class="p-4 text-lg" id="grand-total">₱ 0.00</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-4 rounded-xl shadow-md transition text-lg flex justify-center items-center gap-2">
                <i class="fa-solid fa-floppy-disk"></i> Save Final Statement
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        let rowIdx = 0;

        // Load existing items if editing, or 1 empty row if new
        const savedItems = @json($saved_items);
        if (savedItems.length > 0) {
            savedItems.forEach(item => addRow(item));
        } else {
            addRow();
        }

        function addRow(data = {}) {
            const itemNo = data.item_no || '';
            const desc = data.description || '';
            const unit = data.unit || '';
            const qty = data.quantity || '';
            const cost = data.unit_cost || '';
            const total = data.total_amount || '0.00';

            const tr = document.createElement('tr');
            tr.className = "border-t border-zinc-200 hover:bg-zinc-50 transition";
            tr.id = `row-${rowIdx}`;

            tr.innerHTML = `
                <td class="p-2 border-r border-zinc-200"><input type="text" name="items[${rowIdx}][item_no]" value="${itemNo}" class="w-full text-center outline-none bg-transparent"></td>

                <td class="p-2 border-r border-zinc-200">
                    <input type="text" name="items[${rowIdx}][description]" list="item-dictionary" value="${desc}" onchange="autoFillUnit(this, ${rowIdx})" class="w-full outline-none bg-transparent font-medium" placeholder="Search or type new item...">
                </td>

                <td class="p-2 border-r border-zinc-200"><input type="text" name="items[${rowIdx}][unit]" id="unit-${rowIdx}" value="${unit}" class="w-full text-center outline-none bg-transparent"></td>

                <td class="p-2 border-r border-zinc-200"><input type="number" step="0.01" name="items[${rowIdx}][quantity]" id="qty-${rowIdx}" value="${qty}" onkeyup="calcRow(${rowIdx})" class="w-full outline-none bg-transparent text-right"></td>

                <td class="p-2 border-r border-zinc-200"><input type="number" step="0.01" name="items[${rowIdx}][unit_cost]" id="cost-${rowIdx}" value="${cost}" onkeyup="calcRow(${rowIdx})" class="w-full outline-none bg-transparent text-right"></td>

                <td class="p-2 border-r border-zinc-200 font-bold text-right text-zinc-700" id="total-${rowIdx}">${parseFloat(total).toLocaleString('en-PH', { minimumFractionDigits: 2 })}</td>

                <td class="p-2 text-center">
                    <button type="button" onclick="document.getElementById('row-${rowIdx}').remove(); calcGrandTotal();" class="text-rose-400 hover:text-rose-600"><i class="fa-solid fa-xmark"></i></button>
                </td>
            `;

            document.getElementById('pcr-body').appendChild(tr);
            rowIdx++;
            calcGrandTotal();
        }

        // Auto-fill the Unit column when they select a suggestion
        function autoFillUnit(input, idx) {
            const list = document.getElementById('item-dictionary');
            for (let option of list.options) {
                if (option.value.toUpperCase() === input.value.toUpperCase()) {
                    document.getElementById(`unit-${idx}`).value = option.getAttribute('data-unit');
                    break;
                }
            }
        }

        // Math functions
        function calcRow(idx) {
            let qty = parseFloat(document.getElementById(`qty-${idx}`).value) || 0;
            let cost = parseFloat(document.getElementById(`cost-${idx}`).value) || 0;
            let total = qty * cost;
            document.getElementById(`total-${idx}`).innerText = total.toLocaleString('en-PH', { minimumFractionDigits: 2 });
            calcGrandTotal();
        }

        function calcGrandTotal() {
            let grandTotal = 0;
            for (let i = 0; i < rowIdx; i++) {
                let el = document.getElementById(`total-${i}`);
                if (el) {
                    grandTotal += parseFloat(el.innerText.replace(/,/g, '')) || 0;
                }
            }
            document.getElementById('grand-total').innerText = '₱ ' + grandTotal.toLocaleString('en-PH', { minimumFractionDigits: 2 });
        }
    </script>
@endpush