<?php

namespace App\Exports;

use App\Models\Holiday;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HolidayExport implements FromCollection, WithHeadings
{
    protected $company_id;

    public function __construct($company_id)
    {
        $this->company_id = $company_id;
    }

   
    public function collection()
    {
        return Holiday::where('company_id', $this->company_id)
            ->where('leave_type', 'HL')
            ->select('holiday_title', 'date')
            ->get()
            ->map(function ($item) {
                return [
                    'Holiday Title' => $item->holiday_title,
                    'Holiday Date'  => $item->date,
                    'Day'           => \Carbon\Carbon::parse($item->date)->format('l')
                ];
            });
    }


    public function headings(): array
    {
        return ['Holiday Title', 'Holiday Date', 'Day'];
    }
}
