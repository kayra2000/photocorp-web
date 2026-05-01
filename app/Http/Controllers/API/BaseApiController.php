<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// class BaseApiController extends Controller
// {
//     //
// }

abstract class BaseApiController extends Controller
{
    protected string $apiBaseUrl;
    protected $jwtToken;
    protected $headers;



    public function __construct()
    {
        $this->apiBaseUrl = config('api.base_url');
    }

    protected function initToken(Request $request)
    {
        // Try to get from Header first (for Mobile/External APIs)
        $this->jwtToken = $request->header('Authorization');
        if ($this->jwtToken && str_starts_with($this->jwtToken, 'Bearer ')) {
            $this->jwtToken = substr($this->jwtToken, 7);
        } else {
            // Fallback to Session (for Web/Existing views)
            $this->jwtToken = session('jwt_token');
        }

        $company_id = $request->header('X-Company-ID') ?? session('company_id');

        if (!$this->jwtToken || !$company_id) {
            return response()->json(['error' => 'JWT token or Company ID not found or expired.'], 403)->send();
            exit;
        }

        $this->headers = [
            'X-Company-ID' => $company_id,
            'Accept' => 'application/json'
        ];
    }

}
