<?php

namespace App\Http\Resources\Api\V1;

use App\Enums\Role;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        if($this->user->role === Role::JobSeeker) {
            return[
                'User_id' => $this->user->id,
                'profile_id' => $this->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'title' => $this->title,
                'experience_level' => $this->experience_level,
                'bio' => $this->bio,
                'skills' => $this->skills,
                'languages' => $this->languages,
                'educations' => $this->educations,
            ];
        }

        if($this->user->role === Role::Employer) {
            return[
                'User_id' => $this->user->id,
                'profile_id' => $this->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'company_name' => $this->company_name,
                'industry' => $this->industry,
                'website' => $this->website,
                'links' => $this->links,
                'about' => $this->about,
            ];
        }

        return[
                'User_id' => $this->user->id,
                'profile_id' => $this->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
        ];
    }
}
