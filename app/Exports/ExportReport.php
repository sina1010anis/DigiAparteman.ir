<?php

namespace App\Exports;

use App\Http\Resources\ExportCostResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExportReport implements FromArray
{
    /**
    * @return \Illuminate\Support\Collection
    */

    public function __construct(public $data){}


    public function array():array
    {
        return (array) $this->data;
    }

}
