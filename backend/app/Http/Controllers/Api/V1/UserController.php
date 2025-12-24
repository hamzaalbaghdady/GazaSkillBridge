<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateEmailRequest;
use App\Http\Requests\Api\V1\UpdatePasswordRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Services\UserService;
use App\Traits\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use Response;

    /**
     * Display the specified resource.
     */
    public function show(Request $request)
    {
        $user=$request->user();
        $this->authorize('view', $user);
        return new UserResource($user);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, UserService $service)
    {
        $user=$request->user();
        $this->authorize('update', $user);

        $updatedUser = $service->updateProfile($user, $request->validated());

        return $this->updated(
            'Profile updated successfully.',
            new UserResource($updatedUser)
        );
    }

    /**
     * Update the email.
     */
    public function updateEmail(UpdateEmailRequest $request, UserService $service)
    {
        $validated = $request->validated();
        $user=$request->user();
       
        $service->updateEmail($user, $request->validated()['email']);

        return $this->updated('Email updated. Please verify your new email address.');    
    }

    /**
     * Update the password.
     */
    public function updatePassword(UpdatePasswordRequest $request, UserService $service)
    {
        $user=$request->user();
        $this->authorize('updatePassword', $user);

    if (!$service->updatePassword($user, $request->old_password, $request->new_password)) { 
        return $this->customResponse('Your credentials are incorrect!', 403); 
    }
        return $this->updated('Password updated successfully.');  
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        $user=$request->user();
        $this->authorize('delete', $user);

        $user->delete();
        return $this->deleted('Account deactivated successfully.');
    }
}
