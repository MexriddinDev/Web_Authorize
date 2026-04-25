<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ApiTokenController extends Controller
{
    public function issue(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:255'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Login yoki parol noto‘g‘ri.'],
            ]);
        }

        if ($user->status !== 'active') {
            return response()->json(['message' => 'Hisob faol emas.'], 403);
        }

        if (! $user->hasVerifiedEmail()) {
            return response()->json(['message' => 'Email tasdiqlanmagan.'], 403);
        }

        $token = $user->createToken(
            $request->device_name,
            $this->abilitiesFor($user)
        )->plainTextToken;

        return response()->json([
            'token' => $token,
            'abilities' => $this->abilitiesFor($user),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'token_name' => ['required', 'string', 'max:255'],
        ]);

        $token = $request->user()->createToken(
            $request->token_name,
            $this->abilitiesFor($request->user())
        )->plainTextToken;

        return back()->with('api_token', $token);
    }

    public function destroy(Request $request, int $tokenId)
    {
        $request->user()->tokens()->where('id', $tokenId)->delete();

        return back()->with('status', 'Token bekor qilindi.');
    }

    protected function abilitiesFor(User $user): array
    {
        if ($user->hasRole('admin')) {
            return ['courses.view', 'courses.create', 'courses.update', 'courses.delete', 'users.view', 'users.update'];
        }

        if ($user->hasRole('teacher')) {
            return ['courses.view', 'courses.create', 'courses.update', 'courses.delete'];
        }

        return ['courses.view'];
    }
}
