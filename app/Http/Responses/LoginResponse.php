<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): JsonResponse|\Illuminate\Http\RedirectResponse
    {
        $user = $request->user();

        if ($request->wantsJson()) {
            return new JsonResponse(['two_factor' => false]);
        }

        if ($user?->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard.stats'));
        }

        if ($user?->hasRole('agent')) {
            return redirect()->intended(route('agent.dashboard'));
        }

        return redirect()->intended(route('bundles.public'));
    }
}
