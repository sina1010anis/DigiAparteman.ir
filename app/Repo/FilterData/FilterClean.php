<?php

namespace App\Repo\FilterData;

class FilterClean implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['desc'] = $val->desc;

            $output[$key]['price'] = number_price($val->price);

            $output[$key]['status'] = $val->status;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
