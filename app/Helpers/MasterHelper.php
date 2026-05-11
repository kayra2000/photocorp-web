<?php

namespace App\Helpers;

use App\Models\Event;
use App\Models\Service;
use App\Models\AlbumType;
use App\Models\Ceremony;
use App\Models\MediaPrint;
use App\Models\CoverType;
use App\Models\PhotoPrintSize;
use App\Models\EventTable;
use App\Models\Crew;
use App\Models\CrewSkills;
use App\Models\SourceEnquiry;
use App\Models\Enquiry;
use App\Models\CompanyMaster;
use Illuminate\Support\Facades\DB;

class MasterHelper
{
    public static function getCompanyLogo($company_id)
    {
        if (!$company_id) {
            return null;
        }

        return CompanyMaster::where('id', $company_id)
            ->where('status', 1)
            ->first(['id', 'logo_image', 'company_name', 'state', 'city']);
    }

    // Other helper methods can be added as needed, but getCompanyLogo is the one used in DashboardController
}
