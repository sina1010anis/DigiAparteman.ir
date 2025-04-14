<?php

namespace App\Repo\FilterData;

class FilterBillPrivate implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['price'] = ($val->price) ? number_price($val->price) : 'وارد نشده';

            $output[$key]['code_pay'] = $val->code_pay;

            $output[$key]['code_sharing'] = $val->code_sharing;

            $output[$key]['status'] = $val->status;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
