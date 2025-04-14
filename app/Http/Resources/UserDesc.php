<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserDesc extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'id' => $this->id,
            'mobile' => $this->mobile,
            'home_size' => $this->home_size,
            'home_room' => $this->home_room,
            'home_family' => $this->home_family,
            'home_parking' => $this->home_parking,
            'home_type' => $this->home_type,
            'home_store' => $this->home_store,
            'role' => $this->role->name,
            'create' => dateFa($this->created_at),
            'roles' => new RoleUserDesc($this->roles),
            'new_role' => newRole($this->id),
            'all_role' => RoleAll()->where('id', '!=', $this->role_id)->where('id', '!=', 8)

        ];
    }
}
