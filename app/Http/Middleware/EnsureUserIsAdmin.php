<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Hanya user ber-role admin dan aktif yang boleh masuk area /admin. */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('admin.login');
        }

        abort_unless($user->isAdmin() && $user->is_active, 403, 'Halaman ini khusus admin.');

        return $next($request);
    }
}
