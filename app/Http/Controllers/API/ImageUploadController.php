<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Symfony\Component\Process\Process;
use ZipArchive;
use Illuminate\Support\Facades\File;
use App\Models\EventImageUpload;
use App\Models\Event;
use App\Models\Ceremony;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;




class ImageUploadController extends BaseApiController
{
    public function __construct(Request $request)
    {
        parent::__construct();
        $this->middleware('check.jwt')->except(['searchSimilar', 'searchSimilarPage']);
    }


    public function index(Request $request, $booking_for_name = null)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Image Upload';
        $event_id        = $request->query('event_id');
        $ceremony_id     = $request->query('ceremony_id');
        $customer_id     = $request->query('customer_id');
        $crew_id         = $request->query('crew_id');
        $booking_for_name = $booking_for_name;

        $service_details = $this->EventUploadImage($booking_for_name, $event_id, $ceremony_id);


        return view('api.imageUpload.index', compact(
            'breadcrumbTitle',
            'company_id',
            'event_id',
            'ceremony_id',
            'customer_id',
            'service_details',
            'crew_id',
            'booking_for_name'
        ));
    }





    public function edit(Request $request, $id)
    {

        $this->initToken($request);
        $company_id = session('company_id');
        $breadcrumbTitle = 'Image Upload';

        $event_id = $request->query('event_id');
        // dd($event_id);
        $ceremony_id = $request->query('ceremony_id');
        $customer_id = $request->query('customer_id');
        // dd($event_id);
        $crew_id = $request->query('crew_id');
        $booking_for_name = $id;

        $multiple_image = $this->EventUploadImage($id, $event_id, $ceremony_id);


        $event_upload_id = $multiple_image['id'] ?? null;
        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        return view('api.imageUpload.index', compact(
            'multiple_image',
            'breadcrumbTitle',
            'company_id',
            'baseUrl',
            'event_upload_id',
            'event_id',
            'ceremony_id',
            'customer_id',
            'crew_id',
            'booking_for_name'
        ));
    }
    public function customerGalleries(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'My Galleries';
        $customerId = session('user_role_master_id');
        $company_id = session('company_id');

        $customerImagesData = EventImageUpload::with(['eventName', 'ceremony', 'eventImages', 'customer', 'tblEvent', 'eventCeremonyDetails'])
            ->where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->get();
        // dd($customerImagesData);

        return view('api.customer.galleries', compact('customerImagesData', 'breadcrumbTitle'));
    }

    public function customerGalleryDetail(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $customerId = session('user_role_master_id');
        $breadcrumbTitle = 'Gallery Details';

        $gallery = EventImageUpload::with(['eventName', 'ceremony', 'eventImages'])
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->firstOrFail();

        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        // Construct absolute image URLs in PHP for robustness
        $gallery->eventImages->transform(function ($img) use ($baseUrl) {
            $filename = basename($img->image);
            $img->absolute_url = $baseUrl . '/storage/event_multiple_images/' . rawurlencode($filename);
            return $img;
        });

        $event_id = $gallery->event_id;
        $ceremony_id = $gallery->ceremony_id;
        $customer_id = $gallery->customer_id;
        $crew_id = $gallery->crew_id;
        $booking_for_name = $gallery->id;
        $multiple_image = $gallery->toArray();
        $multiple_image['eventImages'] = $gallery->eventImages; // Keep collection for transform logic

        return view('api.customer.galleryDetail', compact(
            'breadcrumbTitle',
            'multiple_image',
            'baseUrl',
            'event_id',
            'ceremony_id',
            'customer_id',
            'crew_id',
            'booking_for_name',
            'company_id'
        ));
    }

    public function customerFaceRecognition(Request $request, $id)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $customerId = session('user_role_master_id');
        $breadcrumbTitle = 'Face Recognition';
        $event_id = $id;

        $gallery = EventImageUpload::with(['eventImages'])
            ->where('event_id', $event_id)
            ->where('customer_id', $customerId)
            ->where('company_id', $company_id)
            ->firstOrFail();

        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        // Ensure absolute URLs
        $gallery->eventImages->transform(function ($img) use ($baseUrl) {
            $filename = basename($img->image);
            $img->absolute_url = $baseUrl . '/storage/event_multiple_images/' . rawurlencode($filename);
            return $img;
        });

        return view('api.customer.faceRecognition', compact('breadcrumbTitle', 'gallery', 'baseUrl', 'event_id', 'company_id'));
    }


    public function show(Request $request)
    {
        $this->initToken($request);
        $company_id = session('company_id');
        $role = session('user_role');
        $customerId = session('user_role_master_id');
        $breadcrumbTitle = 'Uploaded Image Reports';

        Log::info('ImageUploadController@show called', [
            'company_id' => $company_id,
            'role' => $role,
            'customerId' => $customerId
        ]);

        if ($role == 'customer' && $customerId) {
            // Fetch directly for customer role security
            $multipleImagesData = EventImageUpload::with(['eventName', 'tblEvent', 'ceremony', 'eventImages', 'customer', 'eventCeremonyDetails'])
                ->where('customer_id', $customerId)
                ->where('company_id', $company_id)
                ->get()
                ->toArray();

            Log::info('Fetched customer data directly', [
                'count' => count($multipleImagesData)
            ]);
        } else {
            $apiUrl = $this->apiBaseUrl . '/event-upload-image';
            Log::info('Fetching data from API', ['url' => $apiUrl]);

            $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->acceptJson()->get($apiUrl);

            if ($response->successful()) {
                $multipleImagesData = $response->json();
                Log::info('API call successful', ['count' => is_array($multipleImagesData) ? count($multipleImagesData) : 'not_array']);
            } else {
                Log::error('API call failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                $multipleImagesData = [];
            }

            if (!is_array($multipleImagesData)) {
                $multipleImagesData = [];
            }
        }
        // dd($multipleImagesData);


        return view('api.imageUpload.show', compact('breadcrumbTitle', 'multipleImagesData'));
    }



    public function searchSimilar(Request $request, $eventId)
    {
        set_time_limit(300);

        $baseUrl = rtrim($this->apiBaseUrl, '/api');

        try {
            // Validate uploaded image
            $request->validate([
                'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if (!$request->hasFile('image')) {
                return response()->json([
                    'success' => false,
                    'message' => 'No image uploaded.'
                ], 400);
            }

            // Create storage directory if it doesn't exist
            $storageDir = storage_path('app/public/event_multiple_images');
            if (!file_exists($storageDir)) {
                mkdir($storageDir, 0755, true);
            }

            if (!is_writable($storageDir)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Storage directory is not writable.'
                ], 500);
            }

            // Store uploaded image
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($storageDir, $imageName);
            
            $uploadedPath = $storageDir . '/' . $imageName;
            $uploadedUrl  = $baseUrl . '/storage/event_multiple_images/' . $imageName;

            // Debug: Log paths
            Log::info("Storage directory: " . $storageDir);
            Log::info("Uploaded image path: " . $uploadedPath);

            // Get all images for this event
            $eventImages = $this->getUploadedImageByEventId($eventId);
            $eventImageFilenames = [];

            if (!isset($eventImages['error']) && !empty($eventImages['eventImages'])) {
                foreach ($eventImages['eventImages'] as $img) {
                    $filename = basename($img['image']);
                    $eventImageFilenames[] = $filename;

                    // Ensure event images exist in storage directory
                    $eventImagePath = $storageDir . '/' . $filename;
                    if (!file_exists($eventImagePath)) {
                        Log::warning("Event image not found in storage: " . $eventImagePath);
                    }
                }
            }

            Log::info("Event images count: " . count($eventImageFilenames));
            Log::info("Event images: " . implode(', ', $eventImageFilenames));

            // Call Python script with arguments
            $pythonScript = base_path('python/image_recognition.py');
            
            $pythonExecutable = $this->findPythonExecutable();
            
            if (!$pythonExecutable) {
                return response()->json([
                    'success' => false,
                    'message' => 'Python executable not found.'
                    ], 500);
                    }
                    
                    // Prepare arguments
                    $filesArg = !empty($eventImageFilenames) ? "--files \"" . implode(',', $eventImageFilenames) . "\"" : "";
                    $storageDirArg = "\"" . $storageDir . "\"";
                    $uploadedPathArg = "\"" . $uploadedPath . "\"";
                    
                    // Redirect stderr to stdout to capture all output
                    $cmd = "\"{$pythonExecutable}\" \"{$pythonScript}\" {$uploadedPathArg} {$storageDirArg} {$filesArg} 2>&1";
                    
                    // dd($cmd);
            Log::info("Executing command: " . $cmd);

            $output = '';
            $return_var = 0;
            exec($cmd, $output_lines, $return_var);
            $output = implode("\n", $output_lines);

            Log::info("Python exit code: " . $return_var);
            Log::info("Python raw output: " . $output);

            if ($return_var !== 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Python script failed with exit code: ' . $return_var,
                    'debug'   => $output
                ], 500);
            }

            if (empty($output)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Python script returned empty output'
                ], 500);
            }

            // Extract JSON from output
            $jsonStart = strpos($output, '{');
            $jsonEnd = strrpos($output, '}');

            if ($jsonStart === false || $jsonEnd === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'No JSON found in Python output',
                    'debug'   => $output
                ], 500);
            }

            $jsonOutput = substr($output, $jsonStart, $jsonEnd - $jsonStart + 1);
            $pythonResult = json_decode($jsonOutput, true);

            if ($pythonResult === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Python output is not valid JSON',
                    'debug'   => $output
                ], 500);
            }

            // Handle Python script errors
            if (isset($pythonResult['success']) && $pythonResult['success'] === false) {
                return response()->json([
                    'success' => false,
                    'message' => $pythonResult['error'] ?? 'Python script failed',
                    'details' => $pythonResult['details'] ?? null,
                    'debug_info' => $pythonResult // Pass through all debug info
                ], 400);
            }

            // Get matched files from Python result
            $matchedFiles = $pythonResult['matched_files'] ?? [];
            $debugInfo = $pythonResult['debug_info'] ?? [];

            Log::info("Python matched files count: " . count($matchedFiles));
            Log::info("Python debug info: " . json_encode($debugInfo));

            // Build results with similarity information
            $results = [];
            foreach ($matchedFiles as $match) {
                if (is_array($match) && isset($match['filename'])) {
                    $filename = $match['filename'];
                    $similarity = $match['similarity'] ?? 0;

                    $results[] = [
                        'filename' => $filename,
                        'url' => $baseUrl . '/storage/event_multiple_images/' . $filename,
                        'similarity' => $similarity
                    ];
                }
            }

            Log::info("Final results count: " . count($results));

            return response()->json([
                'success' => true,
                'matched_files' => $results,
                'total_matches' => count($results),
                'debug_info' => $debugInfo,
                'uploaded_face_status' => $debugInfo['uploaded_face_status'] ?? 'Unknown'
            ]);
        } catch (\Exception $e) {
            Log::error("Search similar error: " . $e->getMessage());
            Log::error($e->getTraceAsString());

            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


    public function searchSimilarPage($id)
    {
        $event = Event::findOrFail($id);

        // Check if accessed via QR code on mobile
        $isQrAccess = request()->has('qr');
        $isMobile = request()->header('User-Agent') &&
            preg_match('/Mobile|Android|iPhone|iPad/i', request()->header('User-Agent'));

        // Show simplified mobile view for QR code access
        if ($isQrAccess && $isMobile) {
            return view('api.imageUpload.mobile-capture', [
                'event_id' => $id,
                'company_id' => $event->company_id,
                'event' => $event
            ]);
        }
    }





    private function findPythonExecutable()
    {
        // Specifically for Python 3.11 downloaded from user's Downloads folder
        $python311Paths = [
            // After installation (most likely location)
            'C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python311\\python.exe',
            'C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python311-32\\python.exe',
            'C:\\Program Files\\Python311\\python.exe',
            'C:\\Python311\\python.exe',

            // Check if virtual environment exists in project
            'C:\\xampp\\htdocs\\LaravelPhotoCorpAPI\\venv\\Scripts\\python.exe',
            'C:\\xampp\\htdocs\\LaravelPhotoCorpAPI\\face_recognition_env\\Scripts\\python.exe',

            // Other Python versions
            'C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python39\\python.exe',
            'C:\\Users\\user\\AppData\\Local\\Programs\\Python\\Python310\\python.exe',

            // System PATH
            'python.exe',
            'python3.exe'
        ];

        foreach ($python311Paths as $path) {
            // Check if file exists
            if (file_exists($path)) {
                return $path;
            }
        }

        // Try to find via 'where' command
        $result = shell_exec('where python.exe 2>nul');
        if ($result && trim($result) !== '') {
            $lines = explode("\n", trim($result));
            $pythonPath = trim($lines[0]);
            if (file_exists($pythonPath)) {
                return $pythonPath;
            }
        }

        // If Python is not installed, provide instructions
        $installerPath = 'C:\\Users\\user\\Downloads\\python-3.11.0-amd64.exe';
        if (file_exists($installerPath)) {
            // Log that Python needs to be installed
            error_log("Python 3.11 installer found at: $installerPath");
            error_log("Please run the installer manually or use the installPythonFromInstaller() function");
        }

        return null;
    }




    public function getUploadedImageByEventId($eventId)
    {
        $company_id = session('company_id');
        
        $imageUpload = EventImageUpload::with('eventImages')
        ->where('company_id', $company_id)
        ->where('event_id', $eventId)
        ->first();
        
        if (!$imageUpload) {
            return ['error' => 'Image not found'];
        }

        return [
            'id'          => $imageUpload->id,
            'event_name'  => optional($imageUpload->event)->name,
            'eventImages' => $imageUpload->eventImages,
        ];
    }


    // Download Zip

    public function validateUrls(Request $request)
    {
        $imageUrls = $request->input('image_urls', []);
        $results = [];

        foreach ($imageUrls as $index => $url) {
            $cleanUrl = trim($url);

            if (!preg_match('/^https?:\/\//', $cleanUrl)) {
                $cleanUrl = url($cleanUrl);
            }

            $results[] = [
                'index' => $index,
                'original' => $url,
                'cleaned' => $cleanUrl,
                'is_valid' => filter_var($cleanUrl, FILTER_VALIDATE_URL) !== false,
                'can_access' => $this->canAccessUrl($cleanUrl)
            ];
        }

        return response()->json([
            'success' => true,
            'url_validation_results' => $results
        ]);
    }

    /**
     * Download selected similar images as a ZIP file
     */
    public function downloadImagesZip(Request $request)
    {
        try {
            // Validate request
            $request->validate([
                'image_urls' => 'required|array|min:1',
                'image_urls.*' => 'required|string',
            ]);

            $imageUrls = $request->input('image_urls');
            Log::info('Processing ZIP download for URLs:', $imageUrls);

            // Create unique temporary directory
            $tempDirName = 'zip_' . time() . '_' . uniqid();
            $tempDir = storage_path('app' . DIRECTORY_SEPARATOR . 'temp' . DIRECTORY_SEPARATOR . $tempDirName);

            // Create temp directory
            if (!File::exists(dirname($tempDir))) {
                File::makeDirectory(dirname($tempDir), 0755, true);
            }
            File::makeDirectory($tempDir, 0755, true);

            Log::info('Created temp directory: ' . $tempDir);

            $downloadedFiles = [];
            $failedDownloads = [];

            // Download each image
            foreach ($imageUrls as $index => $imagePath) {
                try {
                    $cleanPath = trim($imagePath);

                    // Check if it's local file
                    $localPath = storage_path('app/public/event_multiple_images/' . basename($cleanPath));
                    if (File::exists($localPath)) {
                        $imageContent = File::get($localPath);
                        $extension = pathinfo($localPath, PATHINFO_EXTENSION);
                    } else {
                        // Assume remote URL
                        $cleanUrl = filter_var($cleanPath, FILTER_VALIDATE_URL) ? $cleanPath : url($cleanPath);
                        $imageContent = $this->downloadImageContentSafe($cleanUrl);
                        $extension = $this->getImageExtension($imageContent, $cleanUrl);
                    }

                    if (!$imageContent) {
                        $failedDownloads[] = $cleanPath;
                        continue;
                    }

                    $filename = 'image_' . str_pad($index + 1, 3, '0', STR_PAD_LEFT) . '.' . $extension;
                    $filePath = $tempDir . DIRECTORY_SEPARATOR . $filename;
                    file_put_contents($filePath, $imageContent);
                    $downloadedFiles[] = ['path' => $filePath, 'name' => $filename];
                } catch (\Exception $e) {
                    $failedDownloads[] = $cleanPath;
                    Log::error("Failed image: {$cleanPath} - {$e->getMessage()}");
                }
            }


            if (empty($downloadedFiles)) {
                // Clean up and return error
                $this->cleanupTempDirectory($tempDir);
                return response()->json([
                    'success' => false,
                    'message' => 'No images could be downloaded successfully'
                ], 400);
            }

            // Create ZIP file
            $zipFileName = 'similar_images_' . date('Y-m-d_H-i-s') . '.zip';
            $zipFilePath = $tempDir . DIRECTORY_SEPARATOR . $zipFileName;

            Log::info('Creating ZIP file: ' . $zipFilePath);

            $zip = new \ZipArchive();
            $zipResult = $zip->open($zipFilePath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

            if ($zipResult !== TRUE) {
                Log::error('Cannot create ZIP file. Error code: ' . $zipResult);
                $this->cleanupTempDirectory($tempDir);
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot create ZIP file. Error code: ' . $zipResult
                ], 500);
            }

            // Add downloaded files to ZIP
            foreach ($downloadedFiles as $file) {
                if (File::exists($file['path'])) {
                    $added = $zip->addFile($file['path'], $file['name']);
                    if (!$added) {
                        Log::warning('Failed to add file to ZIP: ' . $file['name']);
                    }
                }
            }

            // Add summary file if there were failures
            if (!empty($failedDownloads)) {
                $summary = "Download Summary\n";
                $summary .= "================\n\n";
                $summary .= "Successfully downloaded: " . count($downloadedFiles) . " images\n";
                $summary .= "Failed downloads: " . count($failedDownloads) . " images\n\n";
                $summary .= "Failed URLs:\n";
                foreach ($failedDownloads as $url) {
                    $summary .= "- " . $url . "\n";
                }
                $zip->addFromString('download_summary.txt', $summary);
            }

            // Close ZIP file
            $closeResult = $zip->close();
            if (!$closeResult) {
                Log::error('Failed to close ZIP file');
                $this->cleanupTempDirectory($tempDir);
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to close ZIP file'
                ], 500);
            }

            // Verify ZIP file was created and has content
            if (!File::exists($zipFilePath) || File::size($zipFilePath) == 0) {
                Log::error('ZIP file was not created or is empty');
                $this->cleanupTempDirectory($tempDir);
                return response()->json([
                    'success' => false,
                    'message' => 'ZIP file creation failed'
                ], 500);
            }

            Log::info('ZIP file created successfully: ' . $zipFilePath . ' (Size: ' . File::size($zipFilePath) . ' bytes)');

            // Return download response
            return response()->download($zipFilePath, $zipFileName, [
                'Content-Type' => 'application/zip',
                'Content-Disposition' => 'attachment; filename="' . $zipFileName . '"'
            ])->deleteFileAfterSend(true);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('ZIP download error: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());

            if (isset($tempDir)) {
                $this->cleanupTempDirectory($tempDir);
            }

            return response()->json([
                'success' => false,
                'message' => 'Failed to create ZIP file: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Safely download image content with better error handling
     */
    private function downloadImageContentSafe($url)
    {
        try {
            // Try cURL first (more reliable)
            if (function_exists('curl_init')) {
                return $this->downloadWithCurl($url);
            } else {
                // Fallback to file_get_contents
                return $this->downloadWithFileGetContents($url);
            }
        } catch (\Exception $e) {
            Log::error('Error downloading image: ' . $url . ' - ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Download using cURL
     */
    private function downloadWithCurl($url)
    {
        // URL encode the URL to handle spaces and special characters
        $encodedUrl = $this->encodeUrl($url);

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $encodedUrl, // Use encoded URL
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_ENCODING => '',
        ]);

        $content = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($content === false || !empty($error)) {
            Log::error("cURL error for {$encodedUrl}: {$error}");
            return false;
        }

        if ($httpCode !== 200) {
            Log::error("HTTP error for {$encodedUrl}: {$httpCode}");
            return false;
        }

        if (!empty($contentType) && strpos($contentType, 'image/') !== 0) {
            Log::warning("Not an image content type for {$encodedUrl}: {$contentType}");
            return false;
        }

        return $content;
    }

    /**
     * URL encode the path portion of the URL while preserving the protocol and domain
     */
    private function encodeUrl($url)
    {
        $parsedUrl = parse_url($url);

        if (!isset($parsedUrl['path'])) {
            return $url;
        }

        // Encode the path portion
        $path = $parsedUrl['path'];
        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $path)));

        // Reconstruct the URL
        $newUrl = '';
        if (isset($parsedUrl['scheme'])) {
            $newUrl .= $parsedUrl['scheme'] . '://';
        }
        if (isset($parsedUrl['host'])) {
            $newUrl .= $parsedUrl['host'];
        }
        if (isset($parsedUrl['port'])) {
            $newUrl .= ':' . $parsedUrl['port'];
        }
        $newUrl .= $encodedPath;

        if (isset($parsedUrl['query'])) {
            $newUrl .= '?' . $parsedUrl['query'];
        }
        if (isset($parsedUrl['fragment'])) {
            $newUrl .= '#' . $parsedUrl['fragment'];
        }

        return $newUrl;
    }

    /**
     * Download using file_get_contents
     */
    private function downloadWithFileGetContents($url)
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'user_agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
                'ignore_errors' => true,
            ]
        ]);

        $content = file_get_contents($url, false, $context);

        if ($content === false) {
            return false;
        }

        // Check if it's actually an image
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->buffer($content);

        if (strpos($mimeType, 'image/') !== 0) {
            Log::warning("Downloaded content is not an image for {$url}: {$mimeType}");
            return false;
        }

        return $content;
    }

    /**
     * Get image extension from content or URL
     */
    private function getImageExtension($content, $url)
    {
        // Try to detect from content
        try {
            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($content);

            $extensions = [
                'image/jpeg' => 'jpg',
                'image/jpg' => 'jpg',
                'image/png' => 'png',
                'image/gif' => 'gif',
                'image/webp' => 'webp',
                'image/bmp' => 'bmp',
                'image/svg+xml' => 'svg',
            ];

            if (isset($extensions[$mimeType])) {
                return $extensions[$mimeType];
            }
        } catch (\Exception $e) {
            Log::warning('Could not detect MIME type: ' . $e->getMessage());
        }

        // Fallback to URL extension
        $pathinfo = pathinfo(parse_url($url, PHP_URL_PATH));
        if (isset($pathinfo['extension'])) {
            return strtolower($pathinfo['extension']);
        }

        // Default to jpg
        return 'jpg';
    }

    /**
     * Clean up temporary directory
     */
    private function cleanupTempDirectory($directory)
    {
        try {
            if (File::exists($directory)) {
                File::deleteDirectory($directory);
                Log::info('Cleaned up temp directory: ' . $directory);
            }
        } catch (\Exception $e) {
            Log::error('Failed to cleanup temp directory: ' . $e->getMessage());
        }
    }

    /**
     * Check if URL is accessible (for debugging)
     */
    private function canAccessUrl($url)
    {
        try {
            $headers = @get_headers($url, 1);
            return $headers !== false && strpos($headers[0], '200') !== false;
        } catch (\Exception $e) {
            return false;
        }
    }


    public function eventWiseImageReport(Request $request)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Facial Recognition Reports';
        $response = Http::withToken($this->jwtToken)->withHeaders($this->headers)->acceptJson()->get($this->apiBaseUrl . '/event-upload-image');
        $multipleImagesData = $response->successful() ? $response->json() : [];
        if (!is_array($multipleImagesData)) {
            $multipleImagesData = [];
        }

        // dd($multipleImagesData);
        return view('api.imageUpload.eventImageReport', compact('breadcrumbTitle', 'multipleImagesData'));
    }


    public function faceRecognizeByEventId(Request $request, $id)
    {
        $this->initToken($request);
        $company_id     = session('company_id');
        $breadcrumbTitle = 'Face Recognition';
        $event_id        = $id;
        $customer_id     = $request->query('customer_id');

        return view('api.imageUpload.face_recognize', compact(
            'breadcrumbTitle',
            'company_id',
            'event_id',
            'customer_id'
        ));
    }


    public function EventUploadImage($id, $event_id, $ceremony_id)
    {
        $company_id = session('company_id');

        $imageUpload = EventImageUpload::with(['eventImages', 'eventName', 'ceremony'])
            ->where('company_id', $company_id)
            ->where('event_id', $event_id)
            ->where('ceremony_id', $ceremony_id)
            ->where('service_id', $id)
            ->first();

        $eventName = optional(\App\Models\EventTable::with('eventName')->find($event_id))->eventName->name ?? optional(Event::find($event_id))->name;

        // If no record exists, still fetch event/ceremony/service details
        if (!$imageUpload) {
            return [
                'id'            => null,
                'service_id'    => $id,
                'event_name'    => $eventName,
                'ceremony_name' => optional(Ceremony::find($ceremony_id))->name,
                'eventImages'   => [], // empty array since no images
            ];
        }

        return [
            'id'            => $imageUpload->id,
            'service_id'    => $imageUpload->service_id,
            'event_name'    => $eventName,
            'ceremony_name' => optional($imageUpload->ceremony)->name ?? optional(Ceremony::find($ceremony_id))->name,
            'eventImages'   => $imageUpload->eventImages,
        ];
    }
}
