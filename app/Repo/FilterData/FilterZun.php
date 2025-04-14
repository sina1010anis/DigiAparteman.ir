<?php

namespace App\Repo\FilterData;

class FilterZun implements FilterIntrface{

    public function make(array $datas)
    {

        $output = [];

        foreach ($datas as $key => $val) {

            $output[$key]['title'] = $val->title;

            $output[$key]['color'] = $val->color;

            $output[$key]['hidden'] = ($val->hidden) ? 'تمایش آزاد' : 'مخفی شده';

            $output[$key]['created_at'] = dateFaNormal($val->created_at);

        }

        return $output;

    }

}
