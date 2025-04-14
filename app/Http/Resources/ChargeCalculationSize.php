<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ChargeCalculationSize extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public $size;

     public function setFamily($price)
     {
        $this->size = $price;
        return $this;
     }
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function($item){
                return [
                    'name' => $item->name,
                    'id' => $item->id,
                    'size' => $item->home_size,
                    'family' => $item->home_family,
                    'total' => ($item->home_size * $this->size),
                ];
            })
        ];
    }
}
