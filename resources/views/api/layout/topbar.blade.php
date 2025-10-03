<style>
    .header-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
        height: 60px;
        padding: 0 10px;
    }

    /* Container to flex-align center text */
    .header-center {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Title text */
    /* .photostudio-title {
        color: #ffffff;
        font-weight: bold;
        font-size: clamp(14px, 2vw, 18px);
        text-shadow:
            -1px -1px 0 #0066cc,
            1px -1px 0 #0066cc,
            -1px 1px 0 #0066cc,
            1px 1px 0 #0066cc,
            0 0 4px rgba(0, 102, 204, 0.6);
        text-align: center;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 100%;
    } */

    /* Refined PhotoStudio Title CSS - Light and Subtle */
    .photostudio-title {
        font-size: clamp(14px, 2vw, 18px);
        font-weight: bold;
        text-align: center;
        white-space: nowrap;
        overflow: visible;
        text-overflow: ellipsis;
        max-width: 100%;
        letter-spacing: 0.5px;

        /* Light background with subtle styling */
        background: rgba(255, 255, 255, 0.9);
        padding: 8px 16px;
        border-radius: 8px;
        backdrop-filter: blur(4px);
        border: 1px solid rgba(0, 0, 0, 0.1);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        position: relative;

        /* Subtle text gradient - much more restrained */
        color: #2c3e50;
        background-image: linear-gradient(45deg, #2c3e50, #3498db, #2980b9);
        background-size: 200% 200%;
        -webkit-background-clip: text;
        background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: subtleGradientShift 6s ease-in-out infinite;

        /* Light text shadow for readability */
        text-shadow: 0 1px 2px rgba(255, 255, 255, 0.5);
    }
    

    .title-container {
        flex: 1;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    @keyframes pulseGlow {
        0% {
            opacity: 0.4;
            transform: scale(0.98);
        }

        100% {
            opacity: 0.8;
            transform: scale(1.02);
        }
    }

    /* Mobile responsiveness */
    @media (max-width: 576px) {

        .photostudio-title,
        .photostudio-title-alt {
            display: none;
        }
    }

    /* On very small screens */
    @media (max-width: 576px) {
        .photostudio-title {
            display: noone;
        }
    }
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
<header class="pc-header no-print">
    <div class="header-wrapper"> <!-- [Mobile Media Block] start -->
        <div class="me-auto pc-mob-drp">
            <ul class="list-unstyled">
                <!-- ======= Menu collapse Icon ===== -->
                <li class="pc-h-item pc-sidebar-collapse">
                    <a href="#" class="pc-head-link ms-0" id="sidebar-hide">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
                <li class="pc-h-item pc-sidebar-popup">
                    <a href="#" class="pc-head-link ms-0" id="mobile-collapse">
                        <i class="ti ti-menu-2"></i>
                    </a>
                </li>
            </ul>
        </div>

        <!-- Center: Title -->
        <div class="title-container">
            <span class="photostudio-title">
                Photo Studio Management Software
            </span>
        </div>

        <div class="ms-auto">
            <ul class="list-unstyled d-flex align-items-center">

                <!-- Company Logo -->
                <li class="dropdown pc-h-item d-flex align-items-center">
                    <!-- Logo -->
                    <img src="{{ $baseUrl . '/storage/' . ($companyLogoData['logo_image'] ?? 'logo.png') }}"
                        alt="Company Logo"
                        class="topbar-logo me-3"
                        style="background: transparent; mix-blend-mode: multiply; border-radius: 4px;"
                        height="32">

                    <!-- Username -->
                    <span class="user-name fw-semibold text-dark">{{ ucfirst(session('user_name')) }}</span>
                </li>



                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <svg class="pc-icon">
                            <use xlink:href="#custom-sun-1"></use>
                        </svg>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
                        <a href="#!" class="dropdown-item" onclick="layout_change('dark')">
                            <svg class="pc-icon">
                                <use xlink:href="#custom-moon"></use>
                            </svg>
                            <span>Dark</span>
                        </a>
                        <a href="#!" class="dropdown-item" onclick="layout_change('light')">
                            <svg class="pc-icon">
                                <use xlink:href="#custom-sun-1"></use>
                            </svg>
                            <span>Light</span>
                        </a>
                        <a href="#!" class="dropdown-item" onclick="layout_change_default()">
                            <svg class="pc-icon">
                                <use xlink:href="#custom-setting-2"></use>
                            </svg>
                            <span>Default</span>
                        </a>
                    </div>
                </li>



                <li class="dropdown pc-h-item">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" aria-expanded="false">
                        <svg class="pc-icon">
                            <use xlink:href="#custom-notification"></use>
                        </svg>
                        <span class="badge bg-success pc-h-badge">{{ count($enquiriesData) }}</span>
                    </a>
                    <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header d-flex align-items-center justify-content-between">
                            <h5 class="m-0">Notifications</h5>
                            <a href="#!" class="btn btn-link btn-sm">Mark all read</a>
                        </div>
                        <div class="dropdown-body text-wrap header-notification-scroll position-relative"
                            style="max-height: calc(100vh - 215px)">
                            <p class="text-span">Today</p>
                            <!-- <div class="card mb-2">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <svg class="pc-icon text-primary">
                                                <use xlink:href="#custom-layer"></use>
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <span class="float-end text-sm text-muted">2 min ago</span>
                                            <h5 class="text-body mb-2">UI/UX Design</h5>
                                            <p class="mb-0">Lorem Ipsum has been the industry's standard dummy text
                                                ever since the 1500s,
                                                when an unknown printer took a galley of
                                                type and scrambled it to make a type</p>
                                        </div>
                                    </div>
                                </div>
                            </div> -->

                            @if (!empty($enquiriesData))
                            @foreach ($enquiriesData as $row)
                            <div class="d-flex align-items-center justify-content-between border rounded p-2 mb-2">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa fa-envelope text-info"></i>
                                    <div>
                                        <h6 class="mb-0">{{ $row['lead']['name'] ?? $row['customer']['customer_name'] ?? '-' }}</h6>
                                        <small class="text-muted">{{ $row['enquiry_id'] }}</small>
                                    </div>
                                </div>

                                <a href="{{ route('api.enquiry.edit', ['id' => $row['id']]) }}" title="View Enquiry">
                                    <i class="fa fa-eye text-primary" style="cursor: pointer;"></i>
                                </a>
                            </div>
                            @endforeach

                            @else
                            <h6 class="text-muted text-center text-sm">No Data Found for Today's Follow-Up</h6>
                            @endif
                            <!-- 
                            <p class="text-span">Yesterday</p>
                            <div class="card mb-2">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <svg class="pc-icon text-primary">
                                                <use xlink:href="#custom-document-text"></use>
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <span class="float-end text-sm text-muted">2 hour ago</span>
                                            <h5 class="text-body mb-2">Forms</h5>
                                            <p class="mb-0">Lorem Ipsum has been the industry's standard dummy text
                                                ever since the 1500s,
                                                when an unknown printer took a galley of
                                                type and scrambled it to make a type</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-2">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <svg class="pc-icon text-primary">
                                                <use xlink:href="#custom-user-bold"></use>
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <span class="float-end text-sm text-muted">12 hour ago</span>
                                            <h5 class="text-body mb-2">Challenge invitation</h5>
                                            <p class="mb-2"><span class="text-dark">Jonny aber</span> invites to
                                                join the challenge</p>
                                            <button class="btn btn-sm btn-outline-secondary me-2">Decline</button>
                                            <button class="btn btn-sm btn-primary">Accept</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card mb-2">
                                <div class="card-body">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0">
                                            <svg class="pc-icon text-primary">
                                                <use xlink:href="#custom-security-safe"></use>
                                            </svg>
                                        </div>
                                        <div class="flex-grow-1 ms-3">
                                            <span class="float-end text-sm text-muted">5 hour ago</span>
                                            <h5 class="text-body mb-2">Security</h5>
                                            <p class="mb-0">Lorem Ipsum has been the industry's standard dummy text
                                                ever since the 1500s,
                                                when an unknown printer took a galley of
                                                type and scrambled it to make a type</p>
                                        </div>
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <!-- <div class="text-center py-2">
                            <a href="#!" class="link-danger">Clear all Notifications</a>
                        </div> -->
                    </div>
                </li>
                <li class="dropdown pc-h-item header-user-profile">
                    <a class="pc-head-link dropdown-toggle arrow-none me-0" data-bs-toggle="dropdown" href="#"
                        role="button" aria-haspopup="false" data-bs-auto-close="outside" aria-expanded="false">
                        <img src="{{ asset('assets/images/user/avatar-2.jpg')}}" alt="user-image" class="user-avtar" />
                    </a>
                    <div class="dropdown-menu dropdown-user-profile dropdown-menu-end pc-h-dropdown">
                        <div class="dropdown-header d-flex align-items-center justify-content-between">
                            <h5 class="m-0">Profile</h5>
                        </div>
                        <div class="dropdown-body">
                            <div class="profile-notification-scroll position-relative"
                                style="max-height: calc(100vh - 225px)">
                                <div class="d-flex mb-1">
                                    <div class="flex-shrink-0">
                                        <img src="{{ asset('assets/images/user/avatar-2.jpg')}}" alt="user-image"
                                            class="user-avtar wid-35" />
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                        <h6 class="mb-1">{{ucfirst(session('user_name'))}} </h6>
                                        <span>{{session('user_email')}}</span>
                                    </div>
                                </div>
                                <hr class="border-secondary border-opacity-50" />

                                <p class="text-span">Manage</p>
                                <!-- <a href="#" class="dropdown-item">
                                    <span>
                                        <svg class="pc-icon text-muted me-2">
                                            <use xlink:href="#custom-setting-outline"></use>
                                        </svg>
                                        <span>Settings</span>
                                    </span>
                                </a>
                                <a href="#" class="dropdown-item">
                                    <span>
                                        <svg class="pc-icon text-muted me-2">
                                            <use xlink:href="#custom-share-bold"></use>
                                        </svg>
                                        <span>Share</span>
                                    </span>
                                </a> -->

                                <a href="{{ route('api.changePassword') }}" class="dropdown-item">
                                    <span>
                                        <svg class="pc-icon text-muted me-2">
                                            <use xlink:href="#custom-lock-outline"></use>
                                        </svg>
                                        <span>Change Password</span>
                                    </span>
                                </a>


                                <hr class="border-secondary border-opacity-50" />


                                <div class="d-grid mb-3">
                                    <button id="logoutBtn" class="btn btn-primary" type="button">
                                        <svg class="pc-icon me-2" style="display: inline;">
                                            <use xlink:href="#custom-logout-1-outline"></use>
                                        </svg>Logout
                                    </button>
                                </div>



                            </div>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</header>

<script>
    sessionStorage.setItem('company_id', "{{ session('company_id') }}");
</script>


<script>
    const API_BASE_URL = "{{ $API_BASE_URL }}";
    const LOGOUT_API_URL = `${API_BASE_URL}/user/logout`;

    document.getElementById('logoutBtn').addEventListener('click', async () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        try {
            const tokenRes = await fetch('/get-token');
            if (!tokenRes.ok) throw new Error('Failed to fetch JWT token');

            const {
                token: jwtToken
            } = await tokenRes.json();
            if (!jwtToken) throw new Error('No token found');

            const logoutResponse = await fetch(LOGOUT_API_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${jwtToken}`,
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Company-Id': sessionStorage.getItem("company_id") ?? ""
                }
            });

            const isJson = logoutResponse.headers.get('content-type')?.includes('application/json');
            const result = isJson ? await logoutResponse.json() : {
                error: 'Unexpected response format.'
            };

            if (logoutResponse.ok) {
                showAlert('success', result.message || 'Logged out successfully.');
            } else if (logoutResponse.status === 401) {
                const errorMsg = result.error || result.message;
                if (errorMsg?.toLowerCase().includes("token has expired")) {
                    alert("Session expired. Redirecting to login...");
                } else {
                    showAlert('error', errorMsg || 'Unauthorized access.');
                }
            } else {
                throw new Error(result.error || 'Logout failed');
            }

            await fetch('/clear-session', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                }
            });

            localStorage.clear();
            sessionStorage.clear();

            setTimeout(() => {
                window.location.href = "{{ route('api.login') }}";
            }, 1000);

        } catch (error) {
            console.error('Logout failed:', error);
            showAlert('error', error.message || 'Unexpected logout error.');
            window.location.href = '/';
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