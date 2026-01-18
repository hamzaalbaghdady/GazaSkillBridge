<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateEmployerProfileRequest;
use App\Http\Requests\Api\V1\UpdateJobSeekerProfileRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Resources\Api\V1\ProfileResource;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = $request->user();
        $validated = $this->getValidatedProfileDate($request, $user->role->value);
        $user->profile()->update($validated);

        return response()->json([
            'message' => 'Profile updated successfully.',
            'data' => new UserResource($user->refresh()),
        ], 200);
    }
    public function show(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'data' => new ProfileResource($user->refresh()->profile) ,
        ], 200);
    }

    protected function getValidatedProfileDate(Request $request, String $role)
    {
        if($role === 'employer') {
            return app(UpdateEmployerProfileRequest::class)->validated();
        } elseif($role === 'job_seeker') {
            return app(UpdateJobSeekerProfileRequest::class)->validated();
        } else {
            abort(403, 'Unauthorized Role!');
        }
    }
}
