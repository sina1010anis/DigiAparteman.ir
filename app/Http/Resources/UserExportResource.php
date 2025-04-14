<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserExportResource extends ResourceCollection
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
                    'mobile' => $item->mobile,
                    'home_size' => $item->home_size,
                    'home_family' => $item->home_family,
                    'home_parking' => $item->home_parking,
                    'home_store' => $item->home_store,
                    'home_room' => $item->home_room,
                    'home_type' => $item->home_type
                ];
            })
        ];
    }
}
