<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use App\Services\AuthService;
use App\Traits\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use Response;
    protected AuthService $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(StoreUserRequest $request)
    {
        $validated = $request->validated();

        $data = $this->authService->register($validated);

        return $this->customResponse(
            'User Created Successfully, Verify your email now.',
            201,
            [
            'user' => new UserResource($data['user']),
            'profile' => $data['profile'],
            'token' => $data['token'],
        ]
        );
    }
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|max:32',
        ]);

        if(!Auth::attempt($validated)) {
            return $this->failed('Your credentials are incorrect.', 401);
        }

        $user = User::where('email', $validated['email'])->firstOrFail();
        $token = $user->createToken('token')->plainTextToken;

        return $this->customResponse('User logged in successfully.', 200, [
            'user' => new UserResource($user),
            'profile' => $user->profile,
            'token' => $token
        ]);
    }
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete(); // ALLISGOOD
        return $this->customResponse('Logged out successfully.');
    }
}
