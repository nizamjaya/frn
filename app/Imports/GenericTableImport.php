<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class GenericTableImport implements ToCollection, WithHeadingRow
{
    protected $table;
    public $importedCount = 0;

    public function __construct($table)
    {
        $this->table = $table;
    }

    /**
    * @param Collection $collection
    */
    public function collection(Collection $collection)
    {
        $tableColumns = Schema::getColumnListing($this->table);
        
        foreach ($collection as $row) {
            $rowData = $row->toArray();
            
            $insertData = [];
            foreach ($rowData as $key => $value) {
                // Maatwebsite Excel converts headers to slug/snake case by default
                // We assume DB columns are snake_case
                if (in_array($key, $tableColumns)) {
                    $insertData[$key] = $value;
                }
            }

            if (empty($insertData)) continue;

            if (isset($insertData['id'])) {
                DB::table($this->table)->updateOrInsert(['id' => $insertData['id']], $insertData);
            } else {
                DB::table($this->table)->insert($insertData);
            }
            $this->importedCount++;
        }
    }
}
