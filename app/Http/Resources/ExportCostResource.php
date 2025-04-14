<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ExportCostResource extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function($item){
                return [
                    'name' => $item->title,
                    'price' => number_price($item->total_price),
                    'type' => (!$item->type == 'public') ?: 'عمومی',
                    'date' => dateFaNormal($item->created_at),
                ];
            })
        ];
    }
}
