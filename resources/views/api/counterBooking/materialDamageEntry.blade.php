@extends('api.layout.app')
@section('content')

<style>
    .material-search {
        height: 37px;
    }

    .select2-container .select2-selection--single {
        height: 36px !important;
        line-height: 30px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 30px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }

    .select2-container .select2-search--dropdown .select2-search__field {
        height: 36px !important;
        line-height: 36px !important;
        padding: 4px 8px;
        font-size: 14px;
        box-sizing: border-box;
    }

    .select2-container--default .select2-selection--single {
        background-color: #fff;
        border: 1px solid #e5dfdf !important;
        border-radius: 4px;
    }
</style>


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb my-2">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Counter Booking</li>
                    <li class="breadcrumb-item active">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')

        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card first-card">
            <form id="productForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" value="{{ $editData['id'] ?? '' }}">

                <div class="card-body">
                    <div class="row g-3 material-row">

                        <div class="col-md-12 mb-3">
                            <label class="form-label fontweight">Studio Address</label>
                            <div class="d-flex gap-3">
                                @foreach ($studioAddress as $index => $studioAddr)
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="studio_address" id="studio{{ $index }}" value="{{ $studioAddr['id'] }}"
                                        {{ (isset($editData['studio_address']) && $editData['studio_address'] == 'Studio ' . ($index + 1)) ? 'checked' : ($index == 0 ? 'checked' : '') }}>
                                    <label class="form-check-label" for="studio{{ $index }}">
                                        {{ $studioAddr['business_address'] ?? '' }}
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div id="materialRowsContainer">
                            <div class="row g-3 material-row align-items-end">
                                <!-- Material Search -->
                                <div class="col-md-3">
                                    <label for="material_search" class="form-label fontweight">Material Name</label>
                                    <select name="material_id[]" class="form-control material-search">
                                        <option value="" disabled selected>Search by Code or Name</option>
                                        @foreach($materialData as $material)
                                        <option value="{{ $material['id'] }}"
                                            data-price="{{ $material['price'] ?? '' }}"
                                            data-name="{{ $material['material_name'] }}">
                                            {{ $material['material_code'] }} - {{ $material['material_name'] }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Avl Qty -->
                                <div class="col-md-2">
                                    <label class="form-label fontweight">Current Qty</label>
                                    <input type="text" name="avl_qty[]" class="form-control qty text-end validate-numeric" placeholder="0" readonly>
                                </div>

                                <!-- New Qty -->
                                <div class="col-md-2">
                                    <label class="form-label fontweight">Damage Qty</label>
                                    <input type="text" name="new_qty[]" class="form-control qty text-end validate-numeric" placeholder="0" required>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label fontweight">Total Qty</label>
                                    <input type="text" name="total_qty[]" class="form-control total-qty text-end validate-numeric" placeholder="0" required>
                                </div>

                                <!-- Total Qty + Buttons -->
                                <div class="col-md-3 d-flex align-items-end gap-2">
                                    <div class="flex-grow-1">
                                        <label class="form-label fontweight">Remark</label>
                                        <textarea type="text" name="remark[]" rows="1" class="form-control" placeholder="Remark"></textarea>
                                    </div>
                                    <button type="button" class="btn btn-danger btn-sm removeRow">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                    <button type="button" class="btn btn-success btn-sm addRow">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="card-footer text-center">
                    <button type="button" class="btn btn-outline-dark btn-sm me-2" style="border-radius: 10px;">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm btn-style">
                        {{ isset($editData) ? 'Update' : 'Save' }}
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
                                    <th scope="col">Date</th>
                                    <th scope="col">Studio Address</th>
                                    <th scope="col">Material Name</th>
                                    <th scope="col">Current Qty</th>
                                    <th scope="col">Damage Qty</th>
                                    <th scope="col">Total Qty</th>
                                    <th scope="col">Remark</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($damageData as $damage)
                                <tr>
                                    <td>{{ $damage['created_at'] ? $damage['created_at']->format('Y-m-d') : '-' }}</td>
                                    <td>{{ $damage['ComBusinessAddress']['address_title'] ?? '-' }}</td>
                                    <td>{{ $damage['materialMaster']['material_name'] ?? '-' }}</td>
                                    <td>{{ $damage['avl_qty'] ?? '-' }}</td>
                                    <td>{{ $damage['new_qty'] ?? '-' }}</td>
                                    <td>{{ $damage['total_qty'] ?? '-' }}</td>
                                    <td>{{ $damage['remark'] ?? '-' }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- ✅ Scripts -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {

        $(document).on('click', '.addRow', function() {
            const container = $('#materialRowsContainer');
            const lastRow = container.find('.material-row').last();
            const newRow = lastRow.clone();

            newRow.find('.select2').remove();

            newRow.find('select').val(null);
            newRow.find('input').val('');
            newRow.find('input[name="avl_qty[]"]').prop('readonly', true);

            newRow.find('label').remove();

            container.append(newRow);

            newRow.find('.material-search').select2({
                placeholder: "Search by Code or Name",
                allowClear: true,
                width: '100%',
                height: '36px'
            });
        });

        $(document).on('click', '.removeRow', function() {
            const container = $('#materialRowsContainer');
            const rows = container.find('.material-row');

            if (rows.length > 1) {
                const currentRow = $(this).closest('.material-row');
                const isFirstRow = currentRow.is(':first-child');

                currentRow.remove();

                if (isFirstRow) {
                    const newFirst = container.find('.material-row').first();
                    newFirst.find('.col-md-3').eq(0).prepend('<label class="form-label fontweight">Material Name</label>');
                    newFirst.find('.col-md-2').eq(0).prepend('<label class="form-label fontweight">Current Qty</label>');
                    newFirst.find('.col-md-2').eq(1).prepend('<label class="form-label fontweight">Damage Qty</label>');
                    newFirst.find('.col-md-2').eq(2).prepend('<label class="form-label fontweight">Total Qty</label>');
                    newFirst.find('.col-md-3').eq(1).find('.flex-grow-1').prepend('<label class="form-label fontweight">Remark</label>');
                }
            } else {
                Swal.fire('Warning', 'At least one row is required.', 'warning');
            }
        });

        $(document).on('input', 'input[name="new_qty[]"]', function() {
            const row = $(this).closest('.material-row');
            const oldQty = parseFloat(row.find('input[name="avl_qty[]"]').val()) || 0;
            let newQty = parseFloat($(this).val()) || 0;

            if (newQty > oldQty) {
                Swal.fire('Warning', 'Damage Qty cannot be greater than Current Qty', 'warning');
                $(this).val(oldQty);
                newQty = oldQty;
            }

            row.find('input[name="total_qty[]"]').val(oldQty - newQty);
        });

        $(document).on('change', '.material-search', async function() {
            const materialId = $(this).val();
            const studioAddress = $('input[name="studio_address"]:checked').val();
            const row = $(this).closest('.material-row');

            if (!materialId) {
                row.find('input[name="avl_qty[]"]').val('');
                row.find('input[name="new_qty[]"]').val('');
                row.find('input[name="total_qty[]"]').val('');
                return;
            }

            try {
                const jwtToken = await fetchJwtToken();
                const response = await fetch(`${API_BASE_URL}/getDataMaterialEntry/${materialId}/${studioAddress}`, {
                    method: 'GET',
                    headers: {
                        'Authorization': 'Bearer ' + jwtToken,
                        'Accept': 'application/json',
                        'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    row.find('input[name="avl_qty[]"]').val(result.avl_qty ?? 0);

                    const oldQty = parseFloat(result.avl_qty) || 0;
                    const newQty = parseFloat(row.find('input[name="new_qty[]"]').val()) || 0;
                    row.find('input[name="total_qty[]"]').val(oldQty - newQty);
                } else {
                    Swal.fire('Error', result.message || 'Unable to fetch material data', 'error');
                }
            } catch (err) {
                Swal.fire('Error', err.message, 'error');
            }
        });

        $('input[name="studio_address"]').on('change', function() {
            $('#materialRowsContainer .material-search').each(function() {
                $(this).trigger('change');
            });
        });

    });

    document.getElementById('productForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);

        const confirmation = await Swal.fire({
            title: '{{ isset($editData) ? "Update Product" : "Confirm Product" }}',
            text: 'Do you want to {{ isset($editData) ? "update" : "save" }} this product?',
            icon: 'question',
            showCancelButton: true
        });

        if (!confirmation.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const apiUrl = `${API_BASE_URL}/entryMaterialDamage{{ isset($editData) ? "Update" : "Store" }}`;

            const response = await fetch(apiUrl, {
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
                }).then(() => location.reload());
            } else {
                Swal.fire({
                    title: 'Error',
                    text: result.message,
                    icon: 'error',
                    timer: 2000
                });
            }
        } catch (error) {
            Swal.fire({
                title: 'Error',
                text: error.message,
                icon: 'error',
                timer: 2000
            });
        }
    });
</script>

@endsection