<?php

namespace App\Repo\FilterData;

class FilterVote implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['elt'] = $val->elt;

            $output[$key]['desc'] = $val->desc;

            $output[$key]['price'] = $val->price;

            $output[$key]['time'] = $val->time;

            $output[$key]['code'] = $val->code;

            $output[$key]['status'] = $val->status;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
