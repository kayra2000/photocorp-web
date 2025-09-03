@extends('api.layout.app')
@section('content')


<div class="page-header">
    <div class="page-block">
        <div class="row align-items-center">

            <div class="col-md-12 col-sm-12 col-lg-12">
                <ul class="breadcrumb mb-3">
                    <li class="breadcrumb-item"><a href="{{ route('api.dashboard') }}">Home</a></li>
                    
                    <li class="breadcrumb-item active" aria-current="page">{{ $breadcrumbTitle }}</li>
                </ul>
            </div>
            @include('api.layout.alerts')
            <div class="text-center fs-4 fw-bold heading-color">
                {{ $breadcrumbTitle }}
            </div>



        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card first-card">
            <div class="card second-card">
                <div class="card-body">
                    <div class="row justify-content-center">
                        <div class="col-md-5"> <!-- Centered column -->
                            <form id="changePasswordForm" enctype="multipart/form-data">
                                @csrf
                                <meta name="csrf-token" content="{{ csrf_token() }}">
                                <input type="hidden" name="company_id" value="{{ $company_id }}">
                                <input type="hidden" name="user_email" value="{{ $user_email }}">
                                <input type="hidden" name="user_name" value="{{ $user_name }}">

                                <!-- Old Password -->
                                <div class="mb-3">
                                    <label class="form-label fontweight">Old Password*</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="old_password"
                                            id="old_password" placeholder="Old password" required>
                                        <span class="input-group-text toggle-password" data-target="old_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>

                                <!-- New Password -->
                                <div class="mb-3">
                                    <label class="form-label fontweight">New Password*</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="new_password"
                                            id="new_password" placeholder="New password" required>
                                        <span class="input-group-text toggle-password" data-target="new_password">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>

                                <!-- Confirm Password -->
                                <div class="mb-3">
                                    <label class="form-label fontweight">Confirm Password*</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" name="new_password_confirmation"
                                            id="new_password_confirmation" placeholder="Confirm password" required>
                                        <span class="input-group-text toggle-password"
                                            data-target="new_password_confirmation">
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-center mt-3">
                                    <button type="button" class="btn btn-outline-dark btn-sm me-2"
                                        style="border-radius: 10px;">Cancel</button>
                                    <button type="submit" class="btn btn-primary btn-sm btn-style">Update
                                        Password</button>
                                </div>
                            </form>


                        </div>
                    </div>

                    <div id="responseMessage" class="text-center mt-3"></div>
                </div>
            </div>
        </div>
    </div>
</div>





<script>
    const userEmail = @json($user_email ?? null);
</script>

<script>
    document.getElementById('changePasswordForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const form = this;
        const newPassword = form.querySelector('#new_password').value;
        const confirmPassword = form.querySelector('#new_password_confirmation').value;

        // ✅ Client-side check for password confirmation match
        if (newPassword !== confirmPassword) {
            await Swal.fire({
                icon: 'warning',
                title: 'Mismatch',
                text: 'New password and confirm password do not match.',
            });
            return;
        }

        const formData = new FormData(form);
        const jwtToken = await fetchJwtToken(); // replace with your actual JWT token logic
        if (!jwtToken) return;

        const userEmail = @json($user_email ?? '');
        const url = `${API_BASE_URL}/user/changePassword/${userEmail}`;

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + jwtToken,
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                },
                body: formData
            });

            const result = await response.json();

            if (response.ok) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Password Changed',
                    text: result.message || 'Your password has been updated successfully.',
                    confirmButtonText: 'OK'
                });

                form.reset();
                window.location.href = "{{ route('api.dashboard') }}";

            } else if (response.status === 422) {
                // 🟡 Handle known error message
                if (result.message === 'Old password is incorrect') {
                    await Swal.fire({
                        icon: 'warning',
                        title: 'Incorrect Password',
                        text: result.message,
                    });
                    return;
                }

                // 🟡 Handle Laravel validation errors
                if (result.errors) {
                    let errorHtml = '<ul class="mb-0 ps-3 small">';
                    for (let field in result.errors) {
                        result.errors[field].forEach(msg => {
                            errorHtml += `<li>${msg}</li>`;
                        });
                    }
                    errorHtml += '</ul>';

                    await Swal.fire({
                        icon: 'warning',
                        title: 'Validation Error',
                        html: errorHtml
                    });
                } else {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: result.message || 'An unknown validation error occurred.'
                    });
                }

            } else {
                await Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: result.message || 'An unexpected error occurred.'
                });
            }

        } catch (error) {
            await Swal.fire({
                icon: 'error',
                title: 'Exception',
                text: error.message || 'Something went wrong.'
            });
        }
    });
</script>


<script>
    document.querySelectorAll('.toggle-password').forEach(icon => {
        icon.addEventListener('click', () => {
            const input = document.getElementById(icon.getAttribute('data-target'));
            const iconElement = icon.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                iconElement.classList.remove('fa-eye');
                iconElement.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                iconElement.classList.remove('fa-eye-slash');
                iconElement.classList.add('fa-eye');
            }
        });
    });
</script>

@endsection