<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class UserService
{
    public function updateProfile(User $user, array $data): User
    {
        $user->update($data);
        return $user->refresh();
    }

    public function updateEmail(User $user, string $newEmail): void
    {
        $oldEmail = $user->email;

        $user->forceFill([
            'email' => $newEmail,
            'email_verified_at' => null,
        ])->save();

        // Todo:
        // $user->sendEmailVerificationNotification();

        // Optional: notify old email
        // Mail::to($oldEmail)->send(new EmailChangedNotification($user));
    }

    public function updatePassword(User $user, string $oldPassword, string $newPassword): bool
    {
        if (!Hash::check($oldPassword, $user->password)) {
            return false;
        }

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        $user->tokens()->delete();

        return true;
    }
}
