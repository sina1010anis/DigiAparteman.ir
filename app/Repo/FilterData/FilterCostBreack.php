<?php

namespace App\Repo\FilterData;

use Illuminate\Database\Eloquent\Collection;

class FilterCostBreack implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['name'] = $val->user->name;
            $output[$key]['price'] = number_price($val->price);
            $output[$key]['body'] = ($val->body) ? $val->body : 'خالی';
            $output[$key]['status'] = StatusCostBreack($val->status);

        }

        return $output;

    }

}
