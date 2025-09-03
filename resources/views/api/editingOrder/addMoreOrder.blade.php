@extends('api.layout.app')
@section('content')


<!-- [ breadcrumb ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb my-2">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item" aria-current="page">Editing</li>
                    <li class="breadcrumb-item" aria-current="page">Lab Booking View</li>
                </ul>
            </div>
        </div>

        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Lab Booking View Studio</h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 col-sm-12 col-lg-12">
        <div class="card first-card">
            <div class="row">
                <div class="col-12">
                    <form id="orderForm" enctype="multipart/form-data">
                        @csrf

                        <div class="container-design">
                            <div class="card ">
                                @foreach($orderData as $row)
                                <input type="hidden" id="orderId" name="order_id" value="{{$row['id']}}">
                                <input type="hidden" name="company_id" id="" value="{{$company_id}}">
                                <input type="hidden" id="customerId" name="customer_id" value="{{$row['customer_id']}}">


                                <div class="row p-3 g-3">
                                    <!-- Customer ID -->
                                    <label class="col-md-2 fontweight">Customer ID :</label>
                                    <div class="col-md-2">
                                        {{$row['customer']['customer_id'] ?? '—'}}
                                    </div>

                                    <!-- Customer Name -->
                                    <label class="col-md-2 fontweight">Customer Name :</label>
                                    <div class="col-md-2">
                                        {{$row['customer']['customer_name'] ?? '—'}}
                                    </div>

                                    <!-- Customer Phone No. -->
                                    <label class="col-md-2 fontweight"> Mobile No. :</label>
                                    <div class="col-md-2">
                                        {{$row['customer']['mobile_no'] ?? '—'}}
                                    </div>

                                    <!-- Order ID -->
                                    <label class="col-md-2 fontweight">Order ID :</label>
                                    <div class="col-md-2">
                                        {{$row['order_id'] ?? '—'}}
                                    </div>

                                    <!-- Event Name -->
                                    <label class="col-md-2 fontweight">Event Name :</label>
                                    <div class="col-md-2">
                                        {{$row['eventName']['name'] ?? '—'}}
                                    </div>

                                    <!-- Event For -->
                                    <label class="col-md-2 fontweight">Event For :</label>
                                    <div class="col-md-2">
                                        {{$row['event_for'] ?? '—'}}
                                    </div>

                                    <label class="col-md-2 fontweight">Studio Billing Address :</label>
                                    <div class="col-md-2 d-flex align-items-center">
                                        {{$row['businessAddress']['business_address'] ?? '—'}}
                                        {{$row['businessAddress']['business_pincode'] ?? '—'}}

                                    </div>
                                </div>
                                @endforeach
                            </div>


                            @if (!empty($orderData['OrderData']['getOrderBookingDetails']))
                            @foreach ($orderData['OrderData']['getOrderBookingDetails'] as $index => $file)

                            <div class="card p-3">
                                <h6 class="text-center text-primary mb-3">File {{ $index + 1 }}</h6>
                                <div class="row g-2">
                                    <label class="col-md-2 fontweight">File No :</label>
                                    <div class="col-md-2">
                                        {{ $file['file_no'] ?? '—' }}
                                    </div>

                                    <!-- File Type -->
                                    <label class="col-md-2 fontweight">File Type :</label>
                                    <div class="col-md-2">
                                        {{ $file['file_type'] ?? '—' }}
                                    </div>

                                    <!-- File Received In -->
                                    <label class="col-md-2 fontweight">File Received In :</label>
                                    <div class="col-md-2">
                                        {{ $file['file_received_in'] ?? '—' }}
                                    </div>

                                    <!-- File Name -->
                                    <label class="col-md-2 fontweight">File Name :</label>
                                    <div class="col-md-2">
                                        {{ $file['file_name'] ?? '—' }}

                                    </div>

                                    <!-- File Location -->
                                    <label class="col-md-2 fontweight">File Location :</label>
                                    <div class="col-md-2">
                                        {{ $file['file_location'] ?? '—' }}
                                    </div>

                                    <!-- Date of Receiving -->
                                    <label class="col-md-2 fontweight">Date of Receiving :</label>
                                    <div class="col-md-2">
                                        {{ $file['file_received_date'] ?? '—' }}
                                    </div>

                                    <!-- Remarks -->
                                    <label for="remarks" class="col-md-2 fontweight">Remarks :</label>
                                    <div class="col-md-2">
                                        {{ $file['remarks'] ?? '—' }}
                                    </div>

                                </div>
                                <!-- Type Selection with Package Dropdown -->
                                <div class="row g-3 my-1">
                                    <!-- Type Label -->
                                    <div class="col-12 col-sm-3 col-md-1  mb-sm-0">
                                        <label class="form-label fontweight">Type :</label>
                                    </div>

                                    <!-- Radio Options -->
                                    <div class="col-12 col-sm-6 col-md-3  mb-sm-0">
                                        {{ $file['service_type'] ?? '—' }}

                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-bordered text-center align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Service</th>
                                                <th>Price</th>
                                                <th>Qty</th>
                                                <th>Total</th>
                                                <th>Assign Editor</th>
                                                <th>Editor Assign Date</th>
                                                <th>Requested DD</th>
                                                <th>Crew Name</th>
                                                <th>Retention (In Days)</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $fileTotal = 0; @endphp


                                            @forelse ($file['getServiceData'] ?? [] as $service)
                                            @php $fileTotal += $service['total'] ?? 0; @endphp
                                            <tr>
                                                <td>{{ $service['get_service_name']['name'] ?? '—' }}</td>
                                                <td>{{ number_format($service['price'] ?? 0, 2) }}</td>
                                                <td>{{ $service['quantity'] ?? '—' }}</td>
                                                <td>{{ number_format($service['total'] ?? 0, 2) }}</td>
                                                <td>{{ $service['editor_name'] ?? '—' }}</td>
                                                <td>{{ $service['editor_assign_date'] ?? '—' }}</td>
                                                <td>{{ $service['editor_delivered_date'] ?? '—' }}</td>
                                                <td>{{ $service['crew_name'] ?? '—' }}</td>
                                                <td>{{ $service['retention'] ?? '—' }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="8">No services found for this file.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong></td>
                                                <td colspan="1">₹{{ number_format($fileTotal, 2) }}</td>
                                            </tr>

                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Advance</strong></td>
                                                <td colspan="1">₹{{ number_format($service['advance'] ?? 0, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Discount</strong></td>
                                                <td colspan="1">₹{{ number_format($service['discount'] ?? 0, 2) }}
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Final Total</strong>
                                                </td>
                                                <td colspan="1">₹{{ number_format($fileTotal - ($service['advance'] ?? 0) - ($service['discount'] ?? 0), 2) }}
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>


                            </div>

                            @endforeach
                            @endif

                            <div class="card">
                                <div class="row g-3 p-3">
                                    <label for="file_no" class="col-md-2 col-form-label fontweight">File No.</label>
                                    <div class="col-md-2">
                                        <input type="text" name="file_no" class="form-control input-design" id="file_no" placeholder="File No.">
                                    </div>

                                    <!-- File Type -->
                                    <label for="file_type" class="col-md-2 col-form-label fontweight">File Type</label>
                                    <div class="col-md-2">
                                        <input type="text" name="file_type" class="form-control input-design" id="file_type" placeholder="File Type">
                                    </div>

                                    <!-- File Received In -->
                                    <label for="file_received_in" class="col-md-2 col-form-label fontweight">File Received In</label>
                                    <div class="col-md-2">
                                        <input type="text" name="file_received_in" class="form-control input-design" id="file_received_in" placeholder="Received In">
                                    </div>

                                    <!-- File Name -->
                                    <label for="file_name" class="col-md-2 col-form-label fontweight">File Name</label>
                                    <div class="col-md-2">
                                        <input type="text" name="file_name" class="form-control input-design" id="file_name" placeholder="File Name">
                                    </div>

                                    <!-- File Location -->
                                    <label for="file_location" class="col-md-2 col-form-label fontweight">File Location</label>
                                    <div class="col-md-2">
                                        <input type="text" name="file_location" class="form-control input-design" id="file_location" placeholder="Location">
                                    </div>

                                    <!-- Date of Receiving -->
                                    <label for="receiving_date" class="col-md-2 col-form-label fontweight">Date of Receiving</label>
                                    <div class="col-md-2">
                                        <input type="date" name="file_received_date" class="form-control input-design" id="receiving_date">
                                    </div>

                                    <!-- Remarks -->
                                    <label for="remarks" class="col-md-2 col-form-label fontweight">Remarks</label>
                                    <div class="col-md-2">
                                        <textarea name="remarks" class="form-control input-design" id="remarks" rows="1" placeholder="Remarks"></textarea>
                                    </div>
                                </div>
                                <div class="row p-3">
                                    <!-- Type Label -->
                                    <div class="col-12 col-sm-3 col-md-1 mb-2 mb-sm-0">
                                        <label class="form-label fontweight">Type</label>
                                    </div>

                                    <!-- Radio Options -->
                                    <div class="col-12 col-sm-6 col-md-3 mb-2 mb-sm-0">
                                        <div class="d-flex flex-wrap gap-3">
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="serviceTypeOption" id="serviceOption" value="Service" checked onclick="togglePackageDropdown()">
                                                <label class="form-check-label" for="serviceOption">Service</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="serviceTypeOption" id="packageOption" value="Package" onclick="togglePackageDropdown()">
                                                <label class="form-check-label" for="packageOption">Package</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Package Dropdown -->
                                    <div class="col-12 col-sm-6 col-md-3 d-none" id="packageDropdownContainer">
                                        <select class="form-control input-design" name="package_name" id="package_name">
                                            <option value="" disabled selected>Select Package</option>
                                            @foreach($packagesData as $package)
                                            <option value="{{ $package['id'] }}">{{ $package['title'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Table: Services -->
                                <div class="table-responsive px-2">
                                    <table class="table table-bordered text-center align-middle">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Service</th>
                                                <th>Price</th>
                                                <th>Qty</th>
                                                <th>Total</th>
                                                <th> Assign Editor</th>
                                                <th>Editor Assign Date</th>
                                                <th>Requested DD</th>
                                                <th>Crew Name</th>
                                                <th>Retention(In Days)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody id="serviceRowsContainer">
                                            <tr class="service-row">
                                                <td>
                                                    <select class="input-design service" name="services[]" required onchange="updatePrice(this)">
                                                        <option value="" disabled selected>Select Service</option>
                                                        @foreach($labServiceData as $labService)
                                                        <option value="{{ $labService['id'] }}" data-price="{{ $labService['charges'] ?? '' }}">
                                                            {{ $labService['name'] }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="price[]" class="price text-end validate-numeric" placeholder="Price" value="{{ $service['price'] ?? '' }}">
                                                </td>
                                                <td><input type="text" name="quantity[]" class="qty text-end validate-numeric" placeholder="Qty"></td>


                                                <td><input type="number" name="total[]" class="total text-end" placeholder="Total" readonly></td>
                                                <td>
                                                    <select name="editor_name[]" class="form-control">
                                                        <option value="" disabled selected>Select</option>
                                                        @foreach($editors as $editor)
                                                        <option value="{{ $editor['id'] ?? '' }}">{{ $editor['crew_name'] ?? '' }}</option>
                                                        @endforeach
                                                    </select>
                                                </td>

                                                <td><input type="date" name="editor_assign_date[]" class="form-control"></td>
                                                <td><input type="date" name="editor_delivered_date[]" class="form-control"></td>
                                                <td><input type="text" name="crew_name[]" class="form-control"></td>
                                                <td><input type="text" name="retention[]" class="form-control validate-numeric"></td>
                                                <td>
                                                    <button type="button" class="btn btn-danger btn-sm removeRow d-none me-2">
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
                                                <td colspan="1">
                                                    <input type="number" name="grandTotal" class="form-control text-end" placeholder="Grand Total" readonly>
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Advance</strong></td>
                                                <td colspan="1">
                                                    <input type="text" name="advance" class="form-control text-end validate-numeric" placeholder="Advance" value="">
                                                </td>
                                            </tr>
                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Discount</strong></td>
                                                <td colspan="1">
                                                    <input type="text" name="discount" class="form-control text-end validate-numeric" placeholder="Discount" value="">
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="3" class="text-end fs-5"><strong>Final Total</strong></td>
                                                <td colspan="1">
                                                    <input type="number" name="finalTotal" class="form-control text-end" placeholder="Final Total" readonly>
                                                </td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="d-flex align-items-center justify-content-center mb-3">
                                <button type="submit" name="submit_action" value="save_add_new" class="btn btn-outline-dark btn-sm me-2"
                                    style="border-radius: 10px;">Save & Add New</button>
                                <button type="submit" name="submit_action" value="save" class="btn btn-primary btn-sm btn-style">Save</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div style="height: 1px; background-color: lightgray; margin: 15px 0;"></div>
        <div class="row">
            <div class="col-12">
            </div>
        </div>
    </div>
</div>


<script>
    const addMoreOrderBaseUrl = "{{ url('/api/editingOrder/add-more-order') }}/";
    document.getElementById('orderForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const jwtToken = await fetchJwtToken();
        if (!jwtToken) return;
        for (let [key, value] of formData.entries()) {
            console.log(`${key}:`, value);
        }

        const confirm = await Swal.fire({
            title: 'Confirm Submission',
            text: 'Are you sure you want to submit this form?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Submit',
            cancelButtonText: 'No, Cancel'
        });
        if (!confirm.isConfirmed) {
            return;
        }



        const orderId = document.getElementById('orderId').value;
        const submitter = e.submitter;
        const action = submitter ? submitter.value : null;

        fetch(`${API_BASE_URL}/add-more-orders`, {
                method: 'POST',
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
                    swal.fire({
                        title: 'Success',
                        text: result.message,
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    if (action === 'save_add_new') {
                        window.location.href = addMoreOrderBaseUrl + orderId;
                    } else {
                        form.reset();
                        window.location.href = "{{ route('api.editingOrder.show') }}";
                    }
                } else if (response.status === 422) {
                    let errorHtml = '<ul class="mb-0 ps-3 small">';
                    for (let field in result.errors) {
                        result.errors[field].forEach(msg => {
                            errorHtml += `<li>${msg}</li>`;
                        });
                    }
                    errorHtml += '</ul>';
                    showAlert('warning', `<strong class="d-block">Validation errors:</strong>${errorHtml}`);
                } else {
                    showAlert('error', result.message || 'Something went wrong!');
                }
            })
            .catch(error => {
                showAlert('error', error.message);
            });
    });
</script>


<script>
    const editorsList = @json($editors);
    const labServiceData = @json($labServiceData);
</script>


<!-- Dynamically populate servies data by packges  -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('serviceRowsContainer');
        const packageDropdown = document.getElementById('package_name');
        const grandTotalInput = document.querySelector('input[name="grandTotal"]');
        const discountInput = document.querySelector('input[name="discount"]');
        const advanceInput = document.querySelector('input[name="advance"]');
        const finalTotalInput = document.querySelector('input[name="finalTotal"]');
        const defaultRowHTML = container.innerHTML; // store default empty row

        // Package data
        const packages = @json($packagesData);

        function calculateGrandTotal() {
            let grandTotal = 0;
            container.querySelectorAll('.total').forEach(totalField => {
                const val = parseFloat(totalField.value) || 0;
                grandTotal += val;
            });
            if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
            // Final total calculation
            const discount = parseFloat(discountInput?.value) || 0;
            const advance = parseFloat(advanceInput?.value) || 0;
            const final = grandTotal - discount - advance;

            if (finalTotalInput) finalTotalInput.value = final.toFixed(2);
        }

        [discountInput, advanceInput].forEach(input => {
            if (input) input.addEventListener('input', calculateGrandTotal);
        });

        function bindRowEvents(row) {
            const price = row.querySelector('.price');
            const qty = row.querySelector('.qty');
            const total = row.querySelector('.total');
            const removeBtn = row.querySelector('.removeRow');
            const addBtn = row.querySelector('.addRow');

            const calculate = () => {
                const p = parseFloat(price.value) || 0;
                const q = parseFloat(qty.value) || 0;
                total.value = (p * q).toFixed(2);
                calculateGrandTotal();
            };

            if (price) price.oninput = calculate;
            if (qty) qty.oninput = calculate;

            removeBtn.onclick = () => {
                row.remove();
                updateButtons();
                calculateGrandTotal();
            };

            addBtn.onclick = () => {
                addRow();
            };
        }

        function addRow() {
            const firstRow = container.querySelector('.service-row');
            const newRow = firstRow.cloneNode(true);

            newRow.querySelectorAll('input').forEach(input => {
                if (['text', 'number', 'date'].includes(input.type)) input.value = '—';
            });

            container.appendChild(newRow);
            updateButtons();
            calculateGrandTotal();
        }

        function updateButtons() {
            const rows = container.querySelectorAll('.service-row');
            rows.forEach(row => {
                row.querySelector('.removeRow').classList.toggle('d-none', rows.length <= 1);
                bindRowEvents(row);
            });
        }

        function createRow(service) {
            const row = document.createElement('tr');
            row.classList.add('service-row');

            // Create the service dropdown HTML
            let serviceOptions = '<option value="" disabled>Select Service</option>';
            labServiceData.forEach(labService => {
                const selected = parseInt(service.service_name) === parseInt(labService.id) ? 'selected' : '—';
                serviceOptions += `
            <option value="${labService.id}" data-price="${labService.charges}" ${selected}>
                ${labService.name}
            </option>`;
            });

            // Create editor dropdown HTML
            let editorOptions = '<option value="" disabled selected>Select</option>';
            editorsList.forEach(editor => {
                editorOptions += `<option value="${editor.id}">${editor.crew_name}</option>`;
            });

            row.innerHTML = `
               <td><select class="input-design service" name="services[]" required onchange="updatePrice(this)">
               ${serviceOptions}
                </select></td>
                <td><input type="text" name="price[]" class="price text-end validate-numeric" value="${service.rate}" placeholder="Price"></td>
                <td><input type="text" name="quantity[]" class="qty text-end validate-numeric" value="${service.quantity}" placeholder="Qty"></td>
                <td><input type="number" name="total[]" class="total text-end" value="${service.total}" placeholder="Total" readonly></td>
                <td><select name="editor_name[]" class="form-control">
                ${editorOptions}</select></td>
            
                <td><input type="date" name="editor_assign_date[]" class="form-control"></td>
                <td><input type="date" name="editor_delivered_date[]" class="form-control"></td>
                <td><input type="text" name="crew_name[]" class="form-control"></td>
               <td><input type="text" name="retention[]" class="form-control validate-numeric"></td>
             


                <td>
                    <button type="button" class="btn btn-danger btn-sm removeRow me-2">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                    <button type="button" class="btn btn-success btn-sm addRow">
                        <i class="fas fa-plus"></i>
                    </button>
                </td>
            `;

            bindRowEvents(row);
            return row;
        }

        packageDropdown.addEventListener('change', function() {
            const selectedId = parseInt(this.value);
            const selectedPackage = packages.find(p => p.id === selectedId);

            if (selectedPackage && selectedPackage.details.length > 0) {
                container.innerHTML = '—';
                selectedPackage.details.forEach(service => {
                    const row = createRow(service);
                    container.appendChild(row);
                });
                updateButtons();
                calculateGrandTotal();
            }
        });

        // Final combined toggle function
        window.togglePackageDropdown = function() {
            const isPackage = document.getElementById("packageOption").checked;
            const dropdown = document.getElementById("packageDropdownContainer");

            // Helper to check if any input has value
            const hasFilledData = Array.from(container.querySelectorAll('input')).some(input => input.value.trim() !== '—');

            if (hasFilledData) {
                Swal.fire({
                    title: "Are you sure?",
                    text: "You will lose your current Service/Package data.",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonText: "Yes, change it",
                    cancelButtonText: "No, keep current"
                }).then((result) => {
                    if (result.isConfirmed) {
                        dropdown.classList.toggle("d-none", !isPackage);
                        container.innerHTML = defaultRowHTML;
                        if (grandTotalInput) grandTotalInput.value = '—';
                        packageDropdown.value = '—';
                        updateButtons();
                        calculateGrandTotal();
                    } else {
                        // Revert radio selection
                        document.getElementById("serviceOption").checked = !isPackage;
                        document.getElementById("packageOption").checked = isPackage;
                    }
                });
            } else {
                // No data filled, just toggle
                dropdown.classList.toggle("d-none", !isPackage);
                container.innerHTML = defaultRowHTML;
                if (grandTotalInput) grandTotalInput.value = '—';
                packageDropdown.value = '—';
                updateButtons();
                calculateGrandTotal();
            }
        };


        // Initial setup
        updateButtons();
        calculateGrandTotal();
    });
</script>

<script>
    function updatePrice(selectElement) {
        const selectedOption = selectElement.options[selectElement.selectedIndex];
        const price = selectedOption.getAttribute('data-price') || '—';

        const priceInput = selectElement.closest('tr').querySelector('input.price');
        if (priceInput) {
            priceInput.value = price;
        }
    }
</script>

<!-- Footer Start -->
@endsection
<!-- Footer End -->