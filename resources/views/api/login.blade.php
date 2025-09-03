<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
    <link rel="icon" href="{{ asset('assets/images/crop_logo.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body.swal2-height-auto {
            /* height: auto !important; */
            height: 100vh !important;
        }

        body {
            background-image: url('../asset/login-bg.jpg');
            /* Background image */
            background-size: cover;
            background-position: center;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 20px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .header img {
            height: 50px;
            /* Adjust logo height */
        }

        .login-card {
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
            color: #002c85 !important;
            padding: 70px;
            font-size: 17px;
            position: absolute;
            left: 18vw;
            box-shadow: 8px 8px 20px rgba(0, 0, 0, 0.4);
            width: 100%;
            /* Responsive width */
            height: 450px;
            max-width: 450px;
        }

        .login-btn {
            background-color: #002c85;
            color: #fff;
        }

        .btn-login:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .form-control {
            border-radius: 25px;
            /* Rounded input fields */
        }

        .btn-login {
            border-radius: 25px;
            /* Rounded button */
        }

        .eye-icon {
            cursor: pointer;
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .login-card {
                width: 80%;
                padding: 20px;
            }
        }

        @media (max-width: 690px) {
            .login-card {
                position: static;
                width: 80%;
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .login-card {
                width: 90%;
                padding: 15px;
            }

            .header img {
                height: 30px;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                width: 95%;
                padding: 10px;
            }

            .header {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="../asset/IndicorpLogo.jpg" alt="Logo 1" style="background: transparent; mix-blend-mode: multiply; border-radius: 4px;"
            height="32"> <!-- Left Logo -->
        <img src="../asset/PhotoCorpLogo.PNG" alt="Logo 2"> <!-- Right Logo -->
    </div>

    <div class="login-card">
        <p id="message" style="margin-top: -40px;text-align: center;"></p>
        <h2 class="text-center ">{{ $breadcrumbTitle }}</h2>
        <form id="loginForm" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="email">Mobile Number / Email</label>
                <input type="text" class="form-control" name="email" id="email" placeholder="Enter your mobile number or email"
                    required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Enter your password"
                        required>
                    <div class="input-group-append">
                        <span class="input-group-text eye-icon" id="togglePassword">
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </span>
                    </div>
                </div>
            </div>
            <div class="d-flex  justify-content-between align-items-center">
                <div class="form-check">
                    <input class="form-check-input input-primary" type="checkbox" id="customCheckc1" checked="">
                    <label class="form-check-label text-muted" for="customCheckc1">I am not a Robot</label>
                </div>
                <h6 class="text-secondary f-w-400 mb-0"><a href="{{route('api.forgotPass')}}" class="link-primary">Forgot Password?</a></h6>
            </div>
            <!-- <button type="submit" class="btn  btn-login btn-block login-btn mt-3">Login</button> -->
            <button type="submit" class="btn btn-login btn-block login-btn mt-3" id="loginButton">
                <span id="loginText">Login</span>
                <span id="loginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>
            <div class="d-flex justify-content-between align-items-end mt-4">
                <h6 class="f-w-500 mb-0"> Don't have an Account?<a href="/api/register"
                        class="link-primary">Register</a></h6>

            </div>
        </form>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye-slash');
        });
    </script>

    <script>
        const API_BASE_URL = "{{ $API_BASE_URL }}";
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const url = `${API_BASE_URL}/user/login`;
            const formData = new FormData(form);

            // Get button elements
            const loginButton = document.getElementById('loginButton');
            const loginText = document.getElementById('loginText');
            const loginSpinner = document.getElementById('loginSpinner');


            // Show spinner and disable button
            loginText.textContent = 'Logging in...';
            loginSpinner.classList.remove('d-none');
            loginButton.classList.add('btn-disabled');


            try {
                const response = await fetch(url, {
                    method: 'POST',
                    // headers: {
                    //     'Accept': 'application/json',
                    // },
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },

                    // body: formData

                    body: JSON.stringify({
                        email: form.email.value,
                        password: form.password.value
                    })

                });


                const result = await response.json();

                if (response.ok) {
                    if (!result.token) {
                        await Swal.fire({
                            icon: 'error',
                            title: 'Login Error',
                            text: 'Token not received from server.'
                        });
                        return;
                    }
                    const sessionResponse = await fetch('/store-token', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify({
                            token: result.token,
                            user_id: result.user?.id || result.user_id,
                            company_id: result.user?.company_id || result.company_id,
                            user_role: result.user?.role || result.user_role,
                            user_role_master_id: result.user?.role_master_id || result.user_role_master_id,
                            user_name: result.user?.name || result.user_name,
                            user_email: result.user?.email || result.user_email,
                            menuIds: result.menuIds || []

                        })


                    });

                    const sessionResult = await sessionResponse.json();

                    if (!sessionResponse.ok) {
                        await Swal.fire({
                            icon: 'error',
                            title: 'Session Error',
                            text: 'Failed to store token in session.'
                        });
                        return;
                    }
                    await Swal.fire({
                        icon: 'success',
                        title: 'Login Successful',
                        text: 'Redirecting to dashboard...',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                    }).then(() => {
                        window.location.href = "{{ route('api.dashboard') }}";
                    });

                } else {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: result.error || 'Unknown error occurred.'
                    });
                }

            } catch (error) {
                console.error("Login Error:", error);
                await Swal.fire({
                    icon: 'error',
                    title: 'Request Error',
                    text: error.message || 'Network request failed.'
                });
            } finally {
                // Always restore button state
                loginText.textContent = 'Login';
                loginSpinner.classList.add('d-none');
                loginButton.classList.remove('btn-disabled');
            }
        });
    </script>



    <script>
        function showAlert(type, messageHtml) {

            document.getElementById('message').innerHTML = `${messageHtml}`;

            setTimeout(() => {
                const alert = document.getElementById('autoDismissAlert');
                if (alert) {
                    alert.classList.remove('show');
                    alert.classList.add('fade');
                    setTimeout(() => alert.remove(), 30000);
                }
            }, 30000);
        }
    </script>

</body>

</html>