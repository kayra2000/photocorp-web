<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
    <link rel="icon" href="{{ asset('assets/images/logo_photo.png')}}" type="image/x-icon">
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
            justify-content: center;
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

        .text-box {
            position: absolute;
            margin-top: 60px;
            right: 5vw;
            width: 100%;
            height: 200px;
            max-width: 150px;
        }

        .indi-logo {
            position: absolute;
            margin-top: 60px;
            right: 10vw;
            bottom: 5vw;
            width: 100%;

            max-width: 250px;
        }

        /* Large tablets and small desktops */
        @media (max-width: 1024px) {
            .text-box {
                right: 2%;
                width: 200px;
            }

            .text-box h2 {
                font-size: 20px;
            }

            .login-card {
                left: 0;
                position: static;
                margin: 20px auto;
            }
        }

        /* Tablets */
        @media (max-width: 768px) {
            body {
                background-attachment: scroll;
                padding: 10px;
            }

            .header {
                padding: 15px;
                position: relative;
                margin-bottom: 20px;
            }

            .header img {
                height: 40px;
            }

            .login-card {
                width: 95%;
                max-width: 400px;
                padding: 30px 25px;
                position: static;
                margin: 0 auto;
            }

            .text-box {
                position: static;
                transform: none;
                width: 100%;
                margin: 20px 0;
                order: -1;
                height: 25px;
                max-width: 300px;
            }

            .text-box h2 {
                font-size: 18px;
                margin-bottom: 20px;
            }

            .indi-logo {
                position: static;
                width: 95%;
                max-width: 400px;
                margin: 20px auto 0;
                text-align: center;
            }

            body {
                flex-direction: column;
                justify-content: flex-start;
                min-height: 100vh;
            }
        }

        /* Small tablets and large phones */
        @media (max-width: 690px) {
            .login-card {
                width: 98%;
                padding: 25px 20px;
                border-radius: 10px;
            }

            .form-control {
                padding: 10px 15px;
                font-size: 14px;
            }

            .btn-login {
                padding: 10px 15px;
                font-size: 14px;
            }

            .text-box h2 {
                font-size: 16px;
            }
        }

        /* Mobile phones */
        @media (max-width: 576px) {
            body {
                padding: 5px;
            }

            .header {
                padding: 10px 5px;
                margin-bottom: 10px;
            }

            .header img {
                height: 35px;
            }

            .login-card {
                width: 100%;
                padding: 20px 15px;
                border-radius: 8px;
                font-size: 14px;
                min-height: auto;
            }

            .login-card h2 {
                font-size: 20px;
                margin-bottom: 20px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .form-group label {
                font-size: 13px;
                margin-bottom: 5px;
            }

            .form-control {
                padding: 8px 12px;
                font-size: 14px;
                border-radius: 20px;
            }

            .btn-login {
                padding: 10px;
                font-size: 14px;
                border-radius: 20px;
            }

            .text-box h2 {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .indi-logo {
                font-size: 11px;
                padding: 10px;
            }

            .d-flex.justify-content-between {
                flex-direction: column;
                align-items: flex-start;
            }

            .d-flex.justify-content-between .form-check {
                margin-bottom: 10px;
            }
        }

        /* Extra small phones */
        @media (max-width: 480px) {
            .header img {
                height: 30px;
            }

            .login-card {
                /* padding: 27px 10px; */
                /* margin: 5px; */
                height: 380px;
                padding-top: 40px;
            }


            .login-card h2 {
                font-size: 18px;
            }

            .form-control {
                font-size: 13px;
                padding: 6px 10px;
            }

            .btn-login {
                font-size: 13px;
                padding: 8px;
            }

            .text-box h2 {
                font-size: 15px;
            }

            .indi-logo {
                font-size: 10px;
                padding: 8px;
            }
        }

        /* Very small screens */
        @media (max-width: 360px) {
            .login-card {
                padding: 12px 8px;
            }

            .login-card h2 {
                font-size: 16px;
            }

            .form-control,
            .btn-login {
                font-size: 12px;
            }

            .text-box h2 {
                font-size: 11px;
            }
        }

        /* Landscape orientation on phones */
        @media (max-height: 500px) and (orientation: landscape) {
            .header {
                position: relative;
                margin-bottom: 10px;
                padding: 5px;
            }

            .login-card {
                padding: 15px;
                min-height: auto;
            }

            .text-box {
                display: none;
            }

            .indi-logo {
                position: static;
                margin-top: 10px;
                padding: 5px;
            }

            body {
                min-height: auto;
                padding: 5px;
            }
        }

        /* High DPI screens */

        /* Dark mode support */
    </style>
</head>

<body>

    <div class="header">
        <!--<img src="../asset/IndicorpLogo.jpg" alt="Logo 1" style="background: transparent; mix-blend-mode: multiply; border-radius: 4px;"-->
        <!--    height="32"> -->
        <img src="../asset/PhotoCorpLogo.PNG" alt="Logo 2"> <!-- Right Logo -->
    </div>

    <div class="login-card">
        <p id="message" style="margin-top: -40px;text-align: center;"></p>
        <h2 class="text-center ">{{ $breadcrumbTitle }}</h2>
        <form id="loginForm" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label for="email">Username</label>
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

                    <input class="form-check-input input-primary" type="checkbox" id="customCheckc1">

                    <label class="form-check-label text-muted" for="customCheckc1">I am not a Robot</label>
                </div>
                <h6 class="text-secondary f-w-400 mb-0"><a href="{{route('api.forgotPass')}}" class="link-primary">Forgot Password?</a></h6>
            </div>
            <!-- <button type="submit" class="btn  btn-login btn-block login-btn mt-3">Login</button> -->
            <button type="submit" class="btn btn-login btn-block login-btn mt-3" id="loginButton" disabled>
                <span id="loginText">Login</span>
                <span id="loginSpinner" class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
            </button>



            <div class="d-flex justify-content-between align-items-end mt-4">
                <h6 class="f-w-500 mb-0"> Don't have an Account?<a href="/api/register"
                        class="link-primary">Register</a></h6>

            </div>
        </form>
    </div>
    <div class="text-box">
        <h2><span>Software for</span> <span style="color: #007bff;">Photo Studios </span> <span>and</span> <span style="color: #ce0000;">Color Labs</span></h2>
    </div>

    <div class="indi-logo">
        <div class="d-flex align-items-center justify-content-between">
            <span style="font-size: 15px; font-weight: 700;">Developed by </span> <img src="../asset/IndicorpLogo.jpg" alt="Logo 1" style="background: transparent; mix-blend-mode: multiply; border-radius: 4px;"
                height="32">
        </div>
        <div class="d-flex align-items-center justify-content-between mt-2">
            <span style="font-size: 15px; font-weight: 600;">Email </span> info@indicorpit.com
        </div>
        <div class="d-flex align-items-center justify-content-between mt-2">
            <span style="font-size: 15px; font-weight: 600;">Phone No. </span> +91 837 782 5678
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const robotCheckbox = document.getElementById('customCheckc1');
            const loginButton = document.getElementById('loginButton');

            // Disable button initially
            loginButton.disabled = true;

            robotCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    loginButton.disabled = false;
                } else {
                    loginButton.disabled = true;
                }
            });
        });
    </script>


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
                        text: 'Redirecting to Landing Page...',
                        showConfirmButton: false,
                        timer: 1500,
                        timerProgressBar: true,
                    }).then(() => {
                        window.location.href = "{{ route('api.home') }}";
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