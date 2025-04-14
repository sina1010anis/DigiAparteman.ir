<?php

namespace App\Repo\FilterData;

class FilterUser implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['name'] = $val->name;

            $output[$key]['mobile'] = $val->mobile;

            $output[$key]['role'] = $val->role->name;

        }

        return $output;

    }

}
