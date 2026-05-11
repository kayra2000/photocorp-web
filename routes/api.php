<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\CustomerController;
use App\Http\Controllers\API\CrewController;
use App\Http\Controllers\API\EditorController;
use App\Http\Controllers\API\EnquiryController;
use App\Http\Controllers\API\AlbumTypeController;
use App\Http\Controllers\API\CameraTypeController;
use App\Http\Controllers\API\CeremonyController;
use App\Http\Controllers\API\CoverTypeController;
use App\Http\Controllers\API\EmployeeController;
use App\Http\Controllers\API\EventController;
use App\Http\Controllers\API\MediaPrintController;
use App\Http\Controllers\API\PhotoPrintSizeController;
use App\Http\Controllers\API\CrewCeremonyServiceChargesController;
use App\Http\Controllers\API\ServiceController;
use App\Http\Controllers\API\ServiceLabController;
use App\Http\Controllers\API\SourceEnquiryController;
use App\Http\Controllers\API\LeadController;
use App\Http\Controllers\API\EventCeremonyController;
use App\Http\Controllers\API\QuotationController;
use App\Http\Controllers\API\AddMoreCeremonyContoller;
use App\Http\Controllers\API\AddMoreEditingOrderController;
use App\Http\Controllers\API\EditingOrderBookingController;
use App\Http\Controllers\API\EditingPackageController;
use App\Http\Controllers\API\CounterBookingEntryDetailsController;
use App\Http\Controllers\API\AddCrewBookingController;
use App\Http\Controllers\API\EventImageUploadController;
use App\Http\Controllers\API\UserAccessController;
use App\Http\Controllers\API\CrewSkillsController;
use App\Http\Controllers\API\RemarkController;
use App\Http\Controllers\API\PackageController;
use App\Http\Controllers\API\CeremonyCalendarController;
use App\Http\Controllers\API\RegisterController;
use App\Http\Controllers\API\CompanyMasterController;
use App\Http\Controllers\API\InvoiceController;
use App\Http\Controllers\API\CrewAccountController;
use App\Http\Controllers\API\CustomerAccountController;
use App\Http\Controllers\API\CustomerEventListController;
use App\Http\Controllers\API\ExpenseIncomeController;
use App\Http\Controllers\API\PostProductionController;
use App\Http\Controllers\API\DashboardController;
use App\Http\Controllers\API\CounterBookingController;
use App\Http\Controllers\API\AttendanceController;
use App\Http\Controllers\API\AssetMasterController;
use App\Http\Controllers\API\AssetCategoryController;
use App\Http\Controllers\API\AssetTypeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Models\Invoice;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
Route::middleware('jwt.auth')->get('/user', function (Request $request) {
    return $request->user();
});



Route::options('{any}', function () {
    return response()->json([], 200);
})->where('any', '.*');

Route::post('/user/register', [AuthController::class, 'register']);
Route::post('/user/login', [AuthController::class, 'login'])->name('login');
Route::post('/user/forgotPass', [AuthController::class, 'forgotPassword'])->name('forgotPassword');

Route::middleware(['jwt.verify'])->group(function () {
    Route::post('/user/logout', [AuthController::class, 'logout']);
    Route::get('/user/profile', [AuthController::class, 'profile']);
    Route::get('/users', [UserController::class, 'index'])->middleware('role:admin,crew,both');
    Route::get('/users/{id}', [UserController::class, 'show'])->middleware('role:admin,crew,both');
    Route::put('/users/{id}', [UserController::class, 'update'])->middleware('role:admin,crew,both');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->middleware('role:admin,crew,both');
    Route::post('user/changePassword/{user_email}', [UserController::class, 'changePassword']);
    Route::post('user/empChangePassword/{user_email}', [EmployeeController::class, 'empChangePassword']);
    Route::post('user/crewChangePassword/{user_email}', [CrewController::class, 'crewChangePassword']);
});


//employee Details
Route::post('employeeDetails', [EmployeeController::class, 'employeeDetails']);
Route::put('employeeDetailsUpdate/{id}', [EmployeeController::class, 'employeeDetailsUpdate']);
Route::get('getOneEmployeeDetails/{id}', [EmployeeController::class, 'getOneEmployeeDetails']);
Route::get('getEmployeeDetails', [EmployeeController::class, 'getEmployeeDetails']);
Route::apiResource('registers', RegisterController::class);
//changePassword
Route::apiResource('packages', PackageController::class);
Route::get('packages/get-package-details-quotation/{name}', [PackageController::class, 'getQuotationPackageDetails']);
Route::get('packages/get-package-details/{name}', [PackageController::class, 'getPackageDetails']);
Route::apiResource('remarks', RemarkController::class);
Route::get('packages/edit/{id}', [PackageController::class, 'getPackageEdit']);


Route::apiResource('photoprint_size', PhotoPrintSizeController::class);
Route::apiResource('add-more-ceremony', AddMoreCeremonyContoller::class);
Route::get('add-more-ceremony/getEventDetails/{id}', [AddMoreCeremonyContoller::class, 'getEventDetailsByEventID']);
Route::apiResource('companyMaster', CompanyMasterController::class);
Route::get('get-prefix/{id}', [CompanyMasterController::class, 'getprefixdatabycompanyid']);

Route::get('/getUploadImageById/{service_name}', [EventImageUploadController::class, 'getUploadImageById']);
Route::apiResource('event-upload-image', EventImageUploadController::class);

Route::middleware(['jwt.verify'])->group(function () {
    Route::get('/report_ceremony', [CrewController::class, 'reportCeremony'])->name('api.reportCeremony');
    Route::get('crews-eventReport', [CrewController::class, 'eventReport']);
    Route::post('user-access', [UserAccessController::class, 'storeUserAccessData']);
    Route::get('giveUserAccess/{id}', [UserAccessController::class, 'getUserAccessDetails']);



    //counter booking ADDDDDDDDDDD
    Route::post('materialStore', [CounterBookingController::class, 'materialStore']);
    Route::put('materialUpdate/{id}', [CounterBookingController::class, 'materialUpdate']);
    Route::get('materialEdit/{id}', [CounterBookingController::class, 'materialEdit']);
    Route::get('materialShow', [CounterBookingController::class, 'materialShow']);

    //attendance
    Route::post('attendanceRecordSearch', [AttendanceController::class, 'getAttendanceRecord']);
    Route::post('attendanceStore', [AttendanceController::class, 'store'])->name('attendance.store');
    Route::post('attendanceAdd', [AttendanceController::class, 'attendanceAdd'])->name('attendance.add');
    Route::post('attendanceSearch', [AttendanceController::class, 'getAttendance']);



    Route::post('productStore', [CounterBookingController::class, 'productStore']);
    Route::put('productUpdate/{id}', [CounterBookingController::class, 'productUpdate']);
    Route::get('productEdit/{id}', [CounterBookingController::class, 'productEdit']);
    Route::get('productShow', [CounterBookingController::class, 'productShow']);
    Route::get('getMaterialProduct/{materialId}', [CounterBookingController::class, 'materialProductId']);

    Route::post('entryMaterialStore', [CounterBookingController::class, 'entryMaterialStore']);
    Route::post('entryMaterialDamageStore', [CounterBookingController::class, 'entryMaterialDamage']);
    Route::get('getDataMaterialEntry/{id}/{studioA}', [CounterBookingController::class, 'getDataMaterialEntry'])->name('api.counterBooking.getDataMaterialEntry');

    Route::post('counterBookingStore', [CounterBookingController::class, 'counterBookingStore']);
    Route::get('/check-customer/{phone}', [CounterBookingController::class, 'checkCustomer']);
    Route::get('/material-report', [CounterBookingController::class, 'reportFilter']);
    Route::post('counterCustomerPayment', [CounterBookingController::class, 'counterCustomerPayment']);
    Route::post('counterBookingDelivered', [CounterBookingController::class, 'updateDeliveredStatus']);
    //counter booking ENDDDDDDDDDDDD

    // Dashboard Section
    Route::get('getTotalCollectionOfDashboard', [DashboardController::class, 'getTotalCollection']);
    Route::get('getCrewTypeOfDashboard', [DashboardController::class, 'getCrewType']);
    Route::get('getceremonyWiseBookingOfDashboard', [DashboardController::class, 'getCeremonyWiseBooking']);


    Route::get('/dashboard', [DashboardController::class, 'apiIndex']);
    Route::get('/dashboard/crew', [DashboardController::class, 'apiIndex']);
    Route::get('/dashboard/editor', [DashboardController::class, 'apiIndex']);
    Route::get('/dashboard/both', [DashboardController::class, 'apiIndex']);
    Route::get('/dashboard/customer', [DashboardController::class, 'apiIndex']);



    // Customer Section
    Route::apiResource('customers', CustomerController::class);
    Route::get('customersData/last-inserted-id', [CustomerController::class, 'getLastInsertedCustomerId']);
    Route::get('customers-data/getNonDeletedCustomers', [CustomerController::class, 'getNonDeletedCustomers']);
    Route::get('customer-event-list/{customer_id}', [CustomerEventListController::class, 'eventList']);

    // Crew Section
    Route::apiResource('crews', CrewController::class);
    Route::apiResource('crewCeremonyServicesData', CrewCeremonyServiceChargesController::class);
    Route::get('crewServiceCharges/{id}', [CrewCeremonyServiceChargesController::class, 'crewServiceCharges']);
    Route::get('crew-event-ceremony-details/{tblEventId}/{crewId}', [EventCeremonyController::class, 'getEventCeremonyDetails']);
    Route::get('crewsData/last-inserted-id', [CrewController::class, 'getLastInsertedCrewId']);
    Route::get('crews/getData', [CrewController::class, 'getNonDeletedCrews']);
    Route::apiResource('crew-skills', CrewSkillsController::class);


    // Enquiry section
    Route::apiResource('enquiries', EnquiryController::class);
    Route::get('enquiriesData/last-inserted-id', [EnquiryController::class, 'getLastInsertedEnquiryId']);
    Route::get('enquiries/get-customer-details/{id}', [EnquiryController::class, 'getCustomerDetails']);
    Route::get('getTodayEnquiriesData', [EnquiryController::class, 'todayFollowUpdata']);
    Route::get('getCompanyLogo', [EnquiryController::class, 'getCompanyLogo']);



    // Event Section
    Route::apiResource('events', EventController::class);
    // Route::get('events/getData', [EventController::class, 'getNonDeletedEvents']);

    // Source Enquiry Section 
    Route::apiResource('source_enquiry', SourceEnquiryController::class);
    Route::get('source_enquiry/getData', [SourceEnquiryController::class, 'getNonDeletedSourceEnquiry']);


    // Lead Section
    Route::get('leadsData/getLastLeadId', [LeadController::class, 'getLastLeadId']);
    Route::apiResource('leads', LeadController::class);
    Route::get('leadsData/last-inserted-id', [LeadController::class, 'getLastInsertedLeadId']);
    Route::get('/leadsData/getLeadDetails/{id}', [LeadController::class, 'getLeadDetails']);

    // Quotation Section 
    Route::apiResource('quotationsData', QuotationController::class);
    Route::get('getCeremony-CalendarData', [CeremonyCalendarController::class, 'index']);
    Route::get('getQuotationData', [QuotationController::class, 'getQuotationData']);
    Route::get('getQuotationDataReport/{id}', [QuotationController::class, 'getQuotationDataReport']);
    Route::get('getQuotationServiceDetails/{id}', [QuotationController::class, 'getQuotationServiceDetails']);
    Route::get('get-quotation-format/{id}', [QuotationController::class, 'getFormat']);
    Route::get('getQuotationCompanyAddress', [QuotationController::class, 'getQuotationCompanyAddress']);
    Route::get('quotation/last-inserted-id', [QuotationController::class, 'getLastInsertedquotationId']);



    Route::post('quotationFormat', [QuotationController::class, 'quotationFormat']);
    Route::put('quotationFormatUpdate/{id}', [QuotationController::class, 'quotationFormatUpdate']);
    Route::get('quotationFormatGetData', [QuotationController::class, 'quotationFormatGetData']);
    Route::get('getOneQuotationFormat/{id}', [QuotationController::class, 'getOneQuotationFormat']);
    Route::get('by-enquiry-id/{enquiryId}', [QuotationController::class, 'getQuotationByEnquiryId']);


    // Ceremony Section
    Route::get('ceremonies/getCeremonyByEventId/{eventId}', [CeremonyController::class, 'getCeremonyByEventId'])->name('ceremonies.getCeremonyEvent');
    Route::get('ceremonies/getData', [CeremonyController::class, 'getNonDeletedCeremonies']);
    Route::get('ceremoniesData/last-inserted-id', [CeremonyController::class, 'getLastInsertedCeremonyId']);
    Route::apiResource('ceremonies', CeremonyController::class);

    Route::get('bookingReceiptData', [EventCeremonyController::class, 'bookingReceiptReport']);

    Route::get('bookingReceiptData/get-event-details/{id}', [EventCeremonyController::class, 'bookingReceiptReportForInvoice']);


    Route::apiResource('event-ceremony', EventCeremonyController::class);
    Route::delete('/event-ceremony/delete-ceremony/{id}/{ceremony_name}', [EventCeremonyController::class, 'deleteCeremony']);

    Route::get('event-ceremony/getData', [EventCeremonyController::class, 'getNonDeletedEventCeremony']);

    Route::get('event-ceremonyRef/quotationReference', [EventCeremonyController::class, 'quotationReport']);

    Route::get('event-ceremonyData/get-event-details/{id}', [EventCeremonyController::class, 'getEventDetails']);

    Route::post('event-ceremonyData/check-crew-availability', [EventCeremonyController::class, 'checkCrewAvailability']);

    Route::post('event-ceremonyData/check-camera-availability', [EventCeremonyController::class, 'checkCameraAvailability']);

    Route::get('event-ceremony/{eventId}/{ceremonyId}', [EventCeremonyController::class, 'showByEventAndCeremony']);

    Route::get('event-ceremonyData/last-inserted-id', [EventCeremonyController::class, 'getLastInsertedEventId']);


    // Remark Section
    Route::get('getRemarks/{enqId}', [RemarkController::class, 'getRemarksByEnquiry']);
    Route::post('addEnqRemarks/{enqId}', [RemarkController::class, 'storeEnqRemarkDetails']);


    Route::apiResource('editors', EditorController::class);
    Route::apiResource('albumtypes', AlbumTypeController::class);
    Route::apiResource('cameratypes', CameraTypeController::class);
    Route::apiResource('mediaprints', MediaPrintController::class);
    Route::apiResource('covertypes', CoverTypeController::class);
    Route::apiResource('services', ServiceController::class);
    Route::apiResource('asset-masters', AssetMasterController::class);
    Route::apiResource('asset-categories', AssetCategoryController::class);
    Route::apiResource('asset-types', AssetTypeController::class);
    Route::get('asset-masters/getData', [AssetMasterController::class, 'getNonDeletedAssetMasters']);
    Route::apiResource('asset-returns', App\Http\Controllers\API\AssetReturnController::class);

    // Service Lab
    Route::apiResource('serviceLab', ServiceLabController::class);

    // Route::apiResource('photoprint_size', PhotoPrintSizeController::class);

    Route::apiResource('editor-order-booking', EditingOrderBookingController::class);
    Route::get('getEditorName', [EditingOrderBookingController::class, 'getEditorData']);
    Route::get('add-more-order/getOrderDetails/{id}', [EditingOrderBookingController::class, 'getOrderDetailsByOrderID']);
    Route::apiResource('add-more-orders', AddMoreEditingOrderController::class);
    Route::get('editor-order-booking/{orderId}/{fileId}', [EditingOrderBookingController::class, 'showByOrderIdAndFileDetailsId']);

    Route::get('lab-booking-report', [EditingOrderBookingController::class, 'labBookingReport']);
    Route::post('update-delivery-status', [EditingOrderBookingController::class, 'updateDeliveryStatus']);

    Route::apiResource('counter-booking-entrydetails', CounterBookingEntryDetailsController::class);
    Route::apiResource('add-crew-booking', AddCrewBookingController::class);


    // Editing Package Section in Api 
    Route::apiResource('editing-packages', EditingPackageController::class);
    // Route::apiResource('editing-package-details', EditingPackageDetailController::class);



    Route::put('add-crew-booking/update-ceremony/{event_id}/{ceremony_no}', [AddCrewBookingController::class, 'updateCeremony']);
    Route::get('add-crew-booking/show-ceremony/{id}/{event_id}', [AddCrewBookingController::class, 'showCeremony']);

    Route::get('editorsData/last-inserted-id', [EditorController::class, 'getLastInsertedEditorId']);

    // for admin access show only deleted_at data 

    Route::get('editors/getData', [EditorController::class, 'getNonDeletedEditors']);
    Route::get('albumtypes/getData', [AlbumTypeController::class, 'getNonDeletedAlbumTypes']);
    Route::get('cameratypes/getData', [CameraTypeController::class, 'getNonDeletedCameraTypes']);
    Route::get('covertypes/getData', [CoverTypeController::class, 'getNonDeletedCoverTypes']);
    Route::get('mediaprints/getData', [MediaPrintController::class, 'getNonDeletedMediaPrints']);
    Route::get('photoprint_size/getData', [PhotoPrintSizeController::class, 'getNonDeletedPhotoPrintSize']);
    Route::get('services/getData', [ServiceController::class, 'getNonDeletedServices']);

    Route::get('/invoicesData/next', [InvoiceController::class, 'getNextInvoiceNumber']);
    Route::apiResource('/invoices', InvoiceController::class);
    Route::get('/invoices_service/{id}', [InvoiceController::class, 'invoices_service']);
    Route::get('/invoices_format/{id}', [InvoiceController::class, 'invoices_format']);



    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    //crewAccount
    Route::apiResource('crewaccount', CrewAccountController::class);
    Route::get('crews-account-list/{crew_id}', [CrewAccountController::class, 'index']);
    Route::get('ceremony_details_show/{id}', [CrewAccountController::class, 'ceremony_details_show']);


    Route::put('crewAccountUpdate/{id}', [CrewAccountController::class, 'crewAccountUpdate']);
    Route::get('crews-account-edit/{id}', [CrewAccountController::class, 'crew_edit']);
    Route::get('crewAccountEventId/{id}', [CrewAccountController::class, 'crewAccountEventId']);

    //customerAccount
    Route::apiResource('customer-account', CustomerAccountController::class);
    Route::get('event-payment-details/{id}', [CustomerAccountController::class, 'event_payment_details']);
    Route::get('event-ceremony-details/{id}', [CustomerAccountController::class, 'event_details_ceremony']);
    Route::get('editor-details-for-crew', [CustomerAccountController::class, 'editor_details_for_crew']);
    Route::get('services_details_regarding_ceremony/{tblEventId}/{event_id}/{ceremony_id}', [CustomerAccountController::class, 'services_details_regarding_ceremony']);
    Route::get('crews_details_regarding_services/{tblEventId}/{event_id}/{ceremony_id}/{service_id}', [CustomerAccountController::class, 'crews_details_regarding_services']);


    // Expense Section
    Route::post('expenseIncome', [ExpenseIncomeController::class, 'expenseIncome']);
    Route::apiResource('expenseGetData', ExpenseIncomeController::class);
    Route::put('expenseUpdate/{id}', [ExpenseIncomeController::class, 'expenseUpdate']);
    Route::get('expenseShow/{id}', [ExpenseIncomeController::class, 'show']);
    Route::get('eventName/{user_id}', [ExpenseIncomeController::class, 'eventName']);
    // +++++++++++++++++++++++++++++++++++++++++++++++++++++++++++
    Route::apiResource('post-production', PostProductionController::class);
    Route::post('post-production-delivered/{id}', [PostProductionController::class, 'updateDeliveredStatus']);
    Route::get('post-production-show/{id}', [PostProductionController::class, 'showEditorbyId']);
    Route::get('post-production-show-view', [PostProductionController::class, 'view_show']);
});
