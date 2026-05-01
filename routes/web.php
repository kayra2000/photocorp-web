<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\CompanyMasterController;
use App\Http\Controllers\API\CrewController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\EditingPackagesController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\UserAccessManageController;
use App\Http\Controllers\API\EnquiryController;
use App\Http\Controllers\API\MasterEventController;
use App\Http\Controllers\API\MasterCeremonyController;
use App\Http\Controllers\API\CrewSkillsController;
use App\Http\Controllers\API\AlbumTypeController;
use App\Http\Controllers\API\CameraTypeController;
use App\Http\Controllers\API\CoverTypeController;
use App\Http\Controllers\API\MediaPrintController;
use App\Http\Controllers\API\PhotoPrintSizeController;
use App\Http\Controllers\API\SourceEnquiryController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\ServiceLabController;
use App\Http\Controllers\API\QuotationController;
use App\Http\Controllers\API\ReportsController;
use App\Http\Controllers\API\PackagesController;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\EditingOrderController;
use App\Http\Controllers\API\LoginController;
use App\Http\Controllers\API\InvoiceController;
use App\Http\Controllers\API\ImageUploadController;
use App\Http\Controllers\API\ExpenseIncomeController;
use App\Http\Controllers\API\PostProductionData;
use App\Http\Controllers\API\AttendanceController;
use App\Http\Controllers\API\CounterBookingController;
use App\Http\Controllers\API\ReportsNewController;
use App\Http\Controllers\API\AssetManagementController;
use App\Http\Controllers\API\AssetCategoryController;
use App\Http\Controllers\API\AssetTypeController;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Http\Request;




/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/', function () {
//     return view('welcome');
// });

// No need Authentication
// Keep your existing POST route for the actual search
Route::get('/QuotationRecPrint/{company_id}/{id}', [ReportsNewController::class, 'QuotationRecPrintView'])->name('QuotationRecPrint');
Route::get('/bookingRecPrint/{company_id}/{id}', [ReportsNewController::class, 'bookingRecPrintView'])->name('bookingRecPrint');
Route::post('/search-similar/{id}', [ImageUploadController::class, 'searchSimilar'])->name('searchSimilar');
// Add a GET route for QR code access
Route::get('/search-similar/{id}', [ImageUploadController::class, 'searchSimilarPage'])
    ->name('searchSimilarPage');
Route::post('/download-images-zip', [ImageUploadController::class, 'downloadImagesZip'])->name('downloadImagesZip');


Route::get('/', [LoginController::class, 'login'])->name('api.login');
// forgot password web
Route::get('/forgotPass', [LoginController::class, 'forgotPassword'])->name('api.forgotPass');


Route::post('/clear-session', function () {
    session()->forget('jwt_token');
    session()->flush();
    return response()->json(['message' => 'Session cleared']);
});


Route::post('/store-token', function (Request $request) {
    session([
        'jwt_token' => $request->token,
        'user_id' => $request->user_id,
        'company_id' => $request->company_id,
        'user_name' => $request->user_name,
        'user_email' => $request->user_email,
        'user_role' => $request->user_role,
        'user_role_master_id' => $request->user_role_master_id,
        'menuIds' => $request->menuIds,

    ]);
    return response()->json(['message' => 'Token stored']);
});


Route::get('/get-token', function () {
    return response()->json(['token' => session('jwt_token')]);
});






Route::middleware(['check.jwt'])->group(function () {
    Route::prefix('api')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.dashboard');
        Route::get('/home-page', [DashboardController::class, 'homePage'])->name('api.home');

        Route::get('/dashboard/crew', [DashboardController::class, 'index'])->name('api.dashboard.crew');
        Route::get('/dashboard/editor', [DashboardController::class, 'index'])->name('api.dashboard.editor');
        Route::get('/dashboard/both', [DashboardController::class, 'index'])->name('api.dashboard.both');


        // Customer Specific Reports (New Pages)
        Route::get('/customer/events', [EventController::class, 'customerEventReport'])->name('api.customer.events');
        Route::get('/customer/view-events/{id}', [EventController::class, 'customerViewEvents'])->name('api.customer.viewEvents');
        Route::get('/customer/payments', [CustomerController::class, 'customerPaymentReport'])->name('api.customer.payments');
        Route::get('/customer/galleries', [ImageUploadController::class, 'customerGalleries'])->name('api.customer.galleries');
        Route::get('/customer/gallery-detail/{id}', [ImageUploadController::class, 'customerGalleryDetail'])->name('api.customer.gallery.detail');
        Route::get('/customer/image-recognition/{id}', [ImageUploadController::class, 'customerFaceRecognition'])->name('api.customer.faceRec');



        // counter booking
        Route::get('/materialMaster', [CounterBookingController::class, 'materialMaster'])->name('api.counterBooking.materialMaster')->middleware('check.menu:15.16');
        Route::get('/materialEntry', [CounterBookingController::class, 'materialEntry'])->name('api.counterBooking.materialEntry');
        Route::get('/materialEntryReport', [CounterBookingController::class, 'materialEntryReport'])->name('api.counterBooking.materialEntryReport');
        Route::get('/productMaster', [CounterBookingController::class, 'productMaster'])->name('api.counterBooking.productMaster')->middleware('check.menu:15.17');
        Route::get('/productMaster/{id}', [CounterBookingController::class, 'productMaster'])->name('api.counterBooking.productEdit');
        Route::get('/counterEntry', [CounterBookingController::class, 'counterEntry'])->name('api.counterBooking.counterEntry');

        Route::get('/counterBookingView', [CounterBookingController::class, 'counterBookingView'])->name('api.counterBooking.view');
        Route::get('/counterBookingDetailsReports', [CounterBookingController::class, 'counterBookingDetailsReports'])->name('api.counterBooking.detailsReports');
        Route::get('/materialFilterReport', [CounterBookingController::class, 'materialFilterReport'])->name('api.counterBooking.materialFilterReport');
        Route::get('/materialDamageEntry', [CounterBookingController::class, 'materialDamageEntry'])->name('api.counterBooking.materialDamageEntry');
        Route::get('/customerPayment/{id}', [CounterBookingController::class, 'customerPayment'])->name('api.counterBooking.customerPayment');
        Route::get('/counterProfitLoss', [CounterBookingController::class, 'counterProfitLoss'])->name('api.counterBooking.counterProfitLoss');

        //AttendanceController
        Route::get('/attendance', [AttendanceController::class, 'index'])->name('api.attendance.index')->middleware('check.menu:15.18');
        Route::get('/leave', [AttendanceController::class, 'holidayPage'])->name('api.attendance.leave')->middleware('check.menu:15.18');
        Route::get('/download-holiday-report/{company_id}', [AttendanceController::class, 'downloadHolidayReport'])->name('download.holiday.report');
        Route::get('/attendanceReport', [AttendanceController::class, 'report'])->name('api.attendance.report');
        Route::get('/attendanceApproval', [AttendanceController::class, 'attendanceApproval'])->name('api.attendance.attendanceApproval');
        Route::get('/attendanceApproval/{id?}', [AttendanceController::class, 'attendanceApproval'])->name('api.attendance.attendanceApproval.edit');
        Route::get('/salarySlip', [AttendanceController::class, 'salarySlip'])->name('api.attendance.salarySlip');
        Route::get('/salarySlip/{id?}', [AttendanceController::class, 'salarySlip'])->name('api.attendance.salarySlipEdit');
        Route::get('/salaryReport/{id}', [AttendanceController::class, 'salaryReportsView'])->name('api.salaryReports');

        // ENDN

        //customer Section
        Route::get('/service-master/customer', [CustomerController::class, 'index'])->name('api.customer.index')->middleware('check.menu:15.6');
        Route::get('/service-master/customer/show', [CustomerController::class, 'show'])->name('api.customer.show')->middleware('check.menu:14.1');
        Route::get('/service-master/customer/accounts', [CustomerController::class, 'customerEventData'])->name('api.customer.accounts')->middleware('check.menu:14.1');
        Route::get('/service-master/customer/{id}', [CustomerController::class, 'index'])->name('api.customer.edit');;
        Route::get('/customer/{id}/events', [CustomerController::class, 'eventList'])->name('api.customer.eventList')->middleware('check.menu:10.1');

        // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++

        //Account ->Customer Account Section
        Route::get('/customer-account', [CustomerController::class, 'customersAccount'])->name('api.customer.customerAccount')->middleware('check.menu:10.1');
        Route::get('/customer-account-pay/{id}', [CustomerController::class, 'customerAccountPay'])->name('api.customer.customerAccountPay');

        // User Registration Section
        Route::get('/register', [RegisterController::class, 'index'])->name('api.register.index');
        Route::get('/register/show', [RegisterController::class, 'show'])->name('api.register.show');
        Route::get('/register-studio/{id}', [RegisterController::class, 'indexCompany'])->name('api.register.edit');
        // change password
        Route::get('/changePassword', [RegisterController::class, 'changePassword'])->name('api.changePassword');


        //company Section
        Route::get('/studio-Master', [CompanyMasterController::class, 'index'])->name('api.getCompanyMaster.index');
        Route::get('/studio-Master/show', [CompanyMasterController::class, 'show'])->name('api.getCompanyMaster.show');
        Route::get('/studio-Master/{id}', [CompanyMasterController::class, 'index'])->name('api.studio.edit');


        // Crew Section
        Route::get('/crew-ceremony-service-charges/{id}', [CrewController::class, 'crewCeremonyServicesMaster'])->name('api.crew.addCeremonyServices');

        Route::get('/service-master/crew-editor', [CrewController::class, 'index'])->name('api.crew.index')->middleware('check.menu:15.4');
        Route::get('/crew-editor/show', [CrewController::class, 'show'])->name('api.crew.show')->middleware('check.menu:14');
        Route::get('/service-master/crew-editor/{id}', [CrewController::class, 'index'])->name('api.crew-editor.edit');
        Route::get('/crew-account-editor-details/{id}', [CrewController::class, 'crewAccountEditorDetailsById'])->name('api.crew.crewAccountEditorDetailsById');
        Route::get('/crew-editor-account-editor-details/{id}', [CrewController::class, 'crewAccountEditorDetailsByIdForCrewDashboard'])->name('api.crew.crewAccountEditorDetailsByIdForCrewDashboard');
        // ++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
        // Account -> Crew Account Section
        Route::get('/crew-account', [CrewController::class, 'crewAccount'])->name('api.crew.crewAccountList')->middleware('check.menu:10');
        Route::get('/crew-account-list/{id}', [CrewController::class, 'crewAccountList'])->name('api.crew.crewAccountListById');
        Route::get('/crew-account-list-by-crew-id/{id}', [CrewController::class, 'crewAccountCreate'])->name('api.crew.crewAccountCreate');
        Route::get('/crew-account-details/{id}', [CrewController::class, 'crewAccountDetails'])->name('api.crew.crewAccountDetails');
        Route::get('/report_ceremony', [CrewController::class, 'reportCeremony'])->name('api.reportCeremony')->middleware('check.menu:14.5');
        Route::get('/event_report_ceremony', [CrewController::class, 'reportEvent'])->name('api.reportEvent')->middleware('check.menu:14.7');

        // EditingOrderController
        Route::get('/lab-booking-report', [EditingOrderController::class, 'labBookingReport'])->name('api.labBookingReport')->middleware('check.menu:7.2');
        Route::get('/user-access-page', [UserAccessManageController::class, 'userAccess'])->name('api.userAccessManagement');

        Route::get('/users/{id}/access', [UserAccessManageController::class, 'showUserAccess'])
            ->name('api.users.access.show');

        Route::get('/editing-order', [EditingOrderController::class, 'index'])->name('api.editingOrder.index')->middleware('check.menu:7');
        Route::get('/editing-order/{id}', [EditingOrderController::class, 'index']);
        Route::get('/editing-order/{id}/{fileId}', [EditingOrderController::class, 'index']);

        Route::get('/editing-order-report', [EditingOrderController::class, 'show'])->name('api.editingOrder.show')->middleware('check.menu:7.1');
        Route::get('/editingOrder/add-more-order/{id}', [EditingOrderController::class, 'addMoreEditingOrder'])->name('api.addMoreOrder');
        Route::get('/orderData/view-orders/{id}', [EditingOrderController::class, 'viewOrders'])->name('api.view.orders');

        // Emloyee Details
        Route::get('/employee-registration', [EmployeeController::class, 'index'])->name('api.employee.index')->middleware('check.menu:13.4');
        Route::get('/employee-details/{id}', [EmployeeController::class, 'index'])->name('api.employee.edit');
        Route::get('/employee-show', [EmployeeController::class, 'employeeShow'])->name('api.employee.show')->middleware('check.menu:13.5');


        // Editing Package Section web sction
        Route::get('/editing-packages', [EditingPackagesController::class, 'index'])->name('api.editingPackages.index')->middleware('check.menu:15.7');
        Route::get('/editing-packages-order', [EditingPackagesController::class, 'editingPackagesOrder'])->name('api.editingPackages.editingPackagesOrder')->middleware('check.menu:15.7');

        Route::get('/crew-account-booking-report/{id}', [CrewController::class, 'crewAccountBookingReport'])->name('api.crew.crewAccountBookingReport');
        Route::get('/crew-account-booking-report-by-crew/{id}', [CrewController::class, 'crewAccountBookingReportByCrew'])->name('api.crew.crewAccountBookingReportByCrew');
        Route::get('/crew-account-payment-report/{id}', [CrewController::class, 'crewAccountPaymentReport'])->name('api.crew.crewAccountPaymentReport');
        Route::get('/crew-account-list-by-crew-edit/{editId}', [CrewController::class, 'crewAccountEdit'])->name('api.crew.crewAccountEdit');

        //payment
        Route::get('/expense', [ExpenseIncomeController::class, 'index'])->name('api.expenseIncome.index')->middleware('check.menu:9');
        Route::get('/expense/{id}', [ExpenseIncomeController::class, 'index']);
        Route::get('/expense-show', [ExpenseIncomeController::class, 'show'])->name('api.expenseIncome.show')->middleware('check.menu:9.1');


        // Enquiry Section
        Route::get('/enquiry', [EnquiryController::class, 'index'])->name('api.enquiry.index')->middleware('check.menu:2');
        Route::get('/enquiry/show', [EnquiryController::class, 'show'])->name('api.enquiry.show')->middleware('check.menu:14.2');
        Route::get('/enquiry/{id}', [EnquiryController::class, 'index'])->name('api.enquiry.edit');


        // Event Section
        Route::get('/event', [EventController::class, 'index'])->name('api.event.index')->middleware('check.menu:4');
        Route::get('/invoice', [EventController::class, 'invoice'])->name('api.invoice');
        Route::get('/eventprofitloss', [EventController::class, 'eventprofitloss'])->name('api.eventprofitloss');
        Route::get('/event/show', [EventController::class, 'show'])->name('api.events.show')->middleware('check.menu:14.3');
        Route::get('/event/{id}', [EventController::class, 'index']);
        Route::get('/event/{id}/{ceremonyId}', [EventController::class, 'index']);
        Route::get('/eventData/enqReference', [EventController::class, 'enquiryReference'])->name('api.eventData.enqReference')->middleware('check.menu:4.1');
        Route::get('/eventData/quotationReference', [EventController::class, 'quotationReference'])->name('api.eventData.quotationReference')->middleware('check.menu:4.2');
        Route::get('/eventData/add-more-events/{id}', [EventController::class, 'addMoreEvents'])->name('api.add.more.events');
        Route::get('/eventData/view-events/{id}', [EventController::class, 'viewEvents'])->name('api.view.events');
        Route::delete('/ceremony/delete/{id}/{ceremony_name}', [EventController::class, 'destroy']);


        Route::get('/event-add-enquiry-reference/{id}', [EventController::class, 'event_enquiry_reference'])->name('api.event_enquiry_Reference');
        Route::get('/event-add-quotation-Reference/{id}', [EventController::class, 'event_quotation_Reference'])->name('api.event_quotation_Reference');


        //CrewSkills
        Route::get('/service-master/crew-skills', [CrewSkillsController::class, 'index'])->name('api.crew-skills.index')->middleware('check.menu:15.5');

        // Services Master ---

        Route::get('/service-master/master-event', [MasterEventController::class, 'index'])->name('api.servicesMaster.eventMaster.index')->middleware('check.menu:15.8');
        Route::get('/service-master/master-ceremony', [MasterCeremonyController::class, 'index'])->name('api.servicesMaster.ceremonyMaster.index')->middleware('check.menu:15.2');

        // Asset Management
        Route::get('/asset-management/create', [AssetManagementController::class, 'index'])->name('api.assetManagement.index');
        Route::get('/asset-management/report', [AssetManagementController::class, 'report'])->name('api.assetManagement.report');
        Route::get('/asset-management/return-report', [AssetManagementController::class, 'returnReport'])->name('api.assetManagement.returnReport');

        Route::get('/service-master/asset-category', [AssetCategoryController::class, 'index'])->name('api.assetCategory.index');
        Route::get('/service-master/asset-type', [AssetTypeController::class, 'index'])->name('api.assetType.index');

        Route::get('/service-master/album-type', [AlbumTypeController::class, 'index'])->name('api.servicesMaster.albumType.index')->middleware('check.menu:15');
        Route::get('/service-master/camera-type', [CameraTypeController::class, 'index'])->name('api.servicesMaster.cameraType.index')->middleware('check.menu:15.1');
        Route::get('/service-master/cover-type', [CoverTypeController::class, 'index'])->name('api.servicesMaster.coverType.index')->middleware('check.menu:15.3');
        Route::get('/service-master/media-print', [MediaPrintController::class, 'index'])->name('api.servicesMaster.mediaPrint.index')->middleware('check.menu:15.9');
        Route::get('/service-master/photo-print-size', [PhotoPrintSizeController::class, 'index'])->name('api.servicesMaster.photoPrintSize.index')->middleware('check.menu:15.11');
        Route::get('/service-master/source-enquiry', [SourceEnquiryController::class, 'index'])->name('api.servicesMaster.sourceOfEnquiry.index')->middleware('check.menu:15.14');
        Route::get('/service-master/service', [ServiceController::class, 'index'])->name('api.servicesMaster.service.index')->middleware('check.menu:15.12');

        // Service Lab
        Route::get('/service-master/serviceLab', [ServiceLabController::class, 'index'])->name('api.servicesMaster.serviceLab.index')->middleware('check.menu:15.13');


        // Quotation Section
        Route::get('/edit-quotations/{id}', [QuotationController::class, 'edit'])->name('api.quotation.edit');
        Route::put('/quotationsData/{id}', [QuotationController::class, 'update'])->name('api.quotation.update');
        Route::post('/quotationsData', [QuotationController::class, 'store'])->name('api.quotation.store');
        Route::get('/quotation/enquiry-reference', [QuotationController::class, 'enquiryReference'])->name('api.quotation.enquiryReference')->middleware('check.menu:3');
        Route::get('/quotation-by-enquiry-reference/{enquiryId}', [QuotationController::class, 'index'])->name('api.quotationbyenquiryReference');
        Route::get('/quotations', [QuotationController::class, 'index'])->name('api.quotation.index')->middleware('check.menu:3.1');
        Route::get('/quotations/{id}', [QuotationController::class, 'index']);
        Route::get('/quotation-report', [QuotationController::class, 'showQuotation'])->name('api.quotation.show')->middleware('check.menu:14.4');
        Route::get('/quotation-print/{id}', [QuotationController::class, 'quotationPrint'])->name('api.quotationPrint');
        Route::get('/service-master/quotationFormat', [QuotationController::class, 'quotationFormat'])->name('api.quotation.quotationFormat')->middleware('check.menu:15.15');
        Route::get('/service-master/quotationFormat/{id}', [QuotationController::class, 'quotationFormat'])->name('api.quotation.quotationFormat.edit');


        // Packages Section
        Route::get('/service-master/packages', [PackagesController::class, 'index'])->name('api.servicesMaster.packages.index')->middleware('check.menu:15.10');
        Route::get('/service-master/packages/{id}', [PackagesController::class, 'index']);
        Route::get('/package-edit/{id}', [PackagesController::class, 'packageEdit'])->name('api.package.edit');



        // Report Section
        Route::get('/bookingReceipt', [ReportsController::class, 'bookingReceiptView'])->name('api.bookingReceipt')->middleware('check.menu:5');
        Route::get('/bookingReport/{id}', [ReportsController::class, 'bookingReportsView'])->name('api.bookingReports');

        // Calendar Section
        Route::get('/ceremony-calendar', [ReportsController::class, 'getCeremonyCalendar'])->name('api.calendar.ceremonyCalendar')->middleware('check.menu:6');;

        Route::get('/service-master', [ReportsController::class, 'sideBarMaster'])->name('api.serviceMaster');

        // Upload page (create)
        Route::get('/uploadImage/{booking_for_name?}', [ImageUploadController::class, 'index'])->name('api.uploadImage.index');
        Route::get('/get-uploaded-image/show', [ImageUploadController::class, 'show'])->name('api.getUploadedImage.show')->middleware('check.menu:12');

        // Edit page (existing upload)
        Route::get('/getUploadImageById/{id}', [ImageUploadController::class, 'edit'])->name('api.image.edit');


        Route::get('/get-uploaded-image-by-eventId', [ImageUploadController::class, 'eventWiseImageReport'])->name('api.getUploadedImageByEventWise')->middleware('check.menu:12');

        Route::get('/image-recognition/{id}', [ImageUploadController::class, 'faceRecognizeByEventId'])->name('api.faceRecImageByEventId');
        Route::post('/download-images-zip', [ImageUploadController::class, 'downloadImagesZip'])->name('api.downloadImagesZip');

        // Invoice 
        Route::get('/invoiceCreation', [InvoiceController::class, 'invoiceCreation'])->name('api.invoice.create')->middleware('check.menu:8');
        Route::get('/invoice/list', [InvoiceController::class, 'invoiceList'])->name('api.invoice.list')->middleware('check.menu:8.1');
        Route::get('/invoice/{id}', [InvoiceController::class, 'index'])->name('api.invoice.index');
        Route::get('/invoice_format/{id}', [InvoiceController::class, 'invoice_format'])->name('api.invoice_format');

        Route::get('/post-production', [PostProductionData::class, 'index'])->name('api.postProduction.postProductionData')->middleware('check.menu:11');
        Route::get(
            '/post-production-data/{id}/{eventId?}',
            [PostProductionData::class, 'postProductionDataCreate']
        )->name('api.postProduction.postProductionDataCreate');

        Route::get('/view-post-production', [PostProductionData::class, 'view_report'])->name('api.postProduction.view_report_data')->middleware('check.menu:11');
    });
});
