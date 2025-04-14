<?php

namespace App\Repo\FilterData;

class FilterEvent implements FilterIntrface{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['date_s'] = dateFaNormal($val->date_s);

            $output[$key]['time_s'] = ($val->time_s);

            $output[$key]['date_e'] = dateFaNormal($val->date_e);

            $output[$key]['time_e'] = ($val->time_e);

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
