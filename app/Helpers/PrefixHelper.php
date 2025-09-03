<?php

namespace App\Helpers;

use App\Models\MasterPrefix;
use Illuminate\Support\Facades\DB;

class PrefixHelper
{
    public static function getprefix($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null; 
            }

            return MasterPrefix::where('companyId', $company_id)->first();
        } catch (\Exception $e) {
            return null;
        }
    }
}

