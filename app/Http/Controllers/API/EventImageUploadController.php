<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EventImageUpload;
use App\Models\EventImageDetails;
use App\Models\PostProduction;
use Intervention\Image\ImageManager;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\JpegEncoder;
use Illuminate\Support\Facades\Auth;


class EventImageUploadController extends Controller
{
    protected $imageManager;
    public function __construct()
    {
        // $this->middleware('jwt.verify');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $company_id = $request->header('X-Company-ID');
        $images = EventImageUpload::with(
            'eventImages',
            'eventName',
            'tblEvent',
            'customer',
            'ceremony',
            'eventCeremonyDetails'
        )->where('company_id', $company_id)->orderBy('id', 'DESC')
            ->get();
        return response()->json($images, 200);
       $uploads = EventImageUpload::with('eventImages')->get();
    }

    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|array',
            'image.*' => 'image|mimes:jpg,jpeg,png,gif',
            'company_id' => 'required|integer',
            // 'customer_id' => 'required|integer',
            'event_id' => 'required|integer',
            'ceremony_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 400);
        }

        $postProduction = PostProduction::create([
            'company_id' => $request->company_id,
            'event_id' => $request->event_id,
            'ceremony_id' => $request->ceremony_id,
            'service_id' => $request->service_id,
            'crew_id' => $request->crew_id,
            'upload_date' => $request->upload_date,
            'created_by' => Auth::id() ?? 1,
        ]);



        $eventImgUploadData = EventImageUpload::create([
            'company_id' => $request->company_id,
            'customer_id' => $request->customer_id,
            'event_id' => $request->event_id,
            'ceremony_id' => $request->ceremony_id,
            'service_id' => $request->service_id,
            'crew_id' => $request->crew_id,
            'created_by' =>  Auth::id() ?? 1,
        ]);

        $imagePaths = [];

        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $img) {
                if (is_file($img)) {
                    $this->imageManager = new ImageManager(new Driver());
                    $image = $this->imageManager->read($img)
                        ->resize(800, 600);

                    $quality = 75;
                    $encodedImage = $image->encode(new JpegEncoder(quality: $quality));

                    while (strlen($encodedImage) > 102400 && $quality > 10) {
                        $quality -= 5;
                        $encodedImage = $image->encode(new JpegEncoder(quality: $quality));
                    }

                    $imagePath = 'event_multiple_images/' . time() . '_' . $img->getClientOriginalName();
                    Storage::disk('public')->put($imagePath, $encodedImage);

                    // ✅ Insert a separate row for each image into EventImageDetails
                    EventImageDetails::create([
                        'event_upload_img_id' => $eventImgUploadData->id,
                        'company_id' => $request->company_id,
                        'image' => $imagePath,
                        'created_by' => Auth::id() ?? 1,
                    ]);
                }
            }
        }

        return response()->json([
            'message'          => 'Event images and post production record saved successfully',
            'event_upload_id' => $eventImgUploadData->id,
            'data' => $eventImgUploadData
        ], 200);
    }



    /**
     * Display the specified resource.
     */





    public function show(Request $request, $id)
    {
        $company_id = $request->header('X-Company-ID');
        $imageUpload = EventImageUpload::with([
            'eventImages',
        ])->where('company_id', $company_id)->where('service_id', $id)
            ->first();

        if (!$imageUpload) {
            return response()->json(['message' => 'Image not found'], 404);
        }

        return response()->json([
            'id' => $imageUpload->id,
            'service_id' => $imageUpload->service_id,
            'event_name' => optional($imageUpload->event)->name,
            'ceremony_name' => optional($imageUpload->ceremony)->name,
            'eventImages' => $imageUpload->eventImages,
        ], 200);
    }






    // public function show($id)
    // {
    //     $imageDetails = EventImageUpload::with([
    //         'eventImages'
    //     ])
    //         ->where('id', $id)
    //         ->first();
    //     if (!$imageDetails) {
    //         return response()->json(['error' => 'No image details found'], 404);
    //     }

    //     $imagePaths = $imageDetails->image;
    //     $watermarkedImages = [];

    //     $manager = new ImageManager(new Driver());

    //     foreach ($imagePaths as $path) {
    //         $imagePath = storage_path('app/public/' . trim($path));

    //         if (!file_exists($imagePath)) {
    //             return response()->json(['error' => 'Image not found: ' . $imagePath], 404);
    //         }

    //         $imageInfo = getimagesize($imagePath);
    //         if ($imageInfo === false) {
    //             return response()->json(['error' => 'Invalid image file'], 400);
    //         }

    //         $image = $manager->read($imagePath);

    //         $encodedImage = base64_encode((string) $image->toJpeg());
    //         $watermarkedImages[] = 'data:image/jpeg;base64,' . $encodedImage;
    //     }

    //     return response()->json([
    //         'message' => 'Images retrieved successfully',
    //         'images' => $watermarkedImages
    //     ], 200);
    // }




    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $batch = EventImageUpload::find($id);
        if (! $batch) {
            return response()->json(['message' => 'Upload Image not found'], 404);
        }

        $validator = Validator::make($request->all(), [

            'image' => 'nullable|array',
            'image.*' => 'nullable|image|mimes:jpg,jpeg,png,gif',
        ]);



        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $batch->update([
            'company_id'  => $request->company_id ?? $batch->company_id,
            'customer_id' => $request->customer_id ?? $batch->customer_id,
            'event_id'    => $request->event_id ?? $batch->event_id,
            'ceremony_id' => $request->ceremony_id ?? $batch->ceremony_id,
            'updated_by'  => Auth::id() ?? 1,
        ]);

        // ✅ Now store the image(s) if uploaded
        if ($request->hasFile('image')) {
            $this->imageManager = new ImageManager(new Driver());
            foreach ($request->file('image') as $img) {
                if (is_file($img)) {
                    $image = $this->imageManager->read($img)->resize(800, 600);

                    $quality = 75;
                    $encodedImage = $image->encode(new JpegEncoder(quality: $quality));

                    while (strlen($encodedImage) > 102400 && $quality > 10) {
                        $quality -= 5;
                        $encodedImage = $image->encode(new JpegEncoder(quality: $quality));
                    }

                    $imagePath = 'event_multiple_images/' . time() . '_' . $img->getClientOriginalName();
                    Storage::disk('public')->put($imagePath, $encodedImage);

                    EventImageDetails::create([
                        'event_upload_img_id' => $batch->id, 
                        'company_id'          => $request->company_id,
                        'image'               => $imagePath,
                        'created_by'          => Auth::id() ?? 1,
                    ]);
                }
            }
        }


        $approvedIds = $request->input('customer_approved', []);
        EventImageDetails::where('event_upload_img_id', $id)->update(['customer_approved' => 0]);
        if (!empty($approvedIds)) {
            EventImageDetails::where('event_upload_img_id', $id)
                ->whereIn('id', $approvedIds)
                ->update(['customer_approved' => 1]);
        }


        return response()->json([
            'message'          => 'Event images updated successfully',
            'event_upload_id'  => $batch->id,
        ], 200);
    }




    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $eventuploadimages = EventImageUpload::find($id);

        if (!$eventuploadimages) {
            return response()->json(['message' => 'Event Upload Data not found'], 404);
        }

        $imgDetails = EventImageDetails::where('event_upload_img_id', $id)->get();

        $eventuploadimages->update(['status' => 2, 'deleted_by' => Auth::id() ?? 1]);
        $eventuploadimages->delete();

        if (!$imgDetails->isEmpty()) {
            foreach ($imgDetails as $img) {
                $img->update(['status' => 2]);
                $img->delete();
            }
        }

        return response()->json([
            'message' => 'Event Upload and related Image details set to inactive & deleted successfully'
        ], 200);
    }
}
