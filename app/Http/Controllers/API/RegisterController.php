<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RegisterController extends BaseApiController
{
    public function index(Request $request, $id = null)
    {
        $this->initToken($request);
        $breadcrumbTitle = 'Register';
        $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . '/registers');
        $registerUsers = $response->json() ?? [];

        if ($id) {

            $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . "/registers/{$id}");
            if ($response->successful()) {
                $registerUser = $response->json();

                return view('api.register.index', compact('registerUser', 'breadcrumbTitle'));
            } else {

                return redirect()->route('api.register.index')->withErrors('Studio Master not found or API error.');
            }
        }

        return view('api.register.index', compact('breadcrumbTitle', 'registerUsers'));
    }

    public function indexCompany($id = null)
    {
        $breadcrumbTitle = 'Studio Master';
        $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . '/registers');
        $companyMasters = $response->json();

        if ($id) {

            $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . "/registers/{$id}");
            if ($response->successful()) {
                $companyMaster = $response->json();

                return view('api.register.indexStudio', compact('companyMaster', 'breadcrumbTitle'));
            } else {

                return redirect()->route('api.register.indexStudio')->withErrors('Studio Master not found or API error.');
            }
        }

        return view('api.register.indexStudio', compact('breadcrumbTitle', 'companyMasters'));
    }

    public function show()
    {
        $response = Http::withToken($this->jwtToken)->get($this->apiBaseUrl . '/registers');
        $registerUsers = $response->json();
        return view('api.register.show', compact('registerUsers'));
    }

    public function changePassword(Request $request)
    {
        $this->initToken($request);

        $breadcrumbTitle = 'Change Password';
        $company_id = session('company_id');
        $user_name = session('user_name');
        $user_email = session('user_email');

        return view('api.changePassword', compact('breadcrumbTitle', 'company_id', 'user_email', 'user_name'));
    }
}
