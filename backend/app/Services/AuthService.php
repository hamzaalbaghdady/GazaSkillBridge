<?php

namespace App\Services;

use App\Enums\Role;
use App\Models\EmployerProfile;
use App\Models\JobSeekerProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {

            $user = User::create($data);

            $profile = match ($user->role) {
                Role::Employer  => EmployerProfile::create(),
                Role::JobSeeker => JobSeekerProfile::create(),
                default => null,
            };

            if ($profile) {
                $user->profile()->associate($profile);
                $user->save();
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user'    => $user->load('profile'),
                'profile' => $profile,
                'token'   => $token,
            ];
        });
    }

}
