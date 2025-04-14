<?php

namespace App\Repo\FilterData;

class FilterBstVote implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['elt'] = $val->elt;

            $output[$key]['desc'] = $val->desc;
            $output[$key]['date_start'] = dateFaNormal($val->date_start);
            $output[$key]['date_end'] = dateFaNormal($val->date_end);
            $output[$key]['status'] = $val->status;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
