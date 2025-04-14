<?php

namespace App\Imports;

use App\Models\Test;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class TestImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {

        foreach($rows as $row){

            Test::create([
                'name' => $row[0],
                'mobile' => $row[0],
            ]);

        }

    }
}
