<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

abstract class BaseApiController extends Controller
{
    protected string $apiBaseUrl;
    protected $jwtToken;
    protected $headers;

    public function __construct()
    {
        $this->apiBaseUrl = config('api.base_url', url('/api'));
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

        $company_id = $request->header('X-Company-ID') ?? $request->company_id ?? session('company_id');

        // Note: For pure API project, we might not want to exit here if we want to handle errors in controllers
        // But keeping it consistent with the user's reference project for now.
        if (!$this->jwtToken || !$company_id) {
            // response()->json(['error' => 'JWT token or Company ID not found or expired.'], 403)->send();
            // exit;
            // Better for API: return false and handle in controller or let middleware handle it
        }

        $this->headers = [
            'X-Company-ID' => $company_id,
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . $this->jwtToken
        ];
    }
}
