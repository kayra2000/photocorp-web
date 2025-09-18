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
    public static function event_master($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            $events = Event::where('status', 1)
                ->where('company_id', $company_id)
                ->orderBy('name', 'asc')
                ->get();
            return $events;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function bookingReceiptReport($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            return EventTable::with('customer', 'eventName', 'getCeremonyData.ceremony')
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get();
        } catch (\Exception $e) {
            return null;
        }
    }


    public static function getCrews($company_id)
    {

        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            $crewSkills = CrewSkills::where('status', '!=', 2)
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get();

            $crews = Crew::where('status', 1)
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get();

            return [
                'crews' => $crews,
                'crew_skills' => $crewSkills
            ];
        } catch (\Exception $e) {
            return null;
        }
    }


    public static function getCrewsbooking($company_id)
    {

        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            $crewSkills = CrewSkills::where('status', '!=', 2)
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get();

            $crews = Crew::where('status', 1)
                ->whereIn('creweditor_type', ['Crew', 'Both'])
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get();

            return [
                'crews' => $crews,
                'crew_skills' => $crewSkills
            ];
        } catch (\Exception $e) {
            return null;
        }
    }


    public static function service_master($company_id)
    {
        $service = Service::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        return $service;
    }

    public static function album_master($company_id)
    {
        $albumtype = AlbumType::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        return $albumtype;
    }

    public static function media_master($company_id)
    {
        $media_master = MediaPrint::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        return $media_master;
    }

    public static function cover_type($company_id)
    {
        $cover_type = CoverType::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        return $cover_type;
    }

    public static function photo_print_size($company_id)
    {
        $photo_print_size = PhotoPrintSize::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        return $photo_print_size;
    }

    public static function source_of_enquiry($company_id)
    {
        $source_of_enquiry = SourceEnquiry::where('status', 1)->where('company_id', $company_id)->orderBy('id', 'DESC')->get();
        return $source_of_enquiry;
    }
    public static function ceremony_master($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            $ceremonies = Ceremony::with('event')
                ->where('status', 1)
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->get()
                ->map(function ($ceremony) {
                    $data = $ceremony->toArray();
                    $data['event_name'] = optional($ceremony->event)->name ?? 'N/A';
                    return $data;
                });

            return $ceremonies;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function getQuotationsData($company_id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            return Enquiry::with('employee', 'lead', 'customer', 'source', 'quotation', 'event', 'getQuotationFormat')
                ->where('company_id', $company_id)
                ->where('status', 1)
                ->orderBy('id', 'DESC')
                ->get();
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function bookingReceiptReportForInvoice($company_id, $id)
    {
        try {
            if (!is_numeric($company_id)) {
                return null;
            }

            return EventTable::with('customer', 'eventName', 'company.getCompanyBusinessAddress')
                ->where('id', $id)
                ->where('company_id', $company_id)
                ->orderBy('id', 'DESC')
                ->first();
        } catch (\Exception $e) {
            return null;
        }
    }

    public  static function getCompanyLogo($company_id)
    {

        if (!$company_id) {
            return null;
        }

        return CompanyMaster::where('id', $company_id)
            ->where('status', 1)
            ->first(['id', 'logo_image', 'company_name', 'state', 'city']);
    }
}
