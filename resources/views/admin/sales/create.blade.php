@extends('layouts.admin')
@section('title', 'New Sale')
@section('subtitle', 'Create a new sales transaction')

@section('breadcrumb')
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <a href="{{ route('admin.sales.index') }}" style="color:var(--text-muted);text-decoration:none">Sales</a>
    <i class="fas fa-chevron-right" style="font-size:10px"></i>
    <span style="color:var(--accent)">New Sale</span>
@endsection

@section('topbar-actions')
    <a href="{{ route('admin.sales.index') }}" class="btn-crm-edit">
        <i class="fas fa-arrow-left"></i> Back
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.sales.store') }}">
@csrf
<div class="row g-4">

    {{-- Left column --}}
    <div class="col-md-4">
        <div class="crm-card">
            <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin-bottom:16px">Sale Details</h6>

            <div class="mb-3">
                <label class="crm-label">Client</label>
                <select name="client_id" class="crm-form-control" required>
                    <option value="">Select client...</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">
                            {{ $client->user->name }} {{ $client->company ? '('.$client->company.')' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('client_id')<div style="color:var(--accent2);font-size:12px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
                <label class="crm-label">Status</label>
                <select name="status" class="crm-form-control">
                    <option value="pending">Pending</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="crm-label">Notes</label>
                <textarea name="notes" class="crm-form-control" rows="3"
                          placeholder="Optional notes..."></textarea>
            </div>
        </div>

        {{-- Total card --}}
        <div class="crm-card" style="margin-top:16px">
            <div style="color:var(--text-muted);font-size:12px;margin-bottom:8px">TOTAL AMOUNT</div>
            <div id="total-display" style="font-family:'Syne',sans-serif;font-size:36px;font-weight:800;color:var(--accent)">
                0.00 MAD
            </div>
            <div style="color:var(--text-muted);font-size:12px;margin-top:4px" id="items-count">0 items</div>

            <button type="submit" class="btn-crm-primary" style="width:100%;justify-content:center;margin-top:20px;padding:12px">
                <i class="fas fa-check"></i> Confirm Sale
            </button>
        </div>
    </div>

    {{-- Right column - Products --}}
    <div class="col-md-8">
        <div class="crm-card">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                <h6 style="font-family:'Syne',sans-serif;font-weight:700;margin:0">Products</h6>
                <button type="button" onclick="addRow()" class="btn-crm-primary" style="font-size:12px;padding:7px 14px">
                    <i class="fas fa-plus"></i> Add Product
                </button>
            </div>

            <table class="crm-table" id="products-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="products-body">
                    {{-- rows added by JS --}}
                </tbody>
            </table>

            <div id="empty-msg" style="text-align:center;padding:40px;color:var(--text-muted)">
                <i class="fas fa-box" style="font-size:28px;opacity:0.3;margin-bottom:8px;display:block"></i>
                Click "Add Product" to start adding items
            </div>
        </div>
    </div>

</div>
</form>

{{-- Product data for JS --}}
<script>
const products = @json($products);
let rowIndex = 0;

function addRow() {
    document.getElementById('empty-msg').style.display = 'none';

    const tbody = document.getElementById('products-body');

    // Get unique categories from products
    const categories = [...new Map(products.map(p => [p.category_id, p.category])).entries()]
        .map(([id, cat]) => `<option value="${id}">${cat ? cat.name : 'Uncategorized'}</option>`)
        .join('');

    const row = document.createElement('tr');
    row.id = `row-${rowIndex}`;
    row.innerHTML = `
        <td>
            <select class="crm-form-control category-select"
                    onchange="filterProducts(${rowIndex}, this.value)"
                    style="min-width:140px;margin-bottom:6px">
                <option value="">All categories</option>
                ${categories}
            </select>
            <select name="products[${rowIndex}][id]" class="crm-form-control product-select"
                    onchange="updateRow(${rowIndex})" style="min-width:140px" required>
                <option value="">Select product...</option>
                ${products.map(p => `<option value="${p.id}" data-price="${p.price}" data-category="${p.category_id}">${p.name}</option>`).join('')}
            </select>
        </td>
        <td>
            <span id="price-${rowIndex}" style="color:var(--text-muted)">—</span>
        </td>
        <td>
            <input type="number" name="products[${rowIndex}][quantity]"
                   id="qty-${rowIndex}" class="crm-form-control"
                   value="1" min="1" style="width:80px"
                   onchange="updateRow(${rowIndex})" required>
        </td>
        <td>
            <span id="subtotal-${rowIndex}" style="font-weight:700;color:var(--accent)">0.00 MAD</span>
        </td>
        <td>
            <button type="button" onclick="removeRow(${rowIndex})" class="btn-crm-danger">
                <i class="fas fa-times"></i>
            </button>
        </td>
    `;
    tbody.appendChild(row);
    rowIndex++;
    updateTotal();
}

function filterProducts(index, categoryId) {
    const select = document.querySelector(`select[name="products[${index}][id]"]`);
    select.innerHTML = '<option value="">Select product...</option>';

    const filtered = categoryId
        ? products.filter(p => p.category_id == categoryId)
        : products;

    filtered.forEach(p => {
        const opt = document.createElement('option');
        opt.value        = p.id;
        opt.dataset.price    = p.price;
        opt.dataset.category = p.category_id;
        opt.textContent  = p.name;
        select.appendChild(opt);
    });

    // Reset row price/subtotal
    document.getElementById(`price-${index}`).textContent    = '—';
    document.getElementById(`subtotal-${index}`).textContent = '0.00 MAD';
    updateTotal();
}

function updateRow(index) {
    const select = document.querySelector(`select[name="products[${index}][id]"]`);
    const qty    = document.getElementById(`qty-${index}`);
    const option = select.options[select.selectedIndex];

    if (!option.value) return;

    const price    = parseFloat(option.dataset.price);
    const quantity = parseInt(qty.value) || 1;
    const subtotal = price * quantity;

    document.getElementById(`price-${index}`).textContent =
        price.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MAD';
    document.getElementById(`subtotal-${index}`).textContent =
        subtotal.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MAD';
        
    updateTotal();
}

function removeRow(index) {
    document.getElementById(`row-${index}`).remove();
    updateTotal();

    if (document.getElementById('products-body').children.length === 0) {
        document.getElementById('empty-msg').style.display = 'block';
    }
}

function updateTotal() {
    let total = 0;
    let count = 0;

    document.querySelectorAll('[id^="subtotal-"]').forEach(el => {
        const val = parseFloat(el.textContent.replace(/[^0-9.]/g, '')) || 0;
        if (val > 0) { total += val; count++; }
    });

    // Formatted with thousands separator
    document.getElementById('total-display').textContent =
        total.toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' MAD';
    document.getElementById('items-count').textContent =
        count + ' item' + (count !== 1 ? 's' : '');
}
</script>
@endsection