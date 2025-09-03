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

                    <li class="breadcrumb-item" aria-current="page">Master Data</li>
                    <li class="breadcrumb-item" aria-current="page">Lab Service Packages</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')
        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">Create Package</h5>
            </div>
            <div class="col-md-6 d-flex justify-content-end gap-2">
                <a href="{{ route('api.serviceMaster') }}" class="btn btn-primary btn-sm btn-style d-flex align-items-center">
                    Back
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <form id="editingPackages" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-12">
                        <div class="container-design">
                            <div class="card">
                                <!-- Package Dropdown -->
                                <div class="row p-2 my-2">
                                    <div class="d-flex align-items-center">
                                        <label class="col-md-1 form-check-label" for="packageOption">Package</label>
                                        <div class="col-md-2">
                                            <input type="text" name="title" class="form-control input-design" placeholder="Enter Title">
                                        </div>
                                    </div>
                                </div>

                                <!-- Table Structure -->
                                <div class="table-responsive px-3">
                                    <table class="table table-bordered text-center align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="min-width: 150px;">Service</th>
                                                <th style="min-width: 100px;">Price</th>
                                                <th style="min-width: 100px;">Qty</th>
                                                <th style="min-width: 100px;">Total</th>
                                                <th style="min-width: 100px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="serviceRowsContainer">
                                            <tr class="service-row">
                                                <td>
                                                    <select class="form-control input-design service" name="service_name[]" required onchange="updatePrice(this)" style="max-height: 70px; overflow-y: auto;">
                                                        <option value="" disabled selected>Select Service</option>
                                                        @foreach($labServiceData as $labService)
                                                        <option value="{{ $labService['id'] }}" data-price="{{ $labService['charges'] ?? '' }}">
                                                            {{ $labService['name'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>

                                                <td>
                                                    <input type="text" name="rate[]" class="form-control price text-end validate-numeric" placeholder="Price">
                                                </td>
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
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong></td>
                                                <td colspan="2">
                                                    <input type="number" name="grand_total" class="form-control" placeholder="Grand Total" readonly>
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
                    <button type="submit" class="btn btn-primary btn-sm btn-style">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('serviceRowsContainer');
        const grandTotalInput = document.querySelector('input[name="grand_total"]');

        function addRow() {
            const firstRow = container.querySelector('.service-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach(input => {
                if (['text', 'number', 'date'].includes(input.type)) {
                    input.value = '';
                }
            });

            // Optional: clear hidden select too (if present)
            const select = newRow.querySelector('select');
            if (select) select.value = '';

            container.appendChild(newRow);

            // ✅ Important: call updateButtons to rebind all event listeners
            updateButtons();
        }


        function calculateGrandTotal() {
            let grandTotal = 0;
            const totalInputs = container.querySelectorAll('.total');
            totalInputs.forEach(input => {
                grandTotal += parseFloat(input.value) || 0;
            });
            grandTotalInput.value = grandTotal.toFixed(2);
        }

        function updateButtons() {
            const rows = container.querySelectorAll('.service-row');

            rows.forEach((row, index) => {
                const removeBtn = row.querySelector('.removeRow');
                const addBtn = row.querySelector('.addRow');

                removeBtn.classList.toggle('d-none', rows.length <= 1);

                removeBtn.onclick = () => {
                    if (rows.length > 1) {
                        row.remove();
                        updateButtons();
                        calculateGrandTotal();
                    }
                };

                addBtn.onclick = () => {
                    addRow();
                };

                const price = row.querySelector('.price');
                const qty = row.querySelector('.qty');
                const total = row.querySelector('.total');

                const recalculate = () => {
                    const p = parseFloat(price.value) || 0;
                    const q = parseFloat(qty.value) || 0;
                    total.value = (p * q).toFixed(2);
                    calculateGrandTotal();
                };

                price.oninput = recalculate;
                qty.oninput = recalculate;
            });

            calculateGrandTotal();
        }

        updateButtons();
    });
</script>

<script>
    document.getElementById('editingPackages').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);

        formData.forEach((value, key) => {
            console.log(`${key}: ${value}`);
        });

        const confirmation = await Swal.fire({
            title: 'Confirm Packages',
            html: `Create Packages `,
            icon: 'question',
            showCancelButton: true
        });

        if (!confirmation.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const response = await fetch(`${API_BASE_URL}/editing-packages`, {
                method: 'POST',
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
    function updatePrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || '';

        const priceInput = selectElement.closest('tr').querySelector('input.price');
        if (priceInput) {
            priceInput.value = price;
        }
    }
</script>

@endsection