@extends('api.layout.app')
@section('content')


<!-- [ Main Content ] start -->
<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">
            <div class="col-md-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>

                    <li class="breadcrumb-item" aria-current="page">Ceremony Calender </li>
                    <li class="breadcrumb-item" aria-current="page">Order Report </li>
                </ul>
            </div>
        </div>


        <div class="row align-items-center">
            <div class="col-md-4">
                <h5 class="card-title m-0 text-primary">Post Production View</h5>
            </div>
        </div>
        @include('api.layout.alerts')

    </div>
</div>
<div class="row">
    <div class="col-md-12 ">
        <div class="card first-card">

            <div class="card-body p-0">
                <div class="row rounded py-2" style="background-color:#dae7f5">
                    <div class="col-md-12 ">
                        <div class="row mb-1 py-2">
                            <div class="d-flex col-sm-4 col-md-6 col-lg-3 ">
                                <strong>Customer ID :</strong>
                                <span>{{ $postProductionData['customer']['customer_id'] ?? '—'}}</span>
                            </div>

                            <div class="d-flex col-sm-4 col-md-6 col-lg-3 ">
                                <strong>Customer Name :</strong>
                                <span>{{ $postProductionData['customer']['customer_name'] ?? '—'}}</span>
                            </div>

                            <div class="d-flex  col-sm-4 col-md-6 col-lg-3 ">
                                <strong>Event ID :</strong>
                                <span>{{ $postProductionData['event_id'] ?? '—' }}</span>
                            </div>



                            <div class="d-flex  col-md-6 col-lg-3 ">
                                <strong>Event Name :</strong>
                                <span>{{ $postProductionData['eventName']['name'] ?? '—' }}</span>

                            </div>

                        </div>

                    </div>
                </div>

                <div class="row mt-2">
                    <div class="border rounded mb-2">

                        <!-- services -->

                        <div class="row mt-4">
                            <div class="col-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover responsive">
                                        <thead class="thead-red">
                                             <tr>
                                                <th scope="col">Action</th>
                                                <th scope="col">Ceremony Name</th>
                                                <th scope="col">Service Name</th>
                                                <th scope="col">Raw File Name</th>
                                                <th scope="col">Raw File Location</th>
                                                <th scope="col">Crew Name</th>
                                                <th scope="col">Editor Name</th>
                                                <th scope="col">Edited File</th>
                                                <th scope="col">Edited File Location</th>
                                                <th scope="col">Upload Date</th>
                                                <th scope="col">Due Date</th>
                                                <th scope="col">Duration</th>
                                                <th scope="col">Delivered Date</th>
                                                <th scope="col">Priority</th>
                                                <th scope="col">Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody id="postProductionTableBody" style="font-size: 15px;">

                                            <!-- Post Production data will be loaded dynamically here -->
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="mb-2">
                                <div class="row mt-4">
                                    <div class="col-12">
                                        <form id="postProductionForm" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="company_id" value="{{ $postProductionData['customer']['company_id'] ?? ''}}">
                                            <input type="hidden" name="event_name" id="eventId" value="{{ $postProductionData['event_name'] ?? ''}}">
                                            <input type="hidden" name="event_id" id="eventIds" value="{{ $postProductionData['id'] ?? ''}}">

                                            <input type="hidden" name="tblevent_id" id="tblevent_id" value="{{ $postProductionData['id'] ?? ''}}">
                                            <input type="hidden" name="customer_id" value="{{ $postProductionData['customer_id'] ?? ''}}">
                                            <input type="hidden" id="postProductionId" name="id" value="">
                                            <div class="table-responsive">
                                                <table class="table table-bordered table-hover responsive">
                                                    <thead class="thead-red">
                                                        <tr>
                                                            <th scope="col">Ceremony Name</th>
                                                            <th scope="col">Service Name</th>
                                                            <th scope="col">Raw File Name</th>
                                                            <th scope="col">Raw File Location</th>
                                                            <th scope="col">Crew Name</th>
                                                            <th scope="col">Editor Name</th>
                                                            <th scope="col">Edited File</th>
                                                            <th scope="col">Edited File Location</th>
                                                            <th scope="col">Upload Date</th>
                                                            <th scope="col">Due Date</th>
                                                            <th scope="col">Priority</th>
                                                            <th scope="col">Remarks</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                         <td>
                                                                <select class="form-control input-design" id="ceremonyName" name="ceremony_id">
                                                                    <option value="" disabled selected>Select</option>
                                                                    @foreach($ceremonyDetails as $ceremonyDetail)
                                                                    <option value="{{ $ceremonyDetail['id'] }}">{{ $ceremonyDetail['ceremony_type_name']}}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control input-design" id="serviceName" name="service_id">
                                                                    <option value="" disabled selected>Select</option>
                                                                    <!-- options though js -->
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="file_name" class="form-control input-design"
                                                                    id="file" placeholder="Raw File Name">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="file_location" class="form-control input-design"
                                                                    id="file_location" placeholder="Raw File location">
                                                            </td>
                                                            <td>
                                                                <select class="form-control input-design" id="crewName" name="crew_id">
                                                                    <option value="" disabled selected>Select</option>
                                                                    <!-- options thourgh js after services selected  -->

                                                                </select>
                                                            </td>
                                                            <td>
                                                                <select class="form-control input-design" id="editorName" name="editor_id">
                                                                    <option value="" disabled selected>Select </option>
                                                                    @foreach($editorDetails as $editorDetail)

                                                                    <option value="{{ $editorDetail['id'] }}">{{ $editorDetail['crew_name'] }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </td>
                                                            <td>
                                                                <input type="text" name="edited_file" class="form-control input-design"
                                                                    id="editedFile" placeholder="Edited File Name">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="edited_file_location" class="form-control input-design"
                                                                    id="editedFileLocation" placeholder="Edited File Location Name">
                                                            </td>
    
                                                            <td>
                                                                <input type="date" name="upload_date" class="form-control input-design"
                                                                    id="upload_date">
                                                            </td>
                                                            <td>
                                                                <input type="date" name="due_date" class="form-control input-design"
                                                                    id="due_date">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="priority" class="form-control input-design "
                                                                    id="priority" placeholder="Priority">
                                                            </td>
                                                            <td>
                                                                <input type="text" name="remarks" class="form-control input-design"
                                                                    id="remarks" placeholder="Remarks">
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-center gap-2">
                        <button type="submit" name="submitBtn" class="btn btn-primary btn-sm btn-style">Save</button>
                        <button type="button" class="btn btn-outline-dark btn-sm me-2"
                            style="border-radius: 10px;">Cancel</button>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>


<style>
    .disabled-link {
        pointer-events: none;
        color: #999 !important;
        text-decoration: none;
    }

    .position-relative {
        position: relative;
    }

    /* Fix for visibility and position of dropdown inside table cell */
    table td {
        position: relative;
        overflow: visible !important;
    }

    /* Ensure the dropdown is above everything */
    .actionMenu {
        position: absolute;
        left: 15px;
        transform: translateY(-100%);
        background-color: white;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        display: none;
        /* hide by default */
    }
</style>
<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>

<script>
    document.addEventListener('DOMContentLoaded', async () => {
        console.log("📦 Page loaded - fetching Post Production data...");
        await loadPostProductionData();
        setupCascadingDropdowns();
    });



    document.getElementById('postProductionForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = e.target;
        const formData = new FormData(form);
        const uploadDate = formData.get('upload_date');
        const dueDate = formData.get('due_date');
        const submitBtn = form.querySelector('button[type="submit"]');

        const id = formData.get('id');


        //Debug log form data
        const formValues = [];
        formData.forEach((value, key) => {
            formValues[key] = value;
        });
        console.log("🧾 Form Data Submitted:", formValues);
        console.table(formValues);


        if (uploadDate > dueDate) {
            await Swal.fire({
                icon: 'warning',
                title: 'Invalid Dates',
                text: 'Upload Date cannot be greater than Due Date.',
                confirmButtonText: 'OK'
            });
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.innerHTML = id ? 'Updating...' : 'Saving...';
        }


        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('JWT token not found');
            if (id) {
                formData.append('_method', 'PUT');
            }

            const url = id ? `${API_BASE_URL}/post-production/${id}` : `${API_BASE_URL}/post-production`;

            const response = await fetch(url, {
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
                await Swal.fire({
                    icon: 'success',
                    title: result.message || (id ? 'Updated successfully!' : 'Saved successfully!'),
                    showConfirmButton: false,
                    timer: 1500
                });

                form.reset();
                document.getElementById('postProductionId').value = '';
                await loadPostProductionData();
            } else if (response.status === 422) {
                showValidationErrors(result.errors);
            } else {
                throw new Error(result.message || 'Something went wrong');
            }
        } catch (error) {
            console.error('Submission error:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Something went wrong during submission.',
                timer: 1500
            });
        } finally {
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.innerHTML = id ? 'Update' : 'Save';
            }
        }

    });

    async function loadPostProductionData() {
        const tbody = document.getElementById('postProductionTableBody');

        // show loading state
        tbody.innerHTML = `
            <tr>
                <td colspan="12" class="text-end">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </td>
            </tr>
        `;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('No JWT token available');

            const eventId = document.querySelector('input[name="event_id"]').value;
            const customerId = document.querySelector('input[name="customer_id"]').value;
            const companyId = document.querySelector('input[name="company_id"]').value;
            const response = await fetch(`${API_BASE_URL}/post-production?event_id=${eventId}&customer_id=${customerId}&company_id=${companyId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });

            const data = await response.json();
            console.log("🗃️ Fetched Post Production data:", data)
            if (!Array.isArray(data) || data.length === 0) {
                await Swal.fire({
                    icon: 'info',
                    title: 'No Data',
                    text: 'No post production records found.',
                    timer: 2000
                });
                renderPostProduction([]);
                return;
            }
            renderPostProduction(data);
        } catch (error) {
            console.error('Error loading post production data:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Failed to Load',
                text: error.message,
                timer: 2000
            });
            tbody.innerHTML = `
                <tr>
                    <td colspan="12" class="text-center">
                        ${error.message}
                     </td>
                </tr>`;
        }

    }

    function calculateDuration(dueDate, deliveredDate = null) {
        const today = new Date();

        if (deliveredDate) {
            const delivered = new Date(deliveredDate);
            const diffTime = Math.abs(delivered - today);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            return `<span class="text-success">${diffDays} day(s)</span>`;
        }

        if (dueDate) {
            const due = new Date(dueDate);
            const diffTime = due - today;
            const diffDays = Math.ceil(Math.abs(diffTime) / (1000 * 60 * 60 * 24));

            if (due < today) {
                return `<span class="text-danger">${diffDays} day(s) </span>`;
            } else {
                return `<span class="text-info">${diffDays} day(s) </span>`;
            }
        }

        return '<span class="text-muted">—</span>';
    }



    function renderPostProduction(data) {
        const tbody = document.getElementById('postProductionTableBody');
        tbody.innerHTML = '';
        if (data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="12" class="text-center">
                     No post production records found
                    </td>
            </tr>`;
            return;
        }

        data.forEach(postProduction => {
            const isDelivered = postProduction.deliverd_status === 1;
            const customerId = document.querySelector('input[name="customer_id"]').value;
            const editParams = new URLSearchParams({
                event_id: postProduction.event_id,
                ceremony_id: postProduction?.ceremony?.id || '',
                customer_id: customerId,
                crew_id: postProduction.crew_id,
            }).toString();
            const editImageUrl = `/api/getUploadImageById/${postProduction.service_id}?${editParams}`;
            const row = `
            <tr>
                    <td class="position-relative" style="text-align: justify;">
                        <i class="fa-solid fa-ellipsis-vertical" style="cursor: pointer;" onclick="toggleActionMenu(this)"></i>
                        <div class="actionMenu position-absolute bg-white border rounded shadow" style="display: none; z-index: 1000;">
                            <ul class="m-0 p-2 list-unstyled"> 
                                <li>
                                    <a href="#" class=" ${isDelivered ? 'disabled-link' : ''}" ${isDelivered ? 'onclick="return false;"' : `onclick="editPostProduction(${postProduction.id})"`}>
                                        <i class="fa fa-edit me-1 ${isDelivered ? 'text-muted' : 'text-warning'}"></i> Edit
                                    </a>
                                </li>
                                <li>
                                    <a href="#" class="deliver-option ${isDelivered ? 'disabled-link' : ''}" ${isDelivered ? 'onclick="return false;"' : `onclick="markAsDelivered(${postProduction.id})"`}>
                                        <i class="fa fa-check-circle me-1 ${isDelivered ? 'text-muted' : 'text-success'}"></i>Mark for Delivered
                                    </a>
                                </li>

                                 <li>
                                   <a href="#" 
                                    class="uploadimage-option" 
                                    data-id="${postProduction.service_id}" 
                                    data-url="${editImageUrl}" 
                                    title="Upload Image">
                                    <i class="fa fa-upload text-primary"></i> Upload Image
                                    </a>
                                                                        
                               </li>

                            </ul>
                        </div>
                    </td>
                      <td>${postProduction?.ceremony?.name ?? '—'}</td>
                    <td>${postProduction?.services?.booking_for_name ?? '—'}</td>
                    <td>${postProduction.file_name ?? '—'}</td>
                    <td>${postProduction.file_location ?? '—'}</td>
                    <td>${postProduction?.crews?.crew_name ?? '—'}</td>
                    <td>${postProduction?.editor?.crew_name ?? '—'}</td>
                    <td>${postProduction.edited_file ?? '—'}</td>
                    <td>${postProduction.edited_file_location ?? '—'}</td>
                    <td>${postProduction.upload_date ?? '—'}</td>
                    <td>${postProduction.due_date ?? '—'}</td>
                    <td>${calculateDuration(postProduction.due_date, postProduction.deliverd_date)}</td>
                    <td>${postProduction.deliverd_date ?? '—'}</td>
                    <td>${postProduction.priority ?? '—'}</td>
                    <td>${postProduction.remarks ?? '—'}</td>
            </tr>`;
            tbody.insertAdjacentHTML('beforeend', row);
        });
        console.log("✅ Post Production table updated with", data.length, "rows");
    }



    function showValidationErrors(errors) {
        let errorMessages = '';

        for (const key in errors) {
            if (errors.hasOwnProperty(key)) {
                errorMessages += `• ${errors[key][0]}\n`;
            }
        }

        Swal.fire({
            icon: 'warning',
            title: 'Validation Error',
            text: errorMessages,
            confirmButtonText: 'OK'
        });
    }
    // Close action menus when clicking outside
    document.addEventListener('click', function() {
        document.querySelectorAll('.actionMenu').forEach(menu => {
            menu.style.display = 'none';
        });
    });


    function toggleActionMenu(icon) {
        event.stopPropagation(); // prevent bubbling to document

        // Close other menus
        document.querySelectorAll('.actionMenu').forEach(m => {
            if (m !== icon.nextElementSibling) {
                m.style.display = 'none';
            }
        });

        // Toggle this menu
        const menu = icon.nextElementSibling;
        menu.style.display = menu.style.display === 'block' ? 'none' : 'block';
    }



    async function markAsDelivered(id) {
        console.log("Deliver clicked for ID:", id);

        const confirm = await Swal.fire({
            title: 'Are you sure?',
            text: "Mark this as delivered?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Yes, Mark Delivered',
            cancelButtonText: 'Cancel'
        });

        if (!confirm.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('JWT token not found');

            const response = await fetch(`${API_BASE_URL}/post-production-delivered/${id}`, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: JSON.stringify({
                    deliverd_status: 1,
                    deliverd_date: new Date().toISOString().split('T')[0] // otional: set today's date

                })
            });

            const result = await response.json();
            if (response.ok) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Marked as Delivered',
                    text: result.message || `ID ${id} updated successfully.`,
                    timer: 1500
                });
                await loadPostProductionData(); // refresh table
            } else {
                throw new Error(result.message || 'Update Delivered  failed.')
            }

        } catch (error) {
            console.error("❌ Delivery update error:", error);
        }
        await Swal.fire({
            icon: 'error',
            title: 'Failed to Update',
            text: error.message || 'Something went wrong.',
            timer: 2000
        })
    }

    function setupCascadingDropdowns() {
        const ceremonySelect = document.getElementById('ceremonyName');
        const serviceSelect = document.getElementById('serviceName');
        const crewSelect = document.getElementById('crewName');
        const eventId = document.getElementById('eventId').value;
        const tblEventId = document.getElementById('tblevent_id').value;

        ceremonySelect.addEventListener('change', async function() {
            const ceremonyId = this.value;
            await loadServiceOptions(tblEventId, eventId, ceremonyId);
            crewSelect.innerHTML = '<option value="" disabled selected>Select</option>';
        });

        serviceSelect.addEventListener('change', async function() {
            const ceremonyId = ceremonySelect.value;
            const serviceId = this.value;
            await loadCrewOptions(tblEventId,eventId, ceremonyId, serviceId);
        });
    }



    async function editPostProduction(id) {
        console.log("✏️ Edit clicked for ID:", id);

        Swal.fire("Edit Clicked", "Are You Sure Want To Edit This Record?", "info");

        const confirm = await Swal.fire({
            title: 'Edit Clicked',
            text: "Are you sure you want to edit this record?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: "Yes, Edit",
            cancelButtonText: 'Cancel'
        });

        if (!confirm.isConfirmed) return;

        try {
            const jwtToken = await fetchJwtToken();
            if (!jwtToken) throw new Error('JWT token not found');

            const response = await fetch(`${API_BASE_URL}/post-production/${id}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'Accept': 'application/json',
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });

            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Failed to fetch data');

            const data = result.data ?? result; // depends on your controller's return

            console.log("🎯 Data to populate form:", data);
            const form = document.getElementById('postProductionForm');
            const eventId = document.getElementById('eventId').value;
            const tblEventId = document.getElementById('tblevent_id').value;

            // Populate form fields
            document.getElementById('ceremonyName').value = data.ceremony_id;

            // Set values for direct fields
              document.getElementById('editorName').value = data.editor_id;
            document.getElementById('file').value = data.file_name;
            document.getElementById('file_location').value = data.file_location;
            document.getElementById('upload_date').value = data.upload_date;
            document.getElementById('editedFile').value = data.edited_file;
            document.getElementById('editedFileLocation').value = data.edited_file_location;
            document.getElementById('priority').value = data.priority;
            document.getElementById('due_date').value = data.due_date;
            document.getElementById('remarks').value = data.remarks;

            // Add hidden input for edit mode (or reuse if exists)
            let hiddenId = document.getElementById('postProductionId');
            if (!hiddenId) {
                hiddenId = document.createElement('input');
                hiddenId.type = 'hidden';
                hiddenId.id = 'postProductionId';
                hiddenId.name = 'id';
                form.appendChild(hiddenId);
            }
            hiddenId.value = id;

            // Load service options first based on ceremony_id
            await loadServiceOptions(tblEventId, eventId, data.ceremony_id, data.service_id);

            // Then load crew options based on ceremony_id and service_id
            await loadCrewOptions(tblEventId, eventId, data.ceremony_id, data.service_id, data.crew_id);



        } catch (error) {
            console.error('❌ Error fetching edit data:', error);
            await Swal.fire({
                icon: 'error',
                title: 'Error',
                text: error.message || 'Failed to load record for editing'
            });
        }
    }


    async function loadServiceOptions(tblEventId, eventId, ceremonyId, selectedService = '') {
        const serviceSelect = document.getElementById('serviceName');
        serviceSelect.innerHTML = '<option value="" disabled selected>Loading...</option>';
        try {
            const jwtToken = await fetchJwtToken();
            const response = await fetch(`${API_BASE_URL}/services_details_regarding_ceremony/${tblEventId}/${eventId}/${ceremonyId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });
            const data = await response.json();
            console.log("huui", data);
            serviceSelect.innerHTML = '<option value="" disabled selected>Select</option>';
            data.forEach(service => {
                const option = document.createElement('option');
                option.value = service.booking_for_name;
                option.textContent = service.booking_for_name;
                if (option.value === selectedService) option.selected = true;
                serviceSelect.appendChild(option);
            });
        } catch (err) {
            console.error('Error loading services:', err);
            serviceSelect.innerHTML = '<option>Error loading</option>';
        }
    }



    async function loadCrewOptions(tblEventId, eventId, ceremonyId, serviceId, selectedCrew = '') {
        const crewSelect = document.getElementById('crewName');
        crewSelect.innerHTML = '<option value="" disabled selected>Loading...</option>';
        try {
            const jwtToken = await fetchJwtToken();
            const response = await fetch(`${API_BASE_URL}/crews_details_regarding_services/${tblEventId}/${eventId}/${ceremonyId}/${serviceId}`, {
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });
            const data = await response.json();
            console.log(data);
            crewSelect.innerHTML = '<option value="" disabled selected>Select</option>';
            data.forEach(crew => {
                const option = document.createElement('option');
                option.value = crew.crew_id;
                option.textContent = crew.crew_name;
                if (option.value == selectedCrew) option.selected = true;
                crewSelect.appendChild(option);
            });
        } catch (err) {
            console.error('Error loading crew:', err);
            crewSelect.innerHTML = '<option>Error loading</option>';
        }
    }
</script>



<script>
    $(document).on('click', '.uploadimage-option', async function(e) {
        e.preventDefault();
        const id = $(this).data('id');
        const url = $(this).data('url');
        const confirm = await Swal.fire({
            title: 'Edit Confirmation',
            text: `Do you want to edit this record (Service: ${id})?`,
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





<!-- Footer Start -->
@endsection
<!-- Footer End -->