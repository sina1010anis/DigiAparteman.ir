<?php

namespace App\Repo\FilterData;

class Factor implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['price'] = number_price($val->price);

            $output[$key]['code_befor_pay'] = $val->code_befor_pay;

            $output[$key]['code_after_pay'] = $val->code_after_pay;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
