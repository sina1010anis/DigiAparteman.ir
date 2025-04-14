<?php

namespace App\Imports;

use App\Models\User;
use App\Repo\Core\ValideMobile\Valide;
use App\Repo\ViewMenu\Permmistions;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;

class UserNewImport implements ToCollection
{
    /**
    * @param Collection $collection
    */

    public $output = [];

    public function collection(Collection $collections)
    {

        $valide = new Valide();

        $collections = $collections->unique('0')->all();

        foreach($collections as $row) {

            if (empty($row[0])) {

                continue;

            }

            $valide->run($row[0], $row[1] ?? 'بدون نام');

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
