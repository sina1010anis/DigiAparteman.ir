<?php

namespace App\Repo\FilterData;

class FilterCostRequest implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['desc'] = $val->desc;
            $output[$key]['elt'] = $val->elt;
            $output[$key]['price'] = number_price($val->price);
            $output[$key]['time'] = $val->time;
            $output[$key]['status'] = $val->status;
            $output[$key]['follow'] = $val->follow;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
