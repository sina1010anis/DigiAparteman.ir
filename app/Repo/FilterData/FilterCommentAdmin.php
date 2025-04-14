<?php

namespace App\Repo\FilterData;

class FilterCommentAdmin implements FilterIntrface
{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['desc'] = $val->desc;

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
