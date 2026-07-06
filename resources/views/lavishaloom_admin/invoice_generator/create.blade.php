@extends('lavishaloom_admin.layouts.app')

@section('content')

<div class="container mt-4">
    <h3>Invoice Generator (GST Inclusive)</h3>

    <form method="POST" action="{{ route('lavishaloom_admin.invoice.generator.store') }}">
        @csrf

        {{-- ================= CUSTOMER DETAILS ================= --}}
        <div class="card p-3 mb-3">
            <h5>Customer Details</h5>

            <input type="text" name="customer_name"
                   class="form-control mb-2"
                   placeholder="Customer Name"
                   required>

            <textarea name="customer_address"
                      class="form-control mb-2"
                      placeholder="Address"
                      required></textarea>

            <input type="text"
                   name="customer_phone"
                   class="form-control mb-2"
                   placeholder="Phone">

            {{-- 🔥 NEW STATE DROPDOWN --}}
            <select name="customer_state"
                    class="form-control"
                    required>
                <option value="">Select State</option>

                <option value="Punjab">Punjab</option>
                <option value="Haryana">Haryana</option>
                <option value="Delhi">Delhi</option>
                <option value="Himachal Pradesh">Himachal Pradesh</option>
                <option value="Uttar Pradesh">Uttar Pradesh</option>
                <option value="Rajasthan">Rajasthan</option>
                <option value="Gujarat">Gujarat</option>
                <option value="Maharashtra">Maharashtra</option>
                <option value="Karnataka">Karnataka</option>
                <option value="Tamil Nadu">Tamil Nadu</option>
                <option value="Kerala">Kerala</option>
                <option value="Bihar">Bihar</option>
                <option value="West Bengal">West Bengal</option>
                <option value="Madhya Pradesh">Madhya Pradesh</option>
                <option value="Uttarakhand">Uttarakhand</option>
                <option value="Chandigarh">Chandigarh</option>

            </select>
        </div>

        {{-- ================= INVOICE ITEMS ================= --}}
        <div class="card p-3">
            <h5>Invoice Items</h5>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>HSN</th>
                        <th>GST %</th>
                        <th>Price (Inclusive)</th>
                        <th>GST Amt</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody id="itemsBody"></tbody>
            </table>

            <button type="button"
                    class="btn btn-secondary"
                    onclick="addRow()">Add Item</button>
        </div>

        <div class="text-end mt-3">
            <button type="submit"
                    class="btn btn-primary">
                Generate Invoice
            </button>
        </div>
    </form>
</div>


{{-- ================= JAVASCRIPT ================= --}}
<script>
let rowCount = 0;
let categories = @json($categories);

function addRow() {

    let row = `
    <tr>
        <td>
            <select name="items[${rowCount}][category_name]"
                    class="form-control"
                    onchange="updateCategory(this)">
                <option value="">Select</option>
                ${categories.map(cat =>
                    `<option value="${cat.name}"
                        data-hsn="${cat.hsn_code}"
                        data-gst="${cat.gst_percentage}">
                        ${cat.name}
                    </option>`
                ).join('')}
            </select>
        </td>

        <td>
            <input type="text"
                   name="items[${rowCount}][hsn_code]"
                   class="form-control hsn"
                   readonly>
        </td>

        <td>
            <input type="text"
                   name="items[${rowCount}][gst_percentage]"
                   class="form-control gst"
                   readonly>
        </td>

        <td>
            <input type="number"
                   step="0.01"
                   name="items[${rowCount}][price]"
                   class="form-control price"
                   oninput="calculateRow(this)"
                   required>
        </td>

        <td>
            <input type="text"
                   class="form-control gstAmount"
                   readonly>
        </td>

        <td>
            <input type="text"
                   class="form-control total"
                   readonly>
        </td>

        <td>
            <button type="button"
                    class="btn btn-danger btn-sm"
                    onclick="this.closest('tr').remove()">X</button>
        </td>
    </tr>`;

    document.getElementById('itemsBody')
            .insertAdjacentHTML('beforeend', row);

    rowCount++;
}

function updateCategory(select) {

    let opt = select.options[select.selectedIndex];
    let row = select.closest('tr');

    row.querySelector('.hsn').value = opt.dataset.hsn;
    row.querySelector('.gst').value = opt.dataset.gst;
}

function calculateRow(input) {

    let row = input.closest('tr');

    let price = parseFloat(row.querySelector('.price').value) || 0;
    let gstPercent = parseFloat(row.querySelector('.gst').value) || 0;

    let gstAmount = 0;

    if (gstPercent > 0) {
        gstAmount = (price * gstPercent) / (100 + gstPercent);
    }

    row.querySelector('.gstAmount').value = gstAmount.toFixed(2);
    row.querySelector('.total').value = price.toFixed(2);
}

addRow();
</script>

@endsection