<!-- header Start -->
@extends('api.layout.app')
@section('content')


<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb my-2">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Counter Booking</li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle}}</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')
        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle}}</h5>
            </div>
            <!-- <div class="col-md-6 d-flex justify-content-end gap-2">
                <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                    Back
                </a>
            </div> -->
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <!-- <pre>{{ print_r($productEdit, true) }}</pre> -->

        <div class="card first-card">
            <form id="productForm" enctype="multipart/form-data" data-id="{{ $productEdit['id'] ?? '' }}">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="container-design">
                            <div class="card">
                                <!-- Product Main Info -->
                                <input type="hidden" name="company_id" id="company_id" value="{{$company_id}}">
                                <input type="hidden" name="id" id="id" value="{{ $productEdit['id'] ?? '' }}">
                                <div class="row p-2 my-2">
                                    <label for="product_name" class="col-md-2 col-lg-2 col-sm-3 col-form-label fontweight">Product Name*</label>
                                    <div class="col-md-2 col-lg-2 col-sm-3 mb-3">
                                        <input type="text" name="product_name" class="form-control input-design"
                                            id="product_name" placeholder="Product Name"
                                            value="{{ $productEdit['product_name'] ?? '' }}" required>
                                    </div>
                                    <label for="product_price" class="col-md-2 col-sm-3 col-lg-2 col-form-label fontweight">Selling Price*</label>
                                    <div class="col-md-2 col-sm-3 col-lg-2">
                                        <input type="text" name="product_price"
                                            class="form-control input-design validate-numeric" id="product_price"
                                            placeholder="Product Price"
                                            value="{{ $productEdit['product_price'] ?? '' }}" required>
                                    </div>
                                </div>

                                <!-- Table Structure -->
                                <div class="table-responsive px-3">
                                    <table class="table table-bordered text-center align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Material Name</th>
                                                <th>Purchase Price</th>
                                                <th>Qty</th>
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="productRowsContainer">
                                            @if(!empty($productEdit['product_details']))
                                            @foreach($productEdit['product_details'] as $detail)
                                            <tr class="product-row">
                                                <td>
                                                    <select class="form-control input-design service"
                                                        name="material_name[]" required onchange="updatePrice(this)">
                                                        <option value="" disabled>Select Material</option>
                                                        @foreach($materialData as $material)
                                                        <option value="{{ $material['id'] }}"
                                                            data-price="{{ $material['price'] ?? '' }}"
                                                            {{ $detail['material_name'] == $material['id'] ? 'selected' : '' }}>
                                                            {{ $material['material_name'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="rate[]" class="form-control price text-end validate-numeric"
                                                        value="{{ $detail['material_price'] ?? '' }}" placeholder="Price" readonly>
                                                </td>
                                                <td>
                                                    <input type="text" name="quantity[]" class="form-control qty validate-numeric"
                                                        value="{{ $detail['quantity'] ?? '' }}" placeholder="Qty">
                                                </td>
                                                <td>
                                                    <input type="number" name="total[]" class="form-control total"
                                                        value="{{ $detail['grand_total'] ?? '' }}" placeholder="Total" readonly>
                                                </td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm removeRow me-1">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-success btn-sm addRow">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endforeach
                                            @else
                                            <!-- Blank row for new product -->
                                            <tr class="product-row">
                                                <td>
                                                    <select class="form-control input-design service"
                                                        name="material_name[]" required onchange="updatePrice(this)">
                                                        <option value="" disabled selected>Select Material</option>
                                                        @foreach($materialData as $material)
                                                        <option value="{{ $material['id'] }}"
                                                            data-price="{{ $material['price'] ?? '' }}">
                                                            {{ $material['material_name'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td><input type="text" name="rate[]" class="form-control price text-end validate-numeric" placeholder="Price" readonly></td>
                                                <td><input type="text" name="quantity[]" class="form-control qty validate-numeric" placeholder="Qty"></td>
                                                <td><input type="number" name="total[]" class="form-control total" placeholder="Total" readonly></td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm removeRow d-none me-1">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                    <button type="button" class="btn btn-success btn-sm addRow">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                            @endif
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong></td>
                                                <td colspan="2">
                                                    <input type="number" name="grand_total" class="form-control"
                                                        value="{{ $productEdit['grand_total'] ?? '' }}" placeholder="Grand Total" readonly>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center justify-content-center">
                    <button type="button" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm btn-style">
                        {{ isset($productEdit['id']) ? 'Update' : 'Save' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="content">
    <div class="card ">
        <div class="card-body ">
            <div class="card card border-0 shadow p-0  bg-body-tertiary">
                <div class="card-body p-0">
                    <div class="card table-responsive">
                        <!-- 🔽 Add the loader here -->
                        <div id="tableLoader" class="text-center my-3" style="display: none;">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                        <table class="table table-bordered table-hover responsive">
                            <thead class="thead-red">
                                <tr>
                                    <th scope="col">Action</th>
                                    <th scope="col">SN</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Selling Price</th>
                                    <th scope="col">Material Name</th>
                                    <th scope="col">Purchase Price (Per Piece)</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Grand Total</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($productData as $pIndex => $product)
                                @php
                                $rowCount = $product->productDetails->count();
                                @endphp

                                @foreach ($product->productDetails as $mIndex => $detail)
                                <tr>
                                    {{-- First row only: Action, SN, Product Info --}}
                                    @if ($mIndex === 0)
                                    <td class="text-center align-middle" rowspan="{{ $rowCount }}">
                                        <div class="d-flex justify-content-center align-items-center">
                                            <a href="#" class="table-edit-option me-2 edit-option"
                                                data-id="{{ $product->id }}"
                                                data-url="{{ route('api.counterBooking.productEdit', ['id' => $product->id]) }}"
                                                title="Edit">
                                                <i class="fa fa-edit text-warning"></i>
                                            </a>
                                        </div>
                                    </td>
                                    <td rowspan="{{ $rowCount }}">{{ $loop->parent->iteration }}</td>
                                    <td rowspan="{{ $rowCount }}">{{ $product->product_name }}</td>
                                    <td rowspan="{{ $rowCount }}">{{ $product->product_price }}</td>
                                    @endif

                                    {{-- Material details --}}
                                    <td>{{ $detail->materialName->material_name ?? '-' }}</td>
                                    <td>{{ $detail->material_price }}</td>
                                    <td>{{ $detail->quantity }}</td>

                                    {{-- First row only: Grand Total & Status --}}
                                    @if ($mIndex === 0)
                                    <td rowspan="{{ $rowCount }}">{{ $product->grand_total }}</td>
                                    <td rowspan="{{ $rowCount }}">
                                        {{ $product->status == 1 ? 'Active' : 'Inactive' }}
                                    </td>
                                    @endif
                                </tr>
                                @endforeach
                                @endforeach
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('productRowsContainer');
        const grandTotalInput = document.querySelector('input[name="grand_total"]');

        function addRow() {
            const firstRow = container.querySelector('.product-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach(input => input.value = '');
            const select = newRow.querySelector('select');
            if (select) select.value = '';

            container.appendChild(newRow);
            updateButtons();
        }

        function calculateGrandTotal() {
            let grandTotal = 0;
            container.querySelectorAll('.total').forEach(input => {
                grandTotal += parseFloat(input.value) || 0;
            });
            grandTotalInput.value = grandTotal.toFixed(2);
        }

        function updateButtons() {
            const rows = container.querySelectorAll('.product-row');

            rows.forEach(row => {
                const removeBtn = row.querySelector('.removeRow');
                const addBtn = row.querySelector('.addRow');
                const price = row.querySelector('.price');
                const qty = row.querySelector('.qty');
                const total = row.querySelector('.total');

                if (removeBtn) {
                    removeBtn.classList.toggle('d-none', rows.length <= 1);
                    removeBtn.onclick = () => {
                        if (rows.length > 1) {
                            row.remove();
                            updateButtons();
                            calculateGrandTotal();
                        }
                    };
                }

                if (addBtn) addBtn.onclick = () => addRow();

                const recalc = () => {
                    const p = parseFloat(price.value) || 0;
                    const q = parseFloat(qty.value) || 0;
                    total.value = (p * q).toFixed(2);
                    calculateGrandTotal();
                };

                price.oninput = recalc;
                qty.oninput = recalc;
            });

            calculateGrandTotal();
        }

        updateButtons();
    });

    function updatePrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || '';
        const priceInput = selectElement.closest('tr').querySelector('input.price');
        if (priceInput) priceInput.value = price;
    }
</script>

<script>
    document.getElementById('productForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);

        const productId = form.dataset.id ?? "";
        const isUpdate = !!productId;

        if (isUpdate) {
            formData.append('_method', 'PUT');
        }

        const apiUrl = isUpdate ?
            `${API_BASE_URL}/productUpdate/${productId}` :
            `${API_BASE_URL}/productStore`;

        const confirmation = await Swal.fire({
            title: 'Confirm Product',
            html: isUpdate ? 'Update Product?' : 'Create Product?',
            icon: 'question',
            showCancelButton: true
        });

        if (!confirmation.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const response = await fetch(apiUrl, {
                method: "POST",
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                Swal.fire({
                    title: 'Success',
                    text: result.message,
                    icon: 'success',
                    timer: 1500
                }).then(() => {
                    location.reload();
                });
            } else if (response.status === 422) {
                Swal.fire({
                    title: 'Validation Error',
                    text: result.message,
                    icon: 'error',
                    timer: 1500
                });
            } else {
                Swal.fire({
                    title: 'Error',
                    text: result.message,
                    icon: 'error',
                    timer: 1500
                });
            }
        } catch (error) {
            Swal.fire({
                title: 'Error',
                text: error.message,
                icon: 'error',
                timer: 1500
            });
        }
    });
</script>

<script>
    $(document).on('click', '.edit-option', async function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');
        const confirm = await Swal.fire({
            title: 'Edit Confirmation',
            text: `Do you want to edit this record (ID: ${id})?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Edit',
            cancelButtonText: 'Cancel'
        });

        if (confirm.isConfirmed) {
            window.location.href = url;
        }
    });
</script>

@endsection