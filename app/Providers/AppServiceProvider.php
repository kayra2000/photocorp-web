<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Helpers\MasterHelper;



use function Laravel\Prompts\alert;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    // public function boot(): void
    // {
    //     View::share('API_BASE_URL', config('api.base_url'));
    // }


     public function boot(): void
    {

        View::share('API_BASE_URL', config('api.base_url'));

        View::composer('*', function ($view) {

            $enquiriesData = [];
            $companyLogoData = [];
            $baseUrl = rtrim(config('api.base_url'), '/api');


            if (Session::has('jwt_token')) {
                try {
                    $jwtToken = Session::get('jwt_token');
                    $company_id = Session::get('company_id');

                    $response = Http::withHeaders([
                        'Accept' => 'application/json',
                        'Authorization' => "Bearer {$jwtToken}",
                    ])->get(config('api.base_url') . '/getTodayEnquiriesData', [
                        'company_id' => $company_id
                    ]);




                    // $response2 = Http::withHeaders([
                    //     'Accept' => 'application/json',
                    //     'Authorization' => "Bearer {$jwtToken}",
                    //     'X-Company-ID' => $company_id,
                    // ])->get(config('api.base_url') . '/getCompanyLogo');

                    if ($response->successful()) {
                        $enquiriesData = $response->json();
                    } else {
                        Log::warning('Failed to fetch enquiriesData', [
                            'status' => $response->status(),
                            'body' => $response->body()
                        ]);
                    }
                    
                    $companyLogoData = MasterHelper::getCompanyLogo($company_id);

                    // Process logo response
                    // if ($response2->successful()) {
                    //     $companyLogoData = $response->json();
                    // } else {
                    //     Log::warning('Failed to fetch companyLogoData', [
                    //         'status' => $response2->status(),
                    //         'body' => $response2->body()
                    //     ]);
                    // }
                } catch (\Exception $e) {
                    Log::error('Exception fetching enquiriesData: ' . $e->getMessage());
                }
            } else {
                Log::warning('JWT token not found in session');
            }

            $view->with([
                'enquiriesData' => $enquiriesData,
                'companyLogoData' => $companyLogoData,
                'baseUrl' => $baseUrl,
            ]);
        });
    }
}
