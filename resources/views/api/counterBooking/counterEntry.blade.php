@extends('api.layout.app')
@section('content')
<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb my-2">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item" aria-current="page">{{ $breadcrumbTitle }}</li>
                    <li class="breadcrumb-item" aria-current="page">Create</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
            </div>
        </div>
        @include('api.layout.alerts')
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="card second-card mb-0">
                <div class="card-body">
                    <form id="counterEntryForm" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="company_id" value="{{ $company_id }}">

                        <div class="row g-3 mb-3">
                            <div class="col-md-3">
                                <label for="counter_id" class="form-label fontweight">Counter ID</label>
                                <input type="text" class="form-control input-design" value="{{ $counterID }}" name="counter_id" id="counter_id" placeholder="Counter ID" readonly>
                            </div>
                            <div class="col-md-3">
                                <label for="customer_name" class="form-label fontweight">Customer Name*</label>
                                <input type="text" name="customer_name" class="form-control input-design" id="customer_name" placeholder="Customer Name" required>
                                <input type="hidden" name="customer_id" id="customer_id">
                            </div>
                            <div class="col-md-3">
                                <label for="customer_phone" class="form-label fontweight">Mobile No.*</label>
                                <input type="text" name="customer_phone" maxlength="10" class="form-control input-design validate-numeric" id="customer_phone" placeholder="Phone Number" required>
                                <small id="customerOrderNotFoundMsg" class="text-danger" style="display: none;">Customer not found.</small>
                            </div>
                            <div class="col-md-3">
                                <label for="email_id" class="form-label fontweight">Email Id</label>
                                <input type="text" name="email_id" class="form-control input-design" id="email_id" placeholder="Email ID">
                            </div>
                        </div>

                        <div class="card mb-3">
                            <div class="row p-3">
                                <div class="col-12 col-sm-6 col-md-4 mb-2 mb-sm-0">
                                    <div class="d-flex gap-3 flex-wrap">
                                        @foreach ($studioAddress as $index => $studioAddr)
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" name="studio_address" id="studio{{ $index }}" value="{{ $studioAddr['id'] }}" {{ $index == 0 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="studio{{ $index }}">
                                                {{ $studioAddr['business_address'] ?? '' }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive px-2">
                                <table class="table table-bordered text-center align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Product Name</th>
                                            <th>Selling Charge</th>
                                            <th>Qty</th>
                                            <th>Total Amount</th>
                                            <th>Due Date</th>
                                            <th>Remark</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productRowsContainer">
                                        <tr class="service-row">
                                            <td class="d-flex align-items-center">
                                                <select class="form-control input-design service me-2"
                                                    name="services[]" required onchange="updatePrice(this)" style="width:auto;">
                                                    <option value="" disabled selected>Select Product Name</option>
                                                    @foreach($productData as $product)
                                                    <option value="{{ $product['id'] }}"
                                                        data-price="{{ $product['product_price'] ?? '' }}"
                                                        data-buyprice="{{ $product['grand_total'] ?? '' }}"
                                                        data-name="{{ $product['product_name'] }}"
                                                        data-materialid="{{ $product['id'] }}">
                                                        {{ $product['product_name'] }}
                                                    </option>
                                                    @endforeach
                                                </select>

                                                <button type="button" class="btn btn-success btn-sm materialDetails">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </td>
                                            <td><input type="text" name="selling[]" class="form-control price text-end validate-numeric" placeholder="Selling" readonly></td>
                                            <input type="hidden" name="buy_price[]" class="form-control buyPrice text-end validate-numeric" placeholder="Buy Price">
                                            <td><input type="text" name="quantity[]" class="form-control qty validate-numeric" placeholder="Qty" required></td>
                                            <td><input type="text" name="total_amount[]" class="form-control" readonly></td>
                                            <td><input type="date" name="due_date[]" class="form-control"></td>
                                            <td><textarea rows="1" name="remark[]" class="form-control"></textarea></td>
                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm removeRow me-2"><i class="fas fa-trash-alt"></i></button>
                                                <button type="button" class="btn btn-success btn-sm addRow"><i class="fas fa-plus"></i></button>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong></td>
                                            <td><input type="text" name="grandTotal" class="form-control text-end validate-numeric" readonly></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fs-5"><strong>Advance</strong></td>
                                            <td><input type="text" name="advance" class="form-control text-end validate-numeric"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fs-5"><strong>Discount</strong></td>
                                            <td><input type="text" name="discount" class="form-control text-end validate-numeric"></td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="text-end fs-5"><strong>Final Total</strong></td>
                                            <td><input type="text" name="finalTotal" class="form-control text-end validate-numeric" readonly></td>
                                        </tr>
                                    </tfoot>
                                </table>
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
    </div>
</div>

<!-- Material Details Modal -->
<div class="modal fade" id="materialDetailsModal" tabindex="-1" aria-labelledby="materialDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header d-flex align-items-center">
                <h5 class="modal-title me-5" id="materialDetailsModalLabel">Material Details</h5>
                <span class="productName"></span>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center" id="materialDetailsTable">
                        <thead class="table-light">
                            <tr>
                                <th>Sr</th>
                                <th>Material Name</th>
                                <th>Material Price</th>
                                <th>Quantity</th>
                                <th>Available Quantity</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= JS ================= -->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const tbody = document.getElementById("productRowsContainer");
        const grandTotalInput = document.querySelector("input[name='grandTotal']");
        const finalTotalInput = document.querySelector("input[name='finalTotal']");
        const advanceInput = document.querySelector("input[name='advance']");
        const discountInput = document.querySelector("input[name='discount']");

        function recalcTotals() {
            let grandTotal = 0;
            tbody.querySelectorAll("tr").forEach(row => {
                const price = parseFloat(row.querySelector("input[name='selling[]']").value) || 0;
                const buyPrice = parseFloat(row.querySelector("input[name='buy_price[]']").value) || 0;
                const qty = parseFloat(row.querySelector("input[name='quantity[]']").value) || 0;
                const rowTotal = price * qty;
                row.querySelector("input[name='total_amount[]']").value = rowTotal.toFixed(2);
                grandTotal += rowTotal;
            });
            grandTotalInput.value = grandTotal.toFixed(2);
            const advance = parseFloat(advanceInput.value) || 0;
            const discount = parseFloat(discountInput.value) || 0;
            const finalTotal = grandTotal - advance - discount;
            finalTotalInput.value = finalTotal.toFixed(2);
        }

        tbody.addEventListener("input", e => {
            if (e.target.matches("input[name='selling[]'], input[name='quantity[]']")) {
                recalcTotals();
            }
        });
        advanceInput.addEventListener("input", recalcTotals);
        discountInput.addEventListener("input", recalcTotals);

        tbody.addEventListener("click", e => {
            if (e.target.closest(".addRow")) {
                const row = e.target.closest("tr");
                const clone = row.cloneNode(true);
                clone.querySelectorAll("input, select, textarea").forEach(el => {
                    if (el.tagName === "SELECT") el.selectedIndex = 0;
                    else el.value = "";
                });
                tbody.appendChild(clone);
            }
            if (e.target.closest(".removeRow")) {
                const row = e.target.closest("tr");
                if (tbody.querySelectorAll("tr").length > 1) {
                    row.remove();
                    recalcTotals();
                } else {
                    Swal.fire('Warning', 'At least one row is required.', 'warning');
                }
            }
        });

        recalcTotals();
    });
</script>

<script>
    document.getElementById('counterEntryForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        const orderId = formData.get("order_id");

        const confirm = await Swal.fire({
            title: 'Are you sure?',
            text: orderId ? "Do you want to update the order?" : "Do you want to create new order?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, submit it!',
            cancelButtonText: 'Cancel'
        });
        if (!confirm.isConfirmed) return;

        formData.delete('_token');
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;

        let url = `${API_BASE_URL}/counterBookingStore`;
        let method = "POST";
        if (orderId) {
            url = `${API_BASE_URL}/counterBookingStore/${orderId}`;
            formData.append("_method", "PUT");
        }

        fetch(url, {
                method: method,
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            })
            .then(async response => {
                const result = await response.json();
                if (response.ok) {
                    await Swal.fire({
                        title: 'Success!',
                        html: orderId ? 'Order has been updated successfully.' : 'New order has been created successfully.',
                        icon: 'success',
                        timer: 2000,
                        showConfirmButton: false
                    });
                    window.location.href = "{{ url('/api/counterEntry') }}";
                } else if (response.status === 422) {
                    let errorHtml = '<ul>';
                    for (let field in result.errors) {
                        result.errors[field].forEach(msg => errorHtml += `<li>${msg}</li>`);
                    }
                    errorHtml += '</ul>';
                    Swal.fire({
                        title: 'Validation Errors',
                        html: errorHtml,
                        icon: 'warning'
                    });
                } else {
                    Swal.fire('Error!', result.message || 'Something went wrong', 'error');
                }
            })
            .catch(error => Swal.fire('Error!', error.message, 'error'));
    });
</script>

<script>
    function updatePrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || '';
        const buyPrice = selectedOption.getAttribute('data-buyprice') || '';
        const priceInput = selectElement.closest('tr').querySelector('input.price');
        const buyPriceInput = selectElement.closest('tr').querySelector('input.buyPrice');
        if (priceInput) priceInput.value = price;
        if (buyPriceInput) buyPriceInput.value = buyPrice;
    }

    $(document).on("click", ".materialDetails", async function() {
        let row = $(this).closest("tr");
        let selectedOption = row.find(".service option:selected");
        let materialId = selectedOption.attr("data-materialid");

        if (!materialId) {
            Swal.fire('Warning', "Please select a product first.", 'warning');
            return;
        }

        try {
            const jwtToken = await fetchJwtToken();
            const url = `${API_BASE_URL}/getMaterialProduct/${materialId}`;

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });

            const result = await response.json();
            if (response.ok) {
                const products = result.product ?? [];
                const availableQtys = result.available_qty ?? [];
                const tbody = $("#materialDetailsTable tbody");
                tbody.empty();

                const productName = products[0]?.product_name?.product_name ?? "-";
                $(".productName").html('<strong>Product Name :</strong> ' + (productName.charAt(0).toUpperCase() + productName.slice(1)));

                products.forEach((product, index) => {
                    const totalAvailable = availableQtys
                        .filter(item => item.material_id === product.material_name?.id)
                        .map(item => item.avl_qty)
                        .reduce((a, b) => a + b, 0);

                    tbody.append(`
                    <tr>
                        <td>${index + 1}</td>
                        
                        <td>${product.material_name?.material_name ?? "-"}</td>
                        <td>${product.material_price ?? "-"}</td>
                        <td>${product.quantity ?? "-"}</td>
                        <td>${totalAvailable}</td>
                    </tr>
                `);
                });

                new bootstrap.Modal(document.getElementById('materialDetailsModal')).show();
            } else {
                Swal.fire('Warning', result.message || 'Unable to fetch material details', 'warning');
            }
        } catch (err) {
            Swal.fire('Error!', err.message, 'error');
        }
    });

</script>
<script>
    document.getElementById("customer_phone").addEventListener("blur", async function () {
        let phone = this.value.trim();

        if (phone.length === 10) {
            try {
                const jwtToken = await fetchJwtToken();
                if (!jwtToken) {
                    Swal.fire("Error!", "Authorization failed", "error");
                    return;
                }

                const response = await fetch(`${API_BASE_URL}/check-customer/${phone}`, {
                    method: "GET",
                    headers: {
                        "Authorization": "Bearer " + jwtToken,
                        "Accept": "application/json",
                        "X-Company-Id": sessionStorage.getItem("company_id") ?? ""
                    }
                });

                const data = await response.json();

                if (response.ok && data.exists) {
                    document.getElementById("customer_id").value = data.id;
                    document.getElementById("customer_name").value = data.customer_name;
                    document.getElementById("email_id").value = data.email ?? "";
                    document.getElementById("customerOrderNotFoundMsg").style.display = "none";
                } else {
                    document.getElementById("customer_id").value = "";
                    document.getElementById("customer_name").value = "";
                    document.getElementById("email_id").value = "";
                    document.getElementById("customerOrderNotFoundMsg").style.display = "block";
                }
            } catch (err) {
                Swal.fire("Error!", err.message, "error");
            }
        }
    });
</script>

@endsection