<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
    <link rel="icon" href="{{ asset('assets/images/logo_photo.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            font-family: 'Arial', sans-serif;
        }

        .main-bg {
            background-image: url('../asset/login-bg.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            min-height: 100vh;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .header {
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 10px 20px;
            position: absolute;
            top: 0;
            left: 0;
        }

        .header img {
            height: 45px;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 15px;
            color: #002c85;
            padding: 35px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
            transition: transform 0.3s;
        }

        .login-card:hover {
            transform: scale(1.02);
        }

        .form-group {
            position: relative;
            margin-bottom: 18px;
        }

        .form-control,
        .txt {
            border-radius: 25px;
            border: 1px solid #002c85;
            transition: border-color 0.3s;
            padding: 12px 15px;
            height: 48px;
            font-size: 14px;
        }

        .txt {
            resize: none;
            height: auto;
        }

        .form-control:focus,
        .txt:focus {
            border-color: #0056b3;
            box-shadow: 0 0 5px rgba(0, 86, 179, 0.5);
        }

        label {
            position: absolute;
            top: 12px;
            left: 15px;
            transition: 0.2s ease all;
            color: #777;
            font-size: 14px;
            pointer-events: none;
        }

        .form-control:focus+label,
        .form-control:not(:placeholder-shown)+label {
            top: -10px;
            left: 15px;
            font-size: 12px;
            font-weight: 600;
            color: #0056b3;
            background-color: rgba(255, 255, 255, 0.9);
            padding: 2px 5px;
        }

        .btn-login {
            border-radius: 25px;
            background-color: #002c85;
            color: #fff;
            transition: background-color 0.3s;
            padding: 12px;
            font-size: 16px;
        }

        .btn-login:hover {
            background-color: #0056b3;
            color: #fff;
        }

        .eye-icon {
            cursor: pointer;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
        }

        /* Media Queries */
        @media (max-width: 768px) {
            .login-card {
                padding: 25px;
                width: 90%;
            }

            .main-bg {
                margin-top: 45px;
            }
        }


        @media (max-width: 576px) {
            .login-card {
                padding: 20px;
                width: 95%;
            }

            .header img {
                height: 35px;
            }

            .main-bg {
                margin-top: 30px;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 15px;
                width: 98%;
            }

            .btn-login {
                font-size: 14px;
                padding: 10px;
            }

            .header {
                padding: 5px 15px;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="../asset/IndicorpLogo.jpg" alt="Logo 1">
        <img src="../asset/PhotoCorpLogo.PNG" alt="Logo 2">
    </div>

    <div class="main-bg">
        <div class="login-card">
            <div class="container mt-3">
                <div id="alert-container">

                </div>
            </div>
            <h2 class="text-center mb-2">{{ $breadcrumbTitle }}</h2>
            <form id="registerForm" enctype="multipart/form-data">
                @csrf

                <div class="form-group mb-2">
                    <input type="text" class="form-control" name="studio_name" id="studio_name" placeholder=" " required>
                    <label for="studio_name">Studio Name*</label>
                </div>
                <div class="form-group mb-2">
                    <input type="text" class="form-control" name="contact_person" id="contact_person" placeholder=" "
                        required>
                    <label for="contact_person">Contact Person*</label>
                </div>
                <div class="form-group mb-2">
                    <input type="email" class="form-control" name="email" id="email" placeholder=" " required>
                    <label for="email">Email Address*</label>
                </div>
                <div class="form-group mb-2">
                    <input type="text" class="form-control validate-numeric" name="mobile" id="mobile" placeholder=""  maxlength="10" required>
                    <label for="mobile">Mobile Number*</label>
                </div>


                <div class="form-group mb-2">
                    <input type="text" class="form-control" name="address" id="address" placeholder=" " required>
                    <label for="address">Address*</label>
                </div>
                <div class="form-group mb-2">
                    <textarea class="w-100 txt" name="remarks" id="remarks" placeholder="Remarks..."
                        rows="1"></textarea>
                    <label for="remarks"></label>
                </div>


                <div class="g-recaptcha" data-sitekey="6LdYR24rAAAAAKvhXr9u1Ih1k_2QYjn8S_j-UfIN
" data-callback="captchaVerified" data-expired-callback="captchaExpired"></div>

                <button type="submit" class="btn btn-login btn-block mt-3" id="registerBtn" disabled onclick="return confirm('Are you sure you want to submit this data?')">Register</button>
                <div class="d-flex justify-content-between align-items-end mt-4">
                    <h6 class="mb-0">Already have an account? <a href="/" class="link-primary">Login</a></h6>
                </div>
            </form>
        </div>
    </div>

    <script src="https://www.google.com/recaptcha/api.js" async defer></script>

    <script>
        const API_BASE_URL = "{{ $API_BASE_URL }}";
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const url = `${API_BASE_URL}/registers`;

            fetch(url, {
                    method: 'POST',
                    body: formData,

                })
                .then(async response => {
                    const result = await response.json();

                    if (response.ok) {
                        showAlert('success', result.message);
                        setTimeout(() => {
                            window.location.href = "{{ route('api.register.show') }}";
                        }, 500);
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
                        showAlert('error', result.message || 'Something went wrong.');
                    }
                })
                .catch(error => {
                    showAlert('error', error.message || 'Request failed.');
                });
        });
    </script>

    <script>
        function showAlert(type, messageHtml) {
            const iconMap = {
                success: 'fa-check-circle',
                error: 'fa-exclamation-circle',
                warning: 'fa-exclamation-triangle'
            };

            const alertHtml = `
        <div class="alert alert-${type} alert-dismissible fade show d-flex align-items-start gap-2 mt-2" role="alert" id="autoDismissAlert">
            <i class="fa ${iconMap[type]} fs-5 mt-1"></i>
            <div>${messageHtml}</div>
            <!--<button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>-->
        </div>
        `;

            document.getElementById('alert-container').innerHTML = alertHtml;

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
    <script>
        $(document).ready(function() {
            $(".validate-numeric").on("input", function() {
                this.value = this.value.replace(/[^0-9]/g, "");
            });
        });

    </script>

    <script>
        function captchaVerified() {
            document.getElementById('registerBtn').disabled = false;
        }

        function captchaExpired() {
            document.getElementById('registerBtn').disabled = true;
        }
    </script>



</body>

</html>