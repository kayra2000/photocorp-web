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
        @include('api.layout.alerts')
        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Lab Booking View</h5>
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
                            <div class="card mb-4">
                                @foreach($orderData as $row)
                                <input type="hidden" id="orderId" name="order_id" value="{{$row['id']}}">
                                <input type="hidden" name="company_id" id="" value="{{$company_id}}">
                                <input type="hidden" id="customerId" name="customer_id" value="{{$row['customer_id']}}">
                                <div
                                    class="card-header d-flex justify-content-between align-items-center bg-light border-bottom">
                                    <h5 class="mb-0">Order Details :</h5>
                                    <div class="d-flex gap-2">
                                        <button type="addOrderButton"
                                            class="btn btn-sm btn-outline-success add-order-button" title="Add"
                                            data-id="{{ $row['order_id'] }}"
                                            data-url="{{ url('/api/editingOrder/add-more-order/' . $row['id']) }}">
                                            <i class="fa fa-plus"></i>
                                        </button>

                                        <!-- Edit Icon Button -->
                                        <button type="button" class="btn btn-sm btn-outline-warning edit-option"
                                            title="Edit" data-id="{{ $row['order_id'] }}"
                                            data-url="{{ url('/api/editing-order/' . $row['id']) }}">
                                            <i class="fa fa-edit"></i>
                                        </button>
                                    </div>
                                </div>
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
                            <div class="card mb-4">
                                <!-- Header with Edit Button -->
                                <div
                                    class="card-header d-flex justify-content-between align-items-center bg-light border-bottom">
                                    <h5 class="mb-0">
                                        File Details - <span class="text-primary">File {{ $index + 1 }}</span>
                                    </h5>

                                    <button type="button" class="btn btn-sm btn-outline-warning edit-option"
                                        title="Edit" data-id="{{ $file['id'] }}"
                                        data-url="{{ url('/api/editing-order/' . $file['editing_order_id'] . '/' . $file['id']) }}">
                                        <i class="fa fa-edit"></i>
                                    </button>


                                </div>
                                <div class="p-3">
                                    <!-- <h6 class="text-center text-primary mb-3">File {{ $index + 1 }}</h6> -->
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
                                                    <td>{{ $service['getServiceData']['name'] ?? '—' }}</td>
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
                                                    <td colspan="3" class="text-end fs-5"><strong>Grand Total</strong>
                                                    </td>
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
                            </div>
                            @endforeach
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).on('click', '.add-order-button', async function (e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');

        const confirm = await Swal.fire({
            title: 'Add More Orders',
            text: `Do you want to add more Order details for Order ID: ${id}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Add',
            cancelButtonText: 'Cancel'
        });

        if (confirm.isConfirmed) {
            window.location.href = url;
        }
    });
</script>

<script>
    const addMorOrderBaseUrl = "{{ url('/api/editingOrder/add-more-order') }}/";
    document.getElementById('orderForm').addEventListener('submit', async function (e) {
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
                        window.location.href = addMorOrderBaseUrl + orderId;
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
<!-- Dynamically populate servies data by packges  -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('serviceRowsContainer');
        const packageDropdown = document.getElementById('package_name');
        const grandTotalInput = document.querySelector('input[name="grandTotal"]');
        const defaultRowHTML = container.innerHTML; // store default empty row

        // Package data

        function calculateGrandTotal() {
            let grandTotal = 0;
            container.querySelectorAll('.total').forEach(totalField => {
                const val = parseFloat(totalField.value) || 0;
                grandTotal += val;
            });
            if (grandTotalInput) grandTotalInput.value = grandTotal.toFixed(2);
        }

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

            // Create editor dropdown HTML
            let editorOptions = '<option value="" disabled selected>Select</option>';
            editorsList.forEach(editor => {
                editorOptions += `<option value="${editor.id}">${editor.crew_name}</option>`;
            });

            row.innerHTML = `
               <td><input type="text" name="services[]" class="form-control service" value="${service.service_name}" placeholder="Service"></td>
               <td><input type="text" name="price[]" class="form-control price text-end validate-numeric" value="${service.rate}" placeholder="Price"></td>
               <td><input type="text" name="quantity[]" class="form-control qty text-end validate-numeric" value="${service.quantity}" placeholder="Qty"></td>
               <td><input type="number" name="total[]" class="form-control total text-end" value="${service.total}" placeholder="Total" readonly></td>
               <td><select name="editor_name[]" class="form-control">${editorOptions}</select></td>
           
               <td><input type="date" name="editor_assign_date[]" class="form-control"></td>
               <td><input type="date" name="editor_delivered_date[]" class="form-control"></td>
               <td><input type="text" name="crew_name[]" class="form-control" >${service.crew_name}</td>
               <td><input type="text" name="retention[]" class="form-control validate-numeric" >${service.retention}</td>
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

        packageDropdown.addEventListener('change', function () {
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
        window.togglePackageDropdown = function () {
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
<!-- Footer Start -->
@endsection
<!-- Footer End -->