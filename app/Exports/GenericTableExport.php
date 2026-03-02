<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class GenericTableExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $table;

    public function __construct($table)
    {
        $this->table = $table;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return DB::table($this->table)->get();
    }

    public function headings(): array
    {
        $firstRow = DB::table($this->table)->first();
        return $firstRow ? array_keys((array) $firstRow) : [];
    }
}
