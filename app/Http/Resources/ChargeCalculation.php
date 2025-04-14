<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ChargeCalculation extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public $family = 0;
    public $size = 0;

     public function setFamily($size, $family)
     {
        $this->family = $family;
        $this->size = $size;

        return $this;
     }
    //  public function __construct(public $p_size, public $p_family){}
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->map(function($item){
                return [
                    'name' => $item->name,
                    'id' => $item->id,
                    'size' => $item->home_size,
                    'family' => $item->home_family,
                    'total' => ($item->home_family * $this->family) + ($item->home_size * $this->size),
                ];
            })
        ];
    }
}
