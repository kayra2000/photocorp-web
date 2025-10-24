<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
    <link rel="icon" href="{{ asset('assets/images/crop_logo.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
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
        <img src="../asset/IndicorpLogo.jpg" alt="Logo 1"> <!-- Left Logo -->
        <img src="../asset/PhotoCorpLogo.PNG" alt="Logo 2"> <!-- Right Logo -->
    </div>

    <div class="login-card">
        <p id="message" style="margin-top: -40px;text-align: center;"></p>
        <h2 class="text-center ">{{ $breadcrumbTitle }}</h2>
        <form id="forgotForm" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <label for="role_type">Role Type</label>
                <select name="role_type" id="role_type" class="form-control" required>
                    <option value="">Select Role</option>
                    <option value="admin">Admin</option>
                    <option value="user">User</option>
                    <option value="crew">Crew</option>
                    <option value="editor">Editor</option>
                    <option value="both">Crew-Editor(Both)</option>
                </select>
            </div>
            <div class="form-group">
                <label for="email">Mobile Number / Email</label>
                <input type="text" class="form-control" name="email" id="email"
                    placeholder="Enter your mobile number or email" required>
            </div>

            <button type="submit" class="btn btn-login btn-block login-btn mt-3">Submit</button>

            <div class="d-flex justify-content-between align-items-end mt-4">
                <h6 class="f-w-500 mb-0">
                    Remembered your password?
                    <a href="{{ route('api.login') }}" class="link-primary">Login</a>
                </h6>
            </div>
        </form>

    </div>

    <script>
        const API_BASE_URL = "{{ $API_BASE_URL }}";

        document.getElementById('forgotForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const url = `${API_BASE_URL}/user/forgotPass`;

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (response.ok) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Password Reset Successful',
                        text: result.message || 'Password has been updated.',
                        showConfirmButton: false,
                        timer: 2000
                    });
                    setTimeout(() => {
                        window.location.href = "{{ route('api.login') }}";
                    }, 2000);
                } else {
                    await Swal.fire({
                        icon: 'error',
                        title: 'Failed',
                        text: result.message || 'Something went wrong'
                    });
                }
            } catch (error) {
                console.error("Error:", error);
                await Swal.fire({
                    icon: 'error',
                    title: 'Request Error',
                    text: error.message || 'Something went wrong.'
                });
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