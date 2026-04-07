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
        $this->jwtToken = session('jwt_token');
        $company_id = session('company_id');

        if (!$this->jwtToken || !$company_id) {
            abort(403, 'JWT token or Company ID not found or expired.');
        }
        $this->headers = [
            'X-Company-ID' => $company_id,
            'Accept' => 'application/json'
        ];
    }
}
