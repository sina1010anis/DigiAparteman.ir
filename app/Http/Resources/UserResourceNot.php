<?php

namespace App\Http\Resources;

use App\Models\Warning;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class UserResourceNot extends ResourceCollection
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
                    'warnings_not' => Warning::whereIn('id', $item->userWarning->pluck('warning_id'))->where('active', 'رفع نشده')->count(),
                    'warnings_yes' => Warning::whereIn('id', $item->userWarning->pluck('warning_id'))->where('active', 'رفع شده')->count(),
                ];
            })
        ];
    }
}
