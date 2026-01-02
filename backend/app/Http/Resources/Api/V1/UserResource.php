<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'phone' => $this->phone,
            'email' => $this->email,
            'status' => $this->status,
            'date_of_birth' => $this->date_of_birth,
            'country' => $this->country,
            'city' => $this->city,
            'role' => $this->role,
            'image_url' => $this->image_url,
            'profile_id' => $this->profile_id,
            'profile' => $this->profile,
        ];
    }
}
