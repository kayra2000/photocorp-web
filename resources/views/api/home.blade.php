<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{$companyLogoData['company_name']}} - Welcome</title>
    <link rel="icon" href="{{ asset('assets/images/logo_photo.png')}}" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
    <style>
        /* Full-screen background */
        body {
            height: 100vh;
            width: 100%;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url("{{ $baseUrl }}/storage/homepage-bg-image.jpeg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow-x: hidden;
        }

        .main-container {
            position: relative;
            z-index: 1;
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .landing-container {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
        }

       

        /* Welcome card */
        .welcome-card {
            background: transparent;
            /* removes gradient */
            backdrop-filter: blur(12px);
            border-radius: 24px;
            padding: 3rem 2rem;
            text-align: center;
            box-shadow: 2px 2px 20px 10px black;

            max-width: 520px;
            width: 90%;
            margin: 0 auto;
            animation: zoomInCard 1.5s ease-out forwards;
            box-sizing: border-box;
            overflow: hidden;
            background-image: none;
            /* ensures no image */
            opacity: 0;
            transition: opacity 0.5s ease;
        }

        @keyframes zoomInCard {
            0% {
                transform: scale(0.5);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* Logo */
        .logo {
            margin: 0 auto 20px auto;
            display: flex;
            align-items: center;
            justify-content: center;
            animation: logoFloat 3s ease-in-out infinite;
        }

        .logo img {
            max-height: 130px;
            min-width: 100px;
            width: auto;
        }

        @keyframes logoFloat {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        /* Texts */

        .welcome-title {
            color: #fff;
            font-size: 2rem;
            font-weight: 600;
            /* Increased weight */
            margin-bottom: 1rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .user-name {
            color: #fff;
            font-weight: 700;
            font-size: 2.2rem;
            text-shadow: 2px 2px 3px #002060;
        }


        .studio-info {
            color: #fff;
            font-size: 1.3rem;
            margin: 1.5rem 0;
            font-weight: 600;
        }

        .location {
            color: #f8f9fa;
            font-size: 1rem;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        /* Button */
        .continue-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.3);
            position: relative;
            overflow: hidden;
        }

        .continue-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .continue-btn::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .continue-btn:hover::before {
            left: 100%;
        }

        .floating-element {
            position: absolute;
            width: 20px;
            height: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .floating-element:nth-child(1) {
            top: 20%;
            left: 10%;
            animation-delay: 0s;
        }

        .floating-element:nth-child(2) {
            top: 40%;
            right: 10%;
            animation-delay: 2s;
            width: 15px;
            height: 15px;
        }

        .floating-element:nth-child(3) {
            bottom: 30%;
            left: 20%;
            animation-delay: 4s;
            width: 25px;
            height: 25px;
        }

        .decorative-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            pointer-events: none;
            overflow: hidden;
        }


        /* Responsive */
        @media (max-width: 1024px) {
            .welcome-card {
                min-width: 450px;
                padding: 2.5rem 1.5rem;
            }

            .logo img {
                max-height: 120px;
            }
        }

        @media (max-width: 768px) {
            .welcome-card {
                min-width: 380px;
                width: 90%;
                padding: 2rem 1rem;
            }

            .logo img {
                max-height: 100px;
            }

            .welcome-title {
                font-size: 1.6rem;
            }

            .user-name {
                font-size: 1.8rem;
            }
        }

        @media (max-width: 480px) {
            .welcome-card {
                width: 90%;
                padding: 1.5rem 1rem;
            }

            .logo img {
                max-height: 80px;
            }

            .welcome-title {
                font-size: 1.4rem;
            }

            .user-name {
                font-size: 1.5rem;
            }

            .studio-info {
                font-size: 1rem;
            }
        }
    </style>
</head>

<body>
    <div class="main-container">
        <div class="landing-container">
            <div class="decorative-elements">
                <div class="floating-element"></div>
                <div class="floating-element"></div>
                <div class="floating-element"></div>
            </div>
            <div class="welcome-card">
                <div class="logo">
                    <img src="{{ $baseUrl . '/storage/' . $companyLogoData['logo_image'] }}" alt="Studio Logo" />
                </div>
                <h1 class="welcome-title">
                    Dear <span class="user-name">{{$user_name}}</span>
                </h1>
                <div class="studio-info">Welcome to the {{$companyLogoData['company_name']}}</div>
                <div class="location">
                    <i class="fas fa-map-marker-alt"></i>
                    {{$companyLogoData['city']}}, {{$companyLogoData['state']}}
                </div>
                <a href="{{route('api.dashboard')}}">
                    <button class="btn continue-btn">
                        <i class="fas fa-arrow-right me-2"></i>
                        Continue
                    </button>
                </a>
            </div>
        </div>
    </div>
</body>

</html>