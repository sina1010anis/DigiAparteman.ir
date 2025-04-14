<?php

namespace App\Repo\FilterData;

class FilterPayment implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['desc'] = $val->desc;

            $output[$key]['name'] = $val->user->name;

            $output[$key]['cost'] = $val->cost_breack->cost->title;

            $output[$key]['price'] = number_price($val->cost_breack->price);

            $output[$key]['status'] = $val->status;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
