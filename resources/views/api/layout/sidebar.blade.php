@php
$menuIds = session('menuIds') ?? [];
$isAdmin = session('user_role') == 'admin';
$companyId = session()->get('company_id');

@endphp

@if($isAdmin || session('user_role') == 'user')

<nav id="navbar" class="pc-sidebar no-print">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand text-primary">
                <img src="{{ asset('assets/images/logo_photo.png') }}" class="img-fluid" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                @if($isAdmin || in_array('1', $menuIds))
                <li onclick="setTheme('theme-green')" class="pc-item pc-hasmenu">
                    <a href="{{ route('api.dashboard') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-chart-line"></i>
                        </span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>
                @endif

                @if($isAdmin || in_array('2', $menuIds))
                <li class="pc-item pc-hasmenu">
                    <a href="{{ route('api.enquiry.index') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fa fa-plus"></i>
                        </span>
                        <span class="pc-mtext">Enquiry</span>
                    </a>
                </li>
                @endif

                @php
                $userQuotationMenuIds = ['3', '3.1'];
                @endphp
                @if($isAdmin || array_intersect($userQuotationMenuIds, $menuIds))
                <li onclick="setTheme('theme-red')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-file-signature"></i>
                        </span>
                        <span class="pc-mtext">Quotation</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        @if($isAdmin || in_array('3', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.quotation.enquiryReference')}}">
                                <i class="fas fa-id-badge" style="margin-right: 15px;"></i> Enquiry Reference</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('3.1', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.quotation.index')}}">
                                <i class="fas fa-user-slash" style="margin-right: 15px;"></i>Without Reference</a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                @php
                $userEventBookingMenuIds = ['4','4.1','4.2'];
                @endphp
                @if($isAdmin || array_intersect($userEventBookingMenuIds, $menuIds))
                <li onclick="setTheme('theme-red')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#eventSubmenu"
                        aria-expanded="false" aria-controls="eventSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-calendar-check"></i>
                        </span>
                        <span class="pc-mtext">Event Booking</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="eventSubmenu">
                        @if($isAdmin || in_array('4', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{route('api.event.index')}}">
                                <i class="fas fa-user-slash" style="margin-right: 15px;"></i> Without Reference
                            </a>
                        </li>
                        @endif
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link" data-bs-target="#withRefSubmenu"
                                aria-expanded="false" aria-controls="withRefSubmenu">
                                <i class="fas fa-link" style="margin-right: 15px;"></i> With Reference
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu" id="withRefSubmenu">
                                @if($isAdmin || in_array('4.1', $menuIds))
                                <li class="">
                                    <a class="pc-link" href="{{route('api.eventData.enqReference')}}">
                                        <i class="fa fa-question-circle" style="margin-right: 15px;"></i> Enquiry
                                    </a>
                                </li>
                                @endif
                                @if($isAdmin || in_array('4.2', $menuIds))
                                <li class="">
                                    <a class="pc-link" href="{{route('api.eventData.quotationReference')}}">
                                        <i class="fas fa-file-invoice" style="margin-right: 15px;"></i> Quotation
                                    </a>
                                </li>
                                @endif
                            </ul>
                        </li>
                    </ul>
                </li>
                @endif
                @if($isAdmin || in_array('5', $menuIds))
                <li class="pc-item">
                    <a href="{{route('api.bookingReceipt')}}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-file-invoice"></i>
                        </span>
                        <span class="pc-mtext">Booking Receipt</span>
                    </a>
                </li>
                @endif
                @if($isAdmin || $isAdmin || in_array('6', $menuIds))
                <li class="pc-item pc-hasmenu">
                    <a href="{{ route('api.calendar.ceremonyCalendar') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        <span class="pc-mtext">Calendar</span>
                    </a>
                </li>
                @endif
                @php
                $userLabBookingMenuIds = ['7','7.1','7.2'];
                @endphp
                @if($isAdmin || array_intersect($userLabBookingMenuIds, $menuIds))
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#invoiceSubmenu"
                        aria-expanded="false" aria-controls="invoiceSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </span>
                        <span class="pc-mtext">Lab Booking</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="labSubmenu">
                        @if($isAdmin || in_array('7', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.editingOrder.index') }}">
                                <i class="fas fa-plus-circle" style="margin-right: 15px;"></i> Create Order
                            </a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('7.1', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.editingOrder.show') }}">
                                <i class="fas fa-list" style="margin-right: 15px;"></i>Order Report
                            </a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('7.2', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.labBookingReport') }}">
                                <i class="fas fa-file" style="margin-right: 15px;"></i>Lab Report Details
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif
                @php
                $userInvoiceMenuIds = ['8', '8.1'];
                @endphp
                @if($isAdmin || array_intersect($userInvoiceMenuIds, $menuIds))
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#invoiceSubmenu"
                        aria-expanded="false" aria-controls="invoiceSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </span>
                        <span class="pc-mtext">Invoice</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="invoiceSubmenu">
                        @if($isAdmin || in_array('8', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.invoice.create') }}">
                                <i class="fas fa-plus-circle" style="margin-right: 15px;"></i> Create Invoice
                            </a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('8.1', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.invoice.list') }}">
                                <i class="fas fa-list" style="margin-right: 15px;"></i> Invoice List
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif
                @php
                $userExpenseMenuIds = ['9', '9.1'];
                @endphp
                @if($isAdmin || array_intersect($userExpenseMenuIds, $menuIds))
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-money-bill-wave"></i>
                        </span>
                        <span class="pc-mtext">Expense/Income</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        @if($isAdmin || in_array('9', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.expenseIncome.index') }}">
                                <i class="fas fa-money-bill" style="margin-right: 15px;"></i>Create</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('9.1', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.expenseIncome.show') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Report</a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                @php
                $userExpenseMenuIds = ['16', '16.1' , '16.2', '16.3', '16.4', '16.5', '16.6', '16.7', '16.8', '16.9'];
                @endphp
                      <!-- Counter Booking -->
                 @if($isAdmin || array_intersect($userExpenseMenuIds, $menuIds))
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </span>
                        <span class="pc-mtext">Counter Booking</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        @if($isAdmin || in_array('16', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.materialMaster') }}">
                                <i class="fas fa-money-bill" style="margin-right: 15px;"></i>Material Master</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.1', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.productMaster') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Product Master</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.2', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.materialEntry') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Material Entry</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.3', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.materialEntryReport') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Material Entry Report</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.4', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.counterEntry') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Counter Entry</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.5', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.view') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Counter Booking View</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.6', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.detailsReports') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Counter Booking Details</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('16.7', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.materialFilterReport') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Material Filter Report</a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('16.8', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.materialDamageEntry') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Material Damage Entry</a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('16.9', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.counterBooking.counterProfitLoss') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Counter Profit Loss Report</a>
                        </li>
                        @endif

                    </ul>
                </li>
                @endif

                @php
                $userAttendanceMenuIds = ['17', '17.1','17.2','17.3','17.4'];
                @endphp

                @if($isAdmin || array_intersect($userAttendanceMenuIds, $menuIds))
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#attendanceSubmenu"
                        aria-expanded="false" aria-controls="attendanceSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-chart-pie"></i>
                        </span>
                        <span class="pc-mtext">Attendance</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>

                    <ul class="pc-submenu" id="attendanceSubmenu">
                        @if($isAdmin || in_array('17', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.attendance.index') }}">
                                <i class="fas fa-user-cog" style="margin-right: 15px;"></i>Attendance
                            </a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('17.1', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.attendance.report') }}">
                                <i class="fas fa-file-alt" style="margin-right: 15px;"></i>Attendance Report
                            </a>
                        </li>
                        @endif


                         @if($isAdmin || in_array('17.2', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.attendance.attendanceApproval') }}">
                                <i class="fas fa-user-cog" style="margin-right: 15px;"></i>Attendance Approval</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('17.3', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.attendance.salarySlip') }}">
                                <i class="fas fa-user-cog" style="margin-right: 15px;"></i>Salary Slip</a>
                        </li>
                        @endif

                         @if($isAdmin || in_array('17.4', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.attendance.leave') }}">
                                <i class="fas fa-user-cog" style="margin-right: 15px;"></i>Add Leave</a>
                        </li>
                        @endif

                    </ul>
                </li>
                @endif
                <!-- Counter Booking -->


                @php
                $userAccountMenuIds = ['10', '10.1'];
                @endphp
                @if($isAdmin || array_intersect($userAccountMenuIds, $menuIds))
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#invoiceSubmenu"
                        aria-expanded="false" aria-controls="accountSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-chart-pie"></i>
                        </span>
                        <span class="pc-mtext">Account</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="accountSubmenu">
                        @if($isAdmin || in_array('10', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.crew.crewAccountList') }}">
                                <i class="fas fa-user-cog" style="margin-right: 15px;"></i> Crew Account
                            </a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('10.1', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.customer.accounts')}}">
                                <i class="fas fa-folder-open" style="margin-right: 15px;"></i>Customer Account </a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('10.1', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.customer.customerAccount') }}">
                                <i class="fas fa-users" style="margin-right: 15px;"></i>  Event Account
                            </a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif

                @php
                $userPostProductionMenuIds = ['11','11.1'];
                @endphp
                @if($isAdmin || array_intersect($userPostProductionMenuIds, $menuIds))

                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#postProductionSubmenu"
                        aria-expanded="false" aria-controls="postProductionSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-video"></i>
                        </span>
                        <span class="pc-mtext">Post Production</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="postProductionSubmenu">
                         @if($isAdmin || in_array('11', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.postProduction.postProductionData')}}">
                                <i class="fas fa-file-alt" style="margin-right: 15px;"></i> Entry
                            </a>
                        </li>
                         @endif
                          @if($isAdmin || in_array('11.1', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.postProduction.view_report_data')}}">
                                <i class="fas fa-file-alt" style="margin-right: 15px;"></i> View
                            </a>
                        </li>
                         @endif
                    </ul>
                </li>
                @endif

                @if($companyId == 1)
                @if($isAdmin || in_array('12', $menuIds))
                <li class="pc-item pc-hasmenu">
                    <a href="{{ route('api.getUploadedImage.show') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        <span class="pc-mtext">Image Management</span>
                    </a>
                </li>

                <!--<li class="pc-item pc-hasmenu">-->
                <!--    <a href="{{ route('api.getUploadedImageByEventWise') }}" class="pc-link">-->
                <!--        <span class="pc-micon">-->
                <!--            <i class="fas fa-calendar-alt"></i>-->
                <!--        </span>-->
                <!--        <span class="pc-mtext">Facial Recognition</span>-->
                <!--    </a>-->
                <!--</li>-->
                @endif
                @endif

                @php
                $userRegistrationMenuIds = ['13', '13.1', '13.2', '13.3', '13.4', '13.5'];
                @endphp
                @if($isAdmin || array_intersect($userRegistrationMenuIds, $menuIds))
                <li onclick="setTheme('theme-yellow')" class="pc-item pc-hasmenu">
                    <!-- <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-folder-open"></i>
                        </span>
                        <span class="pc-mtext">User Registration</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a> -->
                    <ul class="pc-submenu">
                        <!-- @if($isAdmin || in_array('13', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.register.index')}}">
                                <i class="fas fa-clipboard-list" style="margin-right: 15px;"></i>Register</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('13.1', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.register.show')}}">
                                <i class="fas fa-folder-open" style="margin-right: 15px;"></i>Registration List</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('13.2', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.getCompanyMaster.index')}}">
                                <i class="fas fa-building" style="margin-right: 15px;"></i> Studio</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('13.3', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.getCompanyMaster.show')}}">
                                <i class="fa fa-file-contract" style="margin-right: 15px;"></i> Studio Report</a>
                        </li>
                        @endif -->
                        <!-- @if($isAdmin || in_array('13.4', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.employee.index')}}">
                                <i class="fas fa-user-tie" style="margin-right: 15px;"></i> Employee </a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('13.5', $menuIds))
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.employee.show') }}">
                                <i class="fas fa-file-alt" style="margin-right: 15px;"></i> Employee Report
                            </a>
                        </li>
                        @endif -->
                    </ul>
                </li>
                @endif
                @php
                $userReportMenuIds = ['14', '14.1', '14.2', '14.3', '14.4','14.5','14.6','14.7'];
                @endphp
                @if($isAdmin || array_intersect($userReportMenuIds, $menuIds))
                <li onclick="setTheme('theme-yellow')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-folder-open"></i>
                        </span>
                        <span class="pc-mtext">Reports</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        @if($isAdmin || in_array('14', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.crew.show')}}">
                                <i class="fas fa-clipboard-list" style="margin-right: 15px;"></i>Crew Reports</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('14.6', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.reportCeremony')}}">
                                <i class="fas fa-clipboard-list" style="margin-right: 15px;"></i>Crew Ceremony </a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('14.7', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.reportEvent')}}">
                                <i class="fas fa-clipboard-list" style="margin-right: 15px;"></i>Crew Event </a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('14.1', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.customer.show')}}">
                                <i class="fas fa-folder-open" style="margin-right: 15px;"></i>Customer Reports</a>
                        </li>
                        @endif

                        @if($isAdmin || in_array('14.2', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.enquiry.show')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Enquiry Reports</a>
                        </li>
                        @endif
                        @if($isAdmin || in_array('14.3', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.events.show')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Event Reports</a>
                        </li>
                        @endif

                         @if($isAdmin || in_array('14.4', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.eventprofitloss')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Profit Loss Reports</a>
                        </li>
                        @endif


                        @if($isAdmin || in_array('14.5', $menuIds))
                        <li class="pc-item"><a class="pc-link" href="{{route('api.quotation.show')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Quotation Reports</a>
                        </li>
                        @endif
                    </ul>
                </li>
                @endif
                 @if($isAdmin)
                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#assetSubmenu"
                        aria-expanded="false" aria-controls="assetSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-laptop"></i>
                        </span>
                        <span class="pc-mtext">Asset Management</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="assetSubmenu">
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.assetManagement.report') }}">
                                <i class="fas fa-list" style="margin-right: 15px;"></i> Create
                            </a>
                        </li>
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.assetManagement.returnReport') }}">
                                <i class="fas fa-file-alt" style="margin-right: 15px;"></i> Return Detail Report
                            </a>
                        </li>
                    </ul>
                </li>
                @endif
                @php
                $userMasterDataMenuIds = ['15', '15.1', '15.2', '15.3', '15.4','15.5', '15.6', '15.7', '15.8','15.9', '15.10', '15.11', '15.12','15.13', '15.14', '15.15'];
                @endphp
                @if($isAdmin || array_intersect($userMasterDataMenuIds, $menuIds))
                <li class="pc-item">
                    <a class="pc-link" href="{{route('api.serviceMaster')}}">
                        <i class="fas fa-calendar-alt" style="margin-right: 15px;"></i> Master Data
                    </a>
                </li>
                @endif
            </ul>
        </div>
    </div>
</nav>

@elseif(session('user_role') == 'customer')
<nav id="navbar" class="pc-sidebar no-print">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand text-primary">
                <img src="{{ asset('assets/images/logo_photo.png') }}" class="img-fluid" alt="logo">
            </a>
        </div>
    </div>
    <div class="navbar-content">
        <ul class="pc-navbar">
            <li onclick="setTheme('theme-green')" class="pc-item pc-hasmenu">
                <a href="{{ route('api.dashboard') }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-tachometer-alt"></i>
                    </span>
                    <span class="pc-mtext">Dashboard</span>
                </a>
            </li>
            <li class="pc-item pc-hasmenu">
                <a href="{{ route('api.customer.events') }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-calendar-check"></i>
                    </span>
                    <span class="pc-mtext">Event Report</span>
                </a>
            </li>
            <li class="pc-item pc-hasmenu">
                <a href="{{ route('api.customer.payments') }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-wallet"></i>
                    </span>
                    <span class="pc-mtext">My Payments</span>
                </a>
            </li>
            <li class="pc-item pc-hasmenu no-wrap">
                <a href="{{ route('api.customer.galleries') }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-images"></i>
                    </span>
                    <span class="pc-mtext">Image Management</span>
                </a>
            </li>
        </ul>
    </div>
</nav>

@elseif(session('user_role') == 'crew' || session('user_role') == 'both' || session('user_role') == 'editor')
<nav id="navbar" class="pc-sidebar no-print">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand text-primary">
                <img src="{{ asset('assets/images/logo_photo.png') }}" class="img-fluid" alt="logo">
            </a>
        </div>
    </div>
    <div class="navbar-content">
        <ul class="pc-navbar">
            <!-- Crew Dashboard -->
            <li onclick="setTheme('theme-green')" class="pc-item pc-hasmenu">
                <a href="{{ route('api.dashboard.crew') }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-tachometer-alt"></i> {{-- Dashboard Icon --}}
                    </span>
                    <span class="pc-mtext">Dashboard</span>
                </a>
            </li>
            @if(session('user_role') == 'crew' && session()->has('user_role_master_id'))
            <!-- Crew Status -->
            <li class="pc-item pc-hasmenu">
                <a href="{{ route('api.crew.crewAccountBookingReportByCrew', session('user_role_master_id')) }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-user-check"></i> {{-- Status Icon --}}
                    </span>
                    <span class="pc-mtext">Crew Status</span>
                </a>
            </li>
            <!-- Crew Payment -->
            <li class="pc-item pc-hasmenu">
                <a href="{{ route('api.crew.crewAccountPaymentReport', session('user_role_master_id')) }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-wallet"></i> {{-- Payment Icon --}}
                    </span>
                    <span class="pc-mtext">Crew Payment</span>
                </a>
            </li>
            @endif
            @if((session('user_role') == 'both' || session('user_role') == 'editor') && session()->has('user_role_master_id'))
            <li class="pc-item pc-hasmenu">
                <a href="{{ route('api.crew.crewAccountEditorDetailsByIdForCrewDashboard', session('user_role_master_id')) }}" class="pc-link">
                    <span class="pc-micon">
                        <i class="fas fa-photo-video"></i> {{-- Editor Icon --}}
                    </span>
                    <span class="pc-mtext">Editor Details</span>
                </a>
            </li>
            @endif
        </ul>
    </div>
</nav>

@endif
<script>
    // Function to activate sidebar menu based on current URL
    $(document).ready(function() {
        const currentPath = window.location.pathname;

        $('#navbar a').each(function() {
            if (this.href.includes(currentPath)) {
                $(this).addClass('active');
                $(this).closest('.submenu, .menu-item').addClass('active'); // expand parent
            } else {
                $(this).removeClass('active');
            }
        });
    });




    // Your existing theme functions
    function setTheme(themeClass) {
        const body = document.body;
        body.classList.remove(
            "theme-green",
            "theme-blue",
            "theme-yellow",
            "theme-greenry",
            "theme-red"
        );
        if (themeClass) {
            body.classList.add(themeClass);
            localStorage.setItem("theme", themeClass);
        } else {
            localStorage.removeItem("theme");
        }
    }

    window.onload = () => {
        const savedTheme = localStorage.getItem("theme");
        if (savedTheme) {
            document.body.classList.add(savedTheme);
        }
        activateSidebarMenu(); // Call again to ensure it runs after all scripts
    };
</script>
<style>
    /* Active menu item styles */
    .pc-item.active>.pc-link {
        background: rgba(0, 0, 0, 0.05);
        color: #4680ff;
        font-weight: 500;
    }

    .pc-item.active>.pc-link .pc-micon {
        color: #4680ff;
    }
</style>
