<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserAvatarService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UserAvatarController extends Controller
{
    /**
     * Sajikan foto avatar pengguna terautentikasi dari cache/upstream secara privat
     * agar email staf dan CSP tetap aman di balik origin aplikasi sendiri.
     */
    public function show(Request $request, User $user, UserAvatarService $service): Response
    {
        $actor = $request->user();

        abort_unless($actor !== null && ($actor->isAdmin() || $actor->is($user)), 403);

        $avatar = $service->resolve($user);

        return response($avatar['body'], 200, [
            'Content-Type' => $avatar['mime'],
            'X-Avatar-Source' => $avatar['source'],
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, max-age=1800',
        ]);
    }
}
