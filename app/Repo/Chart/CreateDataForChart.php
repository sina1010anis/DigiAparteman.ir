<?php

namespace App\Repo\Chart;

class CreateDataForChart
{

    public static function create($data): array
    {

        $labels = [];

        $datas = [];

        $colors = [];

        $count = [];

        foreach ($data as $item) {

            $labels[] = $item[0];

            $datas[] = $item[1];

            $colors[] = $item[2];

            $count[] = $item[3];

        }

        return [
            'datas' => $datas,
            'labels' => $labels,
            'colors' => $colors,
            'count' => $count,
        ];

    }

}
