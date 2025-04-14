<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CatogoryCollectResource extends ResourceCollection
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
                    'name' => $item->name,
                    'sum' => $item->costs->where('world_id', auth()->user()->world_id)->sum('total_price'),
                    'color' => fake()->hexColor()
                ];
            })
        ];
    }
}
