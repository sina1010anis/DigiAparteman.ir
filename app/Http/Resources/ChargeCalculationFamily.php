<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ChargeCalculationFamily extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public $family;
     public function setFamily($price)
     {
        $this->family = $price;
        return $this;
     }
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function($item){
                return [
                    'name' => $item->name,
                    'id' => $item->id,
                    'family' => $item->home_family,
                    'total' => ($item->home_family * $this->family),
                ];
            })
        ];
    }
}
