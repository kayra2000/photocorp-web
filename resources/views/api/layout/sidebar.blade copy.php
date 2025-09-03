<nav id="navbar" class="pc-sidebar no-print">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="#" class="b-brand text-primary">
                <img src="{{ asset('assets/images/logo_photo.png') }}" class="img-fluid" alt="logo">
            </a>
        </div>
        <div class="navbar-content">
            <ul class="pc-navbar">
                <li onclick="setTheme('theme-green')" class="pc-item pc-hasmenu">
                    <a href="{{ route('api.dashboard') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-chart-line"></i>
                        </span>
                        <span class="pc-mtext">Dashboard</span>
                    </a>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="{{ route('api.enquiry.index') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fa fa-plus"></i>
                        </span>
                        <span class="pc-mtext">Enquiry</span>
                    </a>
                </li>

                <li onclick="setTheme('theme-red')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-file-signature"></i>
                        </span>
                        <span class="pc-mtext">Quotation</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="{{route('api.quotation.enquiryReference')}}">
                                <i class="fas fa-id-badge" style="margin-right: 15px;"></i> Enquiry Reference</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{route('api.quotation.index')}}">
                                <i class="fas fa-user-slash" style="margin-right: 15px;"></i>Without Reference</a>
                        </li>
                    </ul>
                </li>

                <li onclick="setTheme('theme-red')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#eventSubmenu"
                        aria-expanded="false" aria-controls="eventSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-calendar-check"></i>
                        </span>
                        <span class="pc-mtext">Event</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="eventSubmenu">
                        <li class="pc-item">
                            <a class="pc-link" href="{{route('api.event.index')}}">
                                <i class="fas fa-user-slash" style="margin-right: 15px;"></i> Without Reference
                            </a>
                        </li>
                        <li class="pc-item pc-hasmenu">
                            <a href="#!" class="pc-link" data-bs-target="#withRefSubmenu"
                                aria-expanded="false" aria-controls="withRefSubmenu">
                                <i class="fas fa-link" style="margin-right: 15px;"></i> With Reference
                                <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                            </a>
                            <ul class="pc-submenu" id="withRefSubmenu">
                                <li class="">
                                    <a class="pc-link" href="{{route('api.eventData.enqReference')}}">
                                        <i class="fa fa-question-circle" style="margin-right: 15px;"></i> Enquiry
                                    </a>
                                </li>
                                <li class="">
                                    <a class="pc-link" href="{{route('api.eventData.quotationReference')}}">
                                        <i class="fas fa-file-invoice" style="margin-right: 15px;"></i> Quotation
                                    </a>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </li>

                <li class="pc-item">
                    <a href="{{route('api.bookingReceipt')}}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-file-invoice"></i>
                        </span>
                        <span class="pc-mtext">Booking Receipt</span>
                    </a>
                </li>

                <li class="pc-item pc-hasmenu">
                    <a href="{{ route('api.calendar.ceremonyCalendar') }}" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-calendar-alt"></i>
                        </span>
                        <span class="pc-mtext">Calendar</span>
                    </a>
                </li>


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
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.invoice.create') }}">
                                <i class="fas fa-plus-circle" style="margin-right: 15px;"></i> Create Invoice
                            </a>
                        </li>
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.invoice.list') }}">
                                <i class="fas fa-list" style="margin-right: 15px;"></i> Invoice List
                            </a>
                        </li>
                    </ul>
                </li>

                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-money-bill-wave"></i>
                        </span>
                        <span class="pc-mtext">Expense Income</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.expenseIncome.index') }}">
                                <i class="fas fa-money-bill" style="margin-right: 15px;"></i>Index</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{ route('api.expenseIncome.show') }}">
                                <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Report</a>
                        </li>
                    </ul>
                </li>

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
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.crew.crewAccountList') }}">
                                <i class="fas fa-user-cog" style="margin-right: 15px;"></i> Crew Account
                            </a>
                        </li>
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.customer.customerAccount') }}">
                                <i class="fas fa-users" style="margin-right: 15px;"></i> Customer Account
                            </a>
                        </li>
                    </ul>
                </li>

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
                        <li class="pc-item">
                            <a class="pc-link" href="{{ route('api.postProduction.postProductionData')}}">
                                <i class="fas fa-file-alt" style="margin-right: 15px;"></i> Reports
                            </a>
                        </li>
                    </ul>
                </li>

                <li onclick="setTheme('theme-blue')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link" data-bs-target="#invoiceSubmenu"
                        aria-expanded="false" aria-controls="imageSubmenu">
                        <span class="pc-micon">
                            <i class="fas fa-file-image"></i>
                        </span>
                        <span class="pc-mtext">Image</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu" id="imageSubmenu">
                        <!-- <li class="pc-item">
                            <a href="" class="pc-link">
                                <span class="pc-micon">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                </span>
                                <span class="pc-mtext">  Image</span>
                            </a>
                        </li> -->
                        <li class="pc-item">
                            <a href="{{ route('api.getUploadedImage.show') }}" class="pc-link">
                                <span class="pc-micon">
                                    <i class="fas fa-image"></i>
                                </span>
                                <span class="pc-mtext"> Image Report</span>
                            </a>
                        </li>
                    </ul>
                </li>
                <li onclick="setTheme('theme-yellow')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-folder-open"></i>
                        </span>
                        <span class="pc-mtext">User Registration</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="{{route('api.register.index')}}">
                                <i class="fas fa-clipboard-list" style="margin-right: 15px;"></i>Register</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{route('api.register.show')}}">
                                <i class="fas fa-folder-open" style="margin-right: 15px;"></i>Registration List</a>
                        </li>

                        
                        <li class="pc-item"><a class="pc-link" href="{{route('api.getCompanyMaster.index')}}">
                                <i class="fas fa-building" style="margin-right: 15px;"></i> Studio</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{route('api.getCompanyMaster.show')}}">
                                <i class="fa fa-file-contract" style="margin-right: 15px;"></i> Studio Reports</a>
                        </li>
                    </ul>
                </li>
                
                <li onclick="setTheme('theme-yellow')" class="pc-item pc-hasmenu">
                    <a href="#!" class="pc-link">
                        <span class="pc-micon">
                            <i class="fas fa-folder-open"></i>
                        </span>
                        <span class="pc-mtext">Reports</span>
                        <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
                    </a>
                    <ul class="pc-submenu">
                        <li class="pc-item"><a class="pc-link" href="{{route('api.crew.show')}}">
                                <i class="fas fa-clipboard-list" style="margin-right: 15px;"></i>Crew Reports</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{route('api.customer.show')}}">
                                <i class="fas fa-folder-open" style="margin-right: 15px;"></i>Customer Reports</a>
                        </li>

                        <li class="pc-item"><a class="pc-link" href="{{route('api.enquiry.show')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Enquiry Reports</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{route('api.events.show')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Event Reports</a>
                        </li>
                        <li class="pc-item"><a class="pc-link" href="{{route('api.quotation.show')}}">
                                <i class="fa fa-file" style="margin-right: 15px;"></i>Quotation Reports</a>
                        </li>
                        
                    </ul>
                </li>
                
                <li class="pc-item">
                    <a class="pc-link" href="{{route('api.serviceMaster')}}">
                        <i class="fas fa-calendar-alt" style="margin-right: 15px;"></i>  Master Data
                    </a>
                </li>
                <!-- <li class="pc-item pc-hasmenu">
               <a href="#!" class="pc-link">
                   <span class="pc-micon">
                       <i class="fas fa-file-invoice-dollar"></i>
                   </span>
                   <span class="pc-mtext">Counter Booking</span>
                   <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
               </a>
               <ul class="pc-submenu">
                   <li class="pc-item"><a class="pc-link" href="../CounterBooking/CounterBooking_Details.php">
                           <i class="fas fa-info-circle" style="margin-right: 15px;"></i> Booking Details</a></li>
                   <li class="pc-item"><a class="pc-link" href="../CounterBooking/CounterBooking_View.php">
                           <i class="fas fa-eye" style="margin-right: 15px;"></i>View</a></li>
                   <li class="pc-item"><a class="pc-link" href="../CounterBooking/CounterBookingEntry.php">
                           <i class="fas fa-plus-square" style="margin-right: 15px;"></i>Entry</a></li>
                   <li class="pc-item"><a class="pc-link" href="../CounterBooking/PrintingDataView_Entry.php">
                           <i class="fas fa-print" style="margin-right: 15px;"></i>Printing Data Entry</a></li>
               
               </ul>
               </li> -->
                <!-- <li class="pc-item pc-hasmenu">
               <a href="#!" class="pc-link">
                   <span class="pc-micon">
                       <i class="fas fa-video"></i>
                   </span>
                   <span class="pc-mtext">PostProduction Data</span>
                   <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
               </a>
               <ul class="pc-submenu">
               
                   <li class="pc-item"><a class="pc-link" href="../PostProductionData/pp_view.php">
                           <i class="fas fa-eye" style="margin-right: 15px;"></i>View</a></li>
                   <li class="pc-item"><a class="pc-link" href="../PostProductionData/post_production_report.php">
                           <i class="fas fa-chart-line" style="margin-right: 15px;"></i> Reports</a></li>
               
               
               </ul>
               </li> -->
                <!-- <li class="pc-item pc-hasmenu">
               <a href="#!" class="pc-link">
                   <span class="pc-micon">
                       <i class="fas fa-chart-bar"></i>
                   </span>
                   <span class="pc-mtext">Reports Master</span>
                   <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
               </a>
               <ul class="pc-submenu">
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/CeremonyCalendar.php">
                           <i class="fas fa-calendar-alt" style="margin-right: 15px;"></i> Ceremony Calendar</a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/CreatedInvoice.php">
                           <i class="fas fa-file-invoice-dollar" style="margin-right: 15px;"></i>Created
                           Invoice</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/CrewCeremonyReport.php">
                           <i class="fas fa-user-check" style="margin-right: 15px;"></i>Crew Ceremony Report</a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/CrewReport.php">
                           <i class="fas fa-users-cog" style="margin-right: 15px;"></i>Crew Report </a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/CrewReportView.php">
                           <i class="fas fa-eye" style="margin-right: 15px;"></i> Crew Report View</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/CustomerReport.php">
                           <i class="fas fa-user-friends" style="margin-right: 15px;"></i>Customer Report</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/EditorReport.php">
                           <i class="fas fa-user-edit" style="margin-right: 15px;"></i>Editor Report </a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/EditorReportView.php">
                           <i class="fas fa-eye" style="margin-right: 15px;"></i>Editor Report View </a></li>
               
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/eventInvoice.php">
                           <i class="fas fa-file-invoice" style="margin-right: 15px;"></i>Event Invoice</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/ProfitLossAcc.php">
                           <i class="fas fa-chart-line" style="margin-right: 15px;"></i>Profit Loss </a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/QuotationCreated.php">
                           <i class="fas fa-file-signature" style="margin-right: 15px;"></i>Editor Report View </a>
                   </li>
               
               </ul>
               </li> -->
                <!-- <li class="pc-item pc-hasmenu">
               <a href="#!" class="pc-link">
                   <span class="pc-micon">
                       <i class="fas fa-edit"></i>
                   </span>
                   <span class="pc-mtext">View EditEvent</span>
                   <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
               </a>
               <ul class="pc-submenu">
                   <li class="pc-item"><a class="pc-link" href="../ViewEditEvent/add_crew_booking.php">
                           <i class="fas fa-user-plus" style="margin-right: 15px;"></i> Add Crew Booking</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ViewEditEvent/edit_ceremony.php">
                           <i class="fas fa-edit" style="margin-right: 15px;"></i>Edit Ceremony</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ViewEditEvent/EventReport.php">
                           <i class="fas fa-file-alt" style="margin-right: 15px;"></i>Event Report </a></li>
                   <li class="pc-item"><a class="pc-link" href="../ViewEditEvent/OneViewEdit.php">
                           <i class="fas fa-eye" style="margin-right: 15px;"></i>OneView Edit </a></li>
               
               </ul>
               </li> -->
                <!-- <li class="pc-item pc-hasmenu">
               <a href="#!" class="pc-link">
                   <span class="pc-micon">
                       <i class="fas fa-database"></i>
                   </span>
                   <span class="pc-mtext">AccountEntry</span>
                   <span class="pc-arrow"><i data-feather="chevron-right"></i></span>
               </a>
               <ul class="pc-submenu">
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CreateInvoice.php">
                           <i class="fas fa-file-invoice" style="margin-right: 15px;"></i> Create Invoice</a></li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CrewAcc.php">
                           <i class="fas fa-users-cog" style="margin-right: 15px;"></i>Crew Account</a></li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CrewAccDetail.php">
                           <i class="fas fa-file-alt" style="margin-right: 15px;"></i>CrewAcc Detail Report</a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CrewAccEntry.php">
                           <i class="fas fa-plus-square" style="margin-right: 15px;"></i>CrewAccount Entry </a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CrewAccReport.php">
                           <i class="fas fa-chart-line" style="margin-right: 15px;"></i> CrewAccount Report</a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CustomerAcc.php">
                           <i class="fas fa-user-friends" style="margin-right: 15px;"></i>Customer Account</a></li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CustomerAccPay.php">
                           <i class="fas fa-hand-holding-usd" style="margin-right: 15px;"></i>CustomerAccount Pay
                       </a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../AccountEntry/CustomerAccView.php">
                           <i class="fas fa-eye" style="margin-right: 15px;"></i>CustomerAccount View </a></li>
               
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/Editor.php">
                           <i class="fas fa-user-edit" style="margin-right: 15px;"></i>Editor</a></li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/ExpenseIncomeCreate.php">
                           <i class="as fa-plus-circle" style="margin-right: 15px;"></i>ExpenseIncome Create </a>
                   </li>
                   <li class="pc-item"><a class="pc-link" href="../ReportsMaster/ExpenseIncomeReport.php">
                           <i class="as fa-chart-pie" style="margin-right: 15px;"></i>ExpenseIncome Report </a>
                   </li>
               
               </ul>
               </li> -->
                <!-- <ul class="pc-submenu">
                    <li class="pc-item">
                  <a class="pc-link" href="../component/cc_alldata_report.php">
                      <i class="fas fa-chart-line" style="margin-right: 15px;"></i> Reports
                  </a>
                  </li>
                  <li class="pc-item">
                  <a class="pc-link" href="../component/cc_editingorder.php">
                      <i class="fas fa-edit" style="margin-right: 15px;"></i> Edit Reports
                  </a>
                  </li>
                  <li class="pc-item">
                  <a class="pc-link" href="../component/cc_latest_report.php">
                      <i class="fas fa-history" style="margin-right: 15px;"></i> Latest Reports
                  </a>
                  </li>
                  <li class="pc-item">
                  <a class="pc-link" href="../component/cc_quotation.php">
                      <i class="fas fa-file-signature" style="margin-right: 15px;"></i> Quotation
                  </a>
                  </li>
                  <li class="pc-item">
                  <a class="pc-link" href="../component/cc_reportorder.php">
                      <i class="fas fa-file-alt" style="margin-right: 15px;"></i>Order Report
                  </a>
                  </li>
                  <li class="pc-item">
                  <a class="pc-link" href="../component/cec3.php">
                      <i class="fas fa-sliders-h" style="margin-right: 15px;"></i> Ceremony Report
                  </a>
                  </li>

                </ul> -->
            </ul>
        </div>
    </div>
</nav>

<script>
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
    };
</script>