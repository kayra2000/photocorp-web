<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\Request;
use App\Models\Quotation;
use App\Models\QuotationFormat;
use App\Models\QuotationFormatLogs;
use App\Models\QuotationServiceLogs;
use App\Models\QuotationLogs;
use App\Models\QuotationService;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;



class QuotationController extends Controller
{
    public function __construct()
    {
        $this->middleware('jwt.verify');
    }

    /**
     * Display a listing of the resource.
     */


    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $enquiries = Enquiry::with('lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat')->where('company_id', $company_id)
            ->where('status', 1)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($enquiries, 200);
    }

    public function getQuotationCompanyAddress(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $companyAddresses = DB::table('company_business_address')
            ->where('companyId', $company_id)
            ->whereNull('deleted_at')
            ->get();
        if ($companyAddresses->isEmpty()) {
            return response()->json(['message' => 'No company addresses found'], 404);
        }
        return response()->json($companyAddresses, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
    {
        // ✅ Base Validation
        $request->validate([
            'quotation_type' => 'required|in:Event,Ceremony,Package',
            // File validation
            'pre_pro_image' => 'nullable',
            'post_pro_images' => 'nullable',
        ]);


        // ✅ Conditional Validation
        if ($request->quotation_type === 'Event' || $request->package_type === 'Event') {
            $request->validate([
                'ceremony_name' => 'nullable|array',
                'ceremony_name.*' => 'nullable|integer',
                'services' => 'required|array',
                'services.*' => 'required|integer',
                'qty' => 'required|array',
                'qty.*' => 'nullable|numeric|min:1',

            ]);
        } else if ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony') {
            $request->validate([
                'ceremony_name' => 'nullable|array',
                'ceremony_name.*' => 'nullable|integer',
                'services' => 'required|array',
                'services.*' => 'required|integer',
                'qty' => 'required|array',
                'qty.*' => 'required|numeric|min:1',
                'price' => 'required|array',
                'price.*' => 'required|numeric|min:0',
            ]);
        }


        // ✅ Handle File Uploads FIRST
        $preProImage = null;
        $postProImage = null;

        // Handle Pre Pro Image (Base64 or File)
        if ($request->has('pre_pro_image') && is_string($request->pre_pro_image) && preg_match('/^data:image\/(\w+);base64,/', $request->pre_pro_image)) {
            $image_parts = explode(";base64,", $request->pre_pro_image);
            $image_base64 = base64_decode($image_parts[1]);
            $fileName = 'quotation_pre_' . time() . '_' . uniqid() . '.jpg';
            Storage::disk('public')->put('quotations/pre_pro/' . $fileName, $image_base64);
            $preProImage = 'quotations/pre_pro/' . $fileName;
        } else if ($request->hasFile('pre_pro_image')) {
            $preProImage = $request->file('pre_pro_image')
                ->store('quotations/pre_pro', 'public');
        }

        // Check if file comes from 'pre_pro_image_file' (from your frontend)
        if ($request->hasFile('pre_pro_image_file')) {
            $preProImage = $request->file('pre_pro_image_file')
                ->store('quotations/pre_pro', 'public');
        }

        // Handle Post Pro Image (Base64 or File)
        if ($request->has('post_pro_images') && is_string($request->post_pro_images) && preg_match('/^data:image\/(\w+);base64,/', $request->post_pro_images)) {
            $image_parts = explode(";base64,", $request->post_pro_images);
            $image_base64 = base64_decode($image_parts[1]);
            $fileName = 'quotation_post_' . time() . '_' . uniqid() . '.jpg';
            Storage::disk('public')->put('quotations/post_pro/' . $fileName, $image_base64);
            $postProImage = 'quotations/post_pro/' . $fileName;
        } else if ($request->hasFile('post_pro_images')) {
            $postProImage = $request->file('post_pro_images')
                ->store('quotations/post_pro', 'public');
        }

        // Check if file comes from 'post_pro_images_file' (from your frontend)
        if ($request->hasFile('post_pro_images_file')) {
            $postProImage = $request->file('post_pro_images_file')
                ->store('quotations/post_pro', 'public');
        }

        // If no file uploaded but we have existing file path from hidden input
        if (empty($preProImage) && $request->has('pre_pro_image') && is_string($request->pre_pro_image) && !preg_match('/^data:image\/(\w+);base64,/', $request->pre_pro_image)) {
            $preProImage = $request->pre_pro_image;
        }

        if (empty($postProImage) && $request->has('post_pro_images') && is_string($request->post_pro_images) && !preg_match('/^data:image\/(\w+);base64,/', $request->post_pro_images)) {
            $postProImage = $request->post_pro_images;
        }



        // ✅ Create Quotation
        $quotation = Quotation::create([
            'q_id' => $request->q_id,
            'com_business_address_id' => $request->com_business_address_id,
            'company_id' => $request->company_id,
            'enquiry_id' => $request->enquiry_id,
            'customer_id' => $request->customer_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'quotation_type' => $request->quotation_type,
            'event_name' => $request->event_name,
            'package_name'  => $request->package_name,
            'charges'       => $request->charges,
            'title'       => $request->title,
            'quotation_valid_date' => $request->quotation_valid_date,
            'function_end_date' => $request->function_end_date,
            'function_start_date' => $request->function_start_date,
            'footer_text'       => $request->footer_text,
            'header_text'       => $request->header_text,
            'grand_total'   => $request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony' ? $request->grand_total : null,


            // ✅ Include file paths in creation
            'pre_pro_image' => $preProImage,
            'post_pro_images' => $postProImage,


            // post production details. 
            'album_type' => $request->album_type,
            'no_of_albums'  => $request->no_of_albums,
            'no_of_sheets' => $request->no_of_sheets,
            'photo_print_no' => $request->photo_print_no,
            'media_print' => $request->media_print,
            'no_of_photos' => $request->no_of_photos,
            'post_production_remarks' => $request->post_production_remarks,
            'cover_type' => $request->cover_type,
            'photo_print_size' => $request->photo_print_size,
            'created_by' => Auth::user()->id,
            'highlight' => $request->highlight,
            'teaser' => $request->teaser,
            'full_movie' => $request->full_movie,
            'reel' => $request->reel,
            'e_invitation_card' => $request->e_invitation_card,
            'pen_drive' => $request->pen_drive,

        ]);

        // ✅ Store Services
        if (!empty($request->services)) {
            foreach ($request->services as $index => $service) {

                if (!empty($request->ceremony_name[$index])) {
                    $ceremonyName =  $request->ceremony_name[$index];
                }

                $qty = $request->qty[$index] ?? null;
                if ($qty === null || $qty === '') {
                    continue;
                }

                $data = [
                    'quotation_id'    => $quotation->id,
                    'company_id'    => $request->company_id,
                    'quotation_type'  => $request->quotation_type,
                    'ceremony_name' => $ceremonyName,
                    'services'      => $service,
                    'remarks' => $request->remarks,
                    'qty'           => $qty,
                    'price'         => $request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony' ? ($request->price[$index] ?? 0) : null,
                    'total'         => $request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony' ? ($request->total[$index] ?? 0) : null,
                    'created_by' =>  Auth::user()->id,
                ];

                QuotationService::create($data);
            }
        }
        return response()->json([
            'message' => 'Quotations saved successfully',
            'data' => $data
        ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $quotation = Quotation::where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();
        if (!$quotation) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }
        return response()->json($quotation, 200);
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
       $request->validate([
        'quotation_type' => 'required|in:Event,Ceremony,Package',
        // File validation - accept both naming conventions
        'pre_pro_image' => 'nullable',
        'pre_pro_image_file' => 'nullable',
        'post_pro_images' => 'nullable',
        'post_pro_images_file' => 'nullable',
    ]);

        // Handle ceremony data validation differently
        if ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony') {
            if ($request->has('ceremony_data')) {
                $ceremonyData = json_decode($request->ceremony_data, true);

                if (!$ceremonyData || !is_array($ceremonyData)) {
                    return response()->json(['errors' => ['ceremony_data' => ['Invalid ceremony data format']]], 422);
                }

                foreach ($ceremonyData as $ceremonyIndex => $ceremony) {
                    if (!isset($ceremony['ceremony_id']) || empty($ceremony['ceremony_id'])) {
                        return response()->json(['errors' => ['ceremony_data' => ["Ceremony #{$ceremonyIndex}: Ceremony is required"]]], 422);
                    }

                    if (!isset($ceremony['services']) || !is_array($ceremony['services']) || empty($ceremony['services'])) {
                        return response()->json(['errors' => ['ceremony_data' => ["Ceremony #{$ceremonyIndex}: At least one service is required"]]], 422);
                    }

                    foreach ($ceremony['services'] as $serviceIndex => $service) {
                        if (!isset($service['service_id']) || empty($service['service_id'])) {
                            return response()->json(['errors' => ['ceremony_data' => ["Ceremony #{$ceremonyIndex}, Service #{$serviceIndex}: Service is required"]]], 422);
                        }
                        if (!isset($service['price']) || $service['price'] <= 0) {
                            return response()->json(['errors' => ['ceremony_data' => ["Ceremony #{$ceremonyIndex}, Service #{$serviceIndex}: Price is required and must be greater than 0"]]], 422);
                        }
                        if (!isset($service['qty']) || $service['qty'] <= 0) {
                            return response()->json(['errors' => ['ceremony_data' => ["Ceremony #{$ceremonyIndex}, Service #{$serviceIndex}: Quantity is required and must be greater than 0"]]], 422);
                        }
                    }
                }
            } else {
                $request->validate([
                    'ceremony_name' => 'nullable|array',
                    'ceremony_name.*' => 'nullable|integer',
                    'services' => 'required|array',
                    'services.*' => 'required|integer',
                    'qty' => 'required|array',
                    'qty.*' => 'required|numeric|min:1',
                    'price' => 'required|array',
                    'price.*' => 'required|numeric|min:0',
                ]);
            }
        } else if ($request->quotation_type === 'Event' || $request->package_type === 'Event') {
            $request->validate([
                'ceremony_name' => 'nullable|array',
                'ceremony_name.*' => 'nullable|integer',
                'services' => 'required|array',
                'services.*' => 'required|integer',
                'qty' => 'required|array',
                'qty.*' => 'required|numeric|min:1',
            ]);
        }

        // --- 1. Find existing quotation
        $quotation = Quotation::findOrFail($id);

        $logData = $quotation->toArray();
        $logData['tbl_quotation_id'] = $quotation->id;
        $logData['updated_at'] = now();
        $logData['created_at'] = now();

        QuotationLogs::create($logData);

      // ========== REPLACE THIS ENTIRE SECTION ==========
    // === Handle File Uploads (Pre & Post Image) ===
    $updateData = [];

    // Handle Pre Production Image - Check both possible file input names
    $preImageFile = $request->file('pre_pro_image_file') ?? $request->file('pre_pro_image');

    // Check for base64
    if ($request->has('pre_pro_image') && is_string($request->pre_pro_image) && preg_match('/^data:image\/(\w+);base64,/', $request->pre_pro_image)) {
        if ($quotation->pre_pro_image) {
            Storage::disk('public')->delete($quotation->pre_pro_image);
        }
        $image_parts = explode(";base64,", $request->pre_pro_image);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'quotation_pre_' . time() . '_' . uniqid() . '.jpg';
        Storage::disk('public')->put('quotations/pre_pro/' . $fileName, $image_base64);
        $updateData['pre_pro_image'] = 'quotations/pre_pro/' . $fileName;
    } else if ($preImageFile) {
        // Delete old file if exists
        if ($quotation->pre_pro_image) {
            Storage::disk('public')->delete($quotation->pre_pro_image);
        }
        $updateData['pre_pro_image'] = $preImageFile->store('quotations/pre_pro', 'public');
    }
    // If no new file uploaded but we have existing file path from hidden input
    else if ($request->has('pre_pro_image') && !empty($request->pre_pro_image) && !$request->hasFile('pre_pro_image') && !$request->hasFile('pre_pro_image_file')) {
        // Check if it's a string path (existing file) not a temporary file and not base64
        if (is_string($request->pre_pro_image) && strpos($request->pre_pro_image, 'quotations/') !== false && !preg_match('/^data:image\/(\w+);base64,/', $request->pre_pro_image)) {
            $updateData['pre_pro_image'] = $request->pre_pro_image;
        }
    }
    // If explicitly want to remove the image
    else if ($request->has('remove_pre_pro_image') && $request->remove_pre_pro_image == true) {
        if ($quotation->pre_pro_image) {
            Storage::disk('public')->delete($quotation->pre_pro_image);
        }
        $updateData['pre_pro_image'] = null;
    }

    // Handle Post Production Image - Check both possible file input names
    $postImageFile = $request->file('post_pro_images_file') ?? $request->file('post_pro_images');

    // Check for base64
    if ($request->has('post_pro_images') && is_string($request->post_pro_images) && preg_match('/^data:image\/(\w+);base64,/', $request->post_pro_images)) {
        if ($quotation->post_pro_images) {
            Storage::disk('public')->delete($quotation->post_pro_images);
        }
        $image_parts = explode(";base64,", $request->post_pro_images);
        $image_base64 = base64_decode($image_parts[1]);
        $fileName = 'quotation_post_' . time() . '_' . uniqid() . '.jpg';
        Storage::disk('public')->put('quotations/post_pro/' . $fileName, $image_base64);
        $updateData['post_pro_images'] = 'quotations/post_pro/' . $fileName;
    } else if ($postImageFile) {
        // Delete old file if exists
        if ($quotation->post_pro_images) {
            Storage::disk('public')->delete($quotation->post_pro_images);
        }
        $updateData['post_pro_images'] = $postImageFile->store('quotations/post_pro', 'public');
    }
    // If no new file uploaded but we have existing file path from hidden input
    else if ($request->has('post_pro_images') && !empty($request->post_pro_images) && !$request->hasFile('post_pro_images') && !$request->hasFile('post_pro_images_file')) {
        // Check if it's a string path (existing file) not a temporary file and not base64
        if (is_string($request->post_pro_images) && strpos($request->post_pro_images, 'quotations/') !== false && !preg_match('/^data:image\/(\w+);base64,/', $request->post_pro_images)) {
            $updateData['post_pro_images'] = $request->post_pro_images;
        }
    }
    // If explicitly want to remove the image
    else if ($request->has('remove_post_pro_image') && $request->remove_post_pro_image == true) {
        if ($quotation->post_pro_images) {
            Storage::disk('public')->delete($quotation->post_pro_images);
        }
        $updateData['post_pro_images'] = null;
    }
    // ========== END OF REPLACED SECTION ==========


       // --- 2. Update quotation with all data
    $quotation->update(array_merge([
            'q_id' => $request->q_id,
            'com_business_address_id' => $request->com_business_address_id,
            'company_id' => $request->company_id,
            'enquiry_id' => $request->enquiry_id,
            'customer_id' => $request->customer_id,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'quotation_type' => $request->quotation_type,
            'event_name' => $request->event_name,
            'package_name' => $request->package_name,
            'charges' => $request->charges,
            'title' => $request->title,
            'quotation_valid_date' => $request->quotation_valid_date,
            'function_end_date' => $request->function_end_date,
            'function_start_date' => $request->function_start_date,
            'footer_text' => $request->footer_text,
            'header_text' => $request->header_text,
            'grand_total' => in_array($request->quotation_type, ['Ceremony', 'Package']) && $request->package_type === 'Ceremony'
                ? $request->grand_total : null,
            'album_type' => $request->album_type,
            'no_of_albums' => $request->no_of_albums,
            'no_of_sheets' => $request->no_of_sheets,
            'photo_print_no' => $request->photo_print_no,
            'media_print' => $request->media_print,
            'no_of_photos' => $request->no_of_photos,
            'post_production_remarks' => $request->post_production_remarks,
            'cover_type' => $request->cover_type,
            'photo_print_size' => $request->photo_print_size,
            'highlight' => $request->highlight,
            'teaser' => $request->teaser,
            'full_movie' => $request->full_movie,
            'reel' => $request->reel,
            'e_invitation_card' => $request->e_invitation_card,
            'pen_drive' => $request->pen_drive,
            'updated_by' => Auth::user()->id,
        ], $updateData));

   
        // --- 3. Log old services
        $quotationServices = QuotationService::where('quotation_id', $quotation->id)->get();

        foreach ($quotationServices as $service) {
            $logDataService = $service->toArray();
            $logDataService['tbl_quotation_services_id'] = $service->id;
            $logDataService['updated_at'] = now();
            $logDataService['created_at'] = now();

            QuotationServiceLogs::create($logDataService);
        }

        // --- 4. Update or create services
        if ($request->has('ceremony_data') && ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony')) {
            // Handle structured ceremony data
            $ceremonyData = json_decode($request->ceremony_data, true);
            $existingServices = QuotationService::where('quotation_id', $quotation->id)
                ->get()
                ->keyBy(function ($service) {
                    return $service->ceremony_name . '-' . $service->services; // Unique key: ceremony_id-service_id
                });

            $newServiceKeys = [];

            foreach ($ceremonyData as $ceremony) {
                foreach ($ceremony['services'] as $service) {
                    $serviceKey = $ceremony['ceremony_id'] . '-' . $service['service_id'];

                    // Check if the service already exists
                    if ($existingServices->has($serviceKey)) {
                        // Update existing service
                        $existingService = $existingServices[$serviceKey];
                        $existingService->update([
                            'qty' => $service['qty'],
                            'price' => $service['price'],
                            'total' => $service['total'],
                            'remarks' => $request->remarks,
                            'updated_by' => Auth::user()->id,
                        ]);
                    } else {
                        // Create new service
                        QuotationService::create([
                            'quotation_id' => $quotation->id,
                            'company_id' => $request->company_id,
                            'quotation_type' => $request->quotation_type,
                            'ceremony_name' => $ceremony['ceremony_id'],
                            'services' => $service['service_id'],
                            'remarks' => $request->remarks,
                            'qty' => $service['qty'],
                            'price' => $service['price'],
                            'total' => $service['total'],
                            'created_by' => Auth::user()->id,
                        ]);
                    }

                    $newServiceKeys[] = $serviceKey;
                }
            }

            // Optionally, delete services that are no longer in the request
            $existingServices->each(function ($service, $key) use ($newServiceKeys, $quotation) {
                if (!in_array($key, $newServiceKeys)) {
                    $service->delete();
                }
            });
        } else {
            // Handle regular array format (Event type or old format)
            $existingServices = QuotationService::where('quotation_id', $quotation->id)
                ->get()
                ->keyBy(function ($service) {
                    return ($service->ceremony_name ?? 'null') . '-' . $service->services; // Unique key: ceremony_name-service_id
                });

            $newServiceKeys = [];

            foreach ($request->services as $index => $service) {
                $ceremonyName = !empty($request->ceremony_name[$index]) ? $request->ceremony_name[$index] : null;
                $serviceKey = ($ceremonyName ?? 'null') . '-' . $service;

                // Check if the service already exists
                if ($existingServices->has($serviceKey)) {
                    // Update existing service
                    $existingService = $existingServices[$serviceKey];
                    $existingService->update([
                        'qty' => $request->qty[$index] ?? 1,
                        'price' => ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony') ? ($request->price[$index] ?? 0) : null,
                        'total' => ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony') ? ($request->total[$index] ?? 0) : null,
                        'remarks' => $request->remarks,
                        'updated_by' => Auth::user()->id,
                    ]);
                } else {
                    // Create new service
                    QuotationService::create([
                        'quotation_id' => $quotation->id,
                        'company_id' => $request->company_id,
                        'quotation_type' => $request->quotation_type,
                        'ceremony_name' => $ceremonyName,
                        'services' => $service,
                        'remarks' => $request->remarks,
                        'qty' => $request->qty[$index] ?? 1,
                        'price' => ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony') ? ($request->price[$index] ?? 0) : null,
                        'total' => ($request->quotation_type === 'Ceremony' || $request->package_type === 'Ceremony') ? ($request->total[$index] ?? 0) : null,
                        'created_by' => Auth::user()->id,
                    ]);
                }

                $newServiceKeys[] = $serviceKey;
            }

            // Optionally, delete services that are no longer in the request
            $existingServices->each(function ($service, $key) use ($newServiceKeys, $quotation) {
                if (!in_array($key, $newServiceKeys)) {
                    $service->delete();
                }
            });
        }

        return response()->json(['message' => 'Quotation updated successfully', 'data' => $quotation], 200);
    }


    public function destroy($id)
    {
        $quotation = Quotation::find($id);
        if (!$quotation) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }

        $quotation->status = 2;
        $quotation->deleted_by = Auth::user()->id;
        $quotation->save();

        $quotation->delete();

        return response()->json(['message' => 'Quotation marked as inactive and deleted successfully'], 200);
    }

    public function getQuotationData(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $quotation = Quotation::with('event')->where('company_id', $company_id)->orderBy('id', 'DESC')
            ->get();

        return response()->json($quotation, 200);
    }



    public function getQuotationDataReport(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $quotation = Quotation::with([
            'eventName',
            'getQuotationCeremony.ceremony',
            'getQuotationCeremony.servicesData',
            'customer',
            'getUserName',
            'studio',
            'albumType',
            'mediaPrintName',
            'coverTypeName',
            'photoPrintSizeName',
        ])->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();
        if (!$quotation) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }

        return response()->json($quotation, 200);
    }

    public function getQuotationServiceDetails(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $quotation_services = DB::table('quotation_services as q')
            ->leftJoin('master_ceremonies as cn', 'q.ceremony_name', '=', 'cn.id')
            ->leftJoin('master_services as s', 'q.services', '=', 's.id')
            ->where('q.quotation_id', $id)
            ->where('q.status', 1)
            ->where('q.company_id', $company_id)
            ->orderBy('q.quotation_id', 'asc')
            ->select(
                'q.*',
                'cn.name as ceremonyName',
                's.name as service_name'
            )
            ->get();

        if ($quotation_services->isEmpty()) {
            return response()->json(['message' => 'Quotation not found'], 404);
        }

        return response()->json($quotation_services, 200);
    }


    public function quotationFormat(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_id' => 'required',
            'title' => 'required',
            'header_text' => 'required',
            'footer_text' => 'required',
            'pre_pro_image' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'post_pro_images' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Check for duplicate file names
        if ($request->hasFile('pre_pro_image') && $request->hasFile('post_pro_images')) {
            $preFileName = $request->file('pre_pro_image')->getClientOriginalName();
            $postFileName = $request->file('post_pro_images')->getClientOriginalName();
            if ($preFileName === $postFileName) {
                return response()->json([
                    'status' => false,
                    'errors' => ['pre_pro_image' => 'Pre and Post Production images cannot be the same file.']
                ], 422);
            }
        }

        // Handle file uploads
        $preProImagePath = null;
        if ($request->hasFile('pre_pro_image')) {
            $preProImagePath = $request->file('pre_pro_image')->store('quotationTemplateImages', 'public');
        }

        $postProImagePath = null;
        if ($request->hasFile('post_pro_images')) {
            $postProImagePath = $request->file('post_pro_images')->store('quotationTemplateImages', 'public');
        }

        $quotationFormat = QuotationFormat::create([
            'company_id' => $request->company_id,
            'title' => $request->title,
            'header_text' => $request->header_text,
            'footer_text' => $request->footer_text,
            'pre_pro_image' => $preProImagePath,
            'post_pro_images' => $postProImagePath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data inserted successfully',
            'data' => $quotationFormat
        ], 201);
    }

    public function quotationFormatUpdate(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $quotation = QuotationFormat::where('id', $id)
            ->where('company_id', $company_id)
            ->first();

        if (!$quotation) {
            return response()->json(['message' => 'Quotation format not found'], 404);
        }

        // Log current state
        $logData = $quotation->toArray();
        $logData['tbl_qfId'] = $quotation->id;
        $logData['created_at'] = now();
        $logData['updated_at'] = now();
        QuotationFormatLogs::create($logData);

        // Validate input using Validator::make
        $validator = Validator::make($request->all(), [
            'company_id' => 'required',
            'title' => 'required|string|max:255',
            'header_text' => 'required|string',
            'footer_text' => 'required|string',
            'pre_pro_image' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
            'post_pro_images' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Handle file uploads
        if ($request->hasFile('pre_pro_image')) {
            if ($quotation->pre_pro_image && Storage::disk('public')->exists($quotation->pre_pro_image)) {
                Storage::disk('public')->delete($quotation->pre_pro_image);
            }
            $quotation->pre_pro_image = $request->file('pre_pro_image')->store('quotationTemplateImages', 'public');
        }

        if ($request->hasFile('post_pro_images')) {
            if ($quotation->post_pro_images && Storage::disk('public')->exists($quotation->post_pro_images)) {
                Storage::disk('public')->delete($quotation->post_pro_images);
            }
            $quotation->post_pro_images = $request->file('post_pro_images')->store('quotationTemplateImages', 'public');
        }

        // Update quotation
        $quotation->update([
            'company_id' => $request->company_id,
            'title' => $request->title,
            'header_text' => $request->header_text,
            'footer_text' => $request->footer_text,
            'pre_pro_image' => $quotation->pre_pro_image,
            'post_pro_images' => $quotation->post_pro_images,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Quotation format updated successfully',
            'data' => $quotation
        ]);
    }



    public function quotationFormatGetData(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $enquiries = QuotationFormat::where('status', 1)->where('company_id', $company_id)
            ->orderBy('id', 'DESC')
            ->get();

        return response()->json($enquiries, 200);
    }

    public function getOneQuotationFormat(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $quotationFormat = QuotationFormat::where('id', $id)->where('company_id', $company_id)
            ->where('status', 1)
            ->first();
        if (!$quotationFormat) {
            return response()->json(['message' => 'Quotation format not found'], 404);
        }

        return response()->json($quotationFormat, 200);
    }

    public function getQuotationByEnquiryId(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $enquiry = Enquiry::with('lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat', 'getEnquiryCeremony.ceremony')
            ->where('id', $id)
            ->where('status', 1)
            ->where('company_id', $company_id)
            ->first();

        if (!$enquiry) {
            return response()->json(['message' => 'Enquiry not found'], 404);
        }

        return response()->json($enquiry, 200);
    }



    public function getFormat(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $format = Quotation::where('company_id', $company_id)
            ->where('title', $id)
            ->first();

        if (!$format) {
            return response()->json([
                'error' => 'Quotation format not found'
            ], 404);
        }

        return response()->json([
            'header' => $format->header_text ?? '',
            'footer' => $format->footer_text ?? ''
        ]);
    }

    public function  getLastInsertedquotationId(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $lastQuotation = Quotation::withTrashed()->where('company_id', $company_id)->latest()->first();

        if (!$lastQuotation) {
            return response()->json(['message' => 'No Customer found'], 404);
        }

        return response()->json(['last_inserted_quotation_id' => $lastQuotation->q_id], 200);
    }
}
