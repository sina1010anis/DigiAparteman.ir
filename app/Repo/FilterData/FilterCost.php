<?php

namespace App\Repo\FilterData;

use App\Models\CostBreack;

class FilterCost implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['price'] = number_price($val->total_price);

            $output[$key]['type'] = (!$val->type == 'public') ?: 'عمومی';

            $output[$key]['date'] = dateFaNormal($val->created_at);

            // $output[$key]['breacks'] = FilterCostBreack::make(collect(CostBreack::whereCost_id($val->id)->get())->all());

        }

        return $output;

    }

}
