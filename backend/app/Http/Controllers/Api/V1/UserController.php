<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\UpdateEmailRequest;
use App\Http\Requests\Api\V1\UpdatePasswordRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Traits\Response;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    use Response;

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return new UserResource($user);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $validated = $request->validated();
        $user->update($validated);
        $user=new UserResource($user->refresh());
        return $this->updated();
    }

    /**
     * Update the email.
     */
    public function updateEmail(UpdateEmailRequest $request, User $user)
    {
        $validated = $request->validated();
        $oldEmail = $user->email;
        
        $user->email = $request->email; 
        $user->email_verified_at = null; 
        $user->save();

        // Send verification to new email 
        // $user->sendEmailVerificationNotification(); 
        // Notify old email 
        // Mail::to($oldEmail)->send(new EmailChangedNotification($user)); 

        return $this->updated('Email updated. Please verify your new email address.');    
    }

    /**
     * Update the password.
     */
    public function updatePassword(UpdatePasswordRequest $request, User $user)
    {
        $validated = $request->validated();
        $oldPass = $user->password;

        if($oldPass===encrypt($request->old_password)){
            $user->password = $request->new_password; 
            $user->save();
            
            // Notify user email 
            // Mail::to($user->email)->send(new EmailChangedNotification($user)); 

            return $this->updated('Email updated. Please verify your new email address.');  
        }
        
        return $this->customResponse('Your credintels are incorrect!', 403);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return $this->deleted();
    }
}
