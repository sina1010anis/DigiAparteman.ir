<?php

namespace App\Repo\FilterData;

class FilterGuardCar implements FilterIntrface{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['name'] = $val->name;

            $output[$key]['det'] = $val->det;

            $output[$key]['status'] = $val->status;

            $output[$key]['type'] = ($val->type == 'car') ? 'خودرو' : 'عابر';

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
