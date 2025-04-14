<?php

namespace App\Imports;

use App\Models\User;
use App\Repo\Core\ValideMobile\Valide;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;

class UserNewDetImport implements ToCollection
{
    /**
    * @param Collection $collection
    */
    public $output = [];

    public function collection(Collection $collections)
    {

        $valide = new Valide();

        foreach($collections as $row) {

            if (empty($row[0])) {

                continue;

            }

            $valide->runWorld(collect($row)->all());

            // if ($valide->runBoolWorld($row[0], $row[1])){

            //     User::where('mobile', $row[0])->update(['hoom_size' => $row[1] ?? Null,'home_family' => $row[2] ?? Null,'home_parking' => ($row[3] == 'دارد') ? 'دارد' : 'ندارد','home_store' => ($row[4] == 'دارد') ? 'دارد' : 'ندارد','home_room' => $row[5] ?? Null,'home_type' => ($row[6] == 'اجاره') ? 'اجاره' : 'مالک']);

            // }

        }

        $this->output['error'][] =  $valide->getError();

        $this->output['reject'][] =  $valide->getReject();

        $this->output['accept'][] =  $valide->getAccept();

    }

    public function getOutput()
    {

        return $this->output;

    }
}
