@extends('api.layout.app')
@section('content')

<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb my-2">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Counter Booking</li>
                    <li class="breadcrumb-item active">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
        </div>
        @include('api.layout.alerts')
        <div class="row align-items-center">
            <div class="col-md-6 d-flex align-items-center">
                <h5 class="card-title m-0 text-primary">{{ $breadcrumbTitle }}</h5>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="row">
    <div class="col-md-12">
        <div class="card first-card shadow-sm">
            <form id="filterForm" class="p-3">
                @csrf
                <div class="row g-3 align-items-center">
                    <!-- Studio Address -->
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Studio Address</label>
                        <div class="d-flex flex-wrap gap-3">
                            @foreach ($studioAddress as $index => $studioAddr)
                            <div class="form-check">
                                <input class="form-check-input" type="radio"
                                    name="studio_address"
                                    id="studio{{ $index }}"
                                    value="{{ $studioAddr['id'] }}"
                                    {{ $index == 0 ? 'checked' : '' }}>
                                <label class="form-check-label" for="studio{{ $index }}">
                                    {{ $studioAddr['business_address'] ?? 'N/A' }}
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Material Dropdown -->
                    <div class="col-md-6">
                        <label for="material_search" class="form-label fw-bold">Material Name</label>
                        <select name="material_id[]" class="form-select material-search">
                            <option value="" disabled selected>Search by Code or Name</option>
                            @foreach($materialData as $material)
                            <option value="{{ $material['id'] }}">
                                {{ $material['material_code'] }} - {{ $material['material_name'] }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Summary Report -->
<div class="content mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white fw-bold">
            <i class="bi bi-journal-text me-2"></i> Material Summary Report
        </div>
        <div class="card-body">

            <!-- Loader -->
            <div id="tableLoader" class="text-center my-3" style="display: none;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Fetching summary report...</p>
            </div>

            <!-- Report Table -->
            <div id="summaryReport" class="table-responsive">
                <div class="text-center text-muted py-4">
                    Please select Studio & Material to view report.
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Script -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const studioRadios = document.querySelectorAll('input[name="studio_address"]');
        const materialSelect = document.querySelector('select[name="material_id[]"]');
        const summaryReport = document.getElementById("summaryReport");
        const loader = document.getElementById("tableLoader");

        async function fetchReport() {
            const studioId = document.querySelector('input[name="studio_address"]:checked')?.value;
            const materialId = materialSelect.value;

            if (!studioId || !materialId) return;

            loader.style.display = "block";
            summaryReport.innerHTML = "";

            try {
                const jwtToken = await fetchJwtToken();
                const response = await fetch(`${API_BASE_URL}/material-report?studio_id=${studioId}&material_id=${materialId}`, {
                    method: "GET",
                    headers: {
                        "Authorization": "Bearer " + jwtToken,
                        "Accept": "application/json",
                        "X-Company-Id": sessionStorage.getItem("company_id") ?? ""
                    }
                });

                const result = await response.json();
                loader.style.display = "none";

                if (response.ok && result.data?.length > 0) {
                    let table = `
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th>Date</th>
                                    <th>IN</th>
                                    <th>OUT</th>
                                    <th>Damage</th>
                                    <th>Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    let Quantity = 0;
                    let totalIn = 0, totalOut = 0, totalDamage = 0;

                    result.data.forEach(row => {
                        const materialIn = parseFloat(row.material_in ?? 0);
                        const materialOut = parseFloat(row.material_out ?? 0);
                        const materialDamage = parseFloat(row.material_damage ?? 0);

                        Quantity += materialIn - (materialOut + materialDamage);

                        totalIn += materialIn;
                        totalOut += materialOut;
                        totalDamage += materialDamage;

                        table += `
                            <tr>
                                <td>${row.date ?? '-'}</td>
                                <td class="text-success fw-bold">${materialIn}</td>
                                <td class="text-danger fw-bold">${materialOut}</td>
                                <td class="text-warning fw-bold">${materialDamage}</td>
                                <td class="text-primary fw-bold">${Quantity}</td>
                            </tr>
                        `;
                    });

                    table += `
                            <tr class="table-secondary fw-bold">
                                <td>TOTAL</td>
                                <td class="text-success">${totalIn}</td>
                                <td class="text-danger">${totalOut}</td>
                                <td class="text-warning">${totalDamage}</td>
                                <td class="text-primary">${Quantity}</td>
                            </tr>
                        </tbody>
                        </table>
                    `;

                    summaryReport.innerHTML = table;

                } else {
                    summaryReport.innerHTML = `
                        <div class="text-center text-muted py-4">No data found</div>`;
                }
            } catch (error) {
                loader.style.display = "none";
                summaryReport.innerHTML = `
                    <div class="text-center text-danger py-4">
                        Error: ${error.message}
                    </div>`;
            }
        }

        studioRadios.forEach(radio => radio.addEventListener("change", fetchReport));
        materialSelect.addEventListener("change", fetchReport);
    });
</script>

@endsection
