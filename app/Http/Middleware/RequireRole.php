<?php

namespace App\Http\Middleware;

use App\Prototype\State;
use Closure;
use Illuminate\Http\Request;

/** PROTOTYPE ONLY. In production use the "auth" middleware and a gate for admins. */
class RequireRole
{
    public function __construct(private State $state) {}

    public function handle(Request $request, Closure $next, string $area)
    {
        $role = $this->state->role();

        return match (true) {
            $role === 'guest' => redirect(lroute('login'))->with('need_login', true),
            $area === 'admin' && $role !== 'admin' => redirect(lroute('student.dashboard')),
            $area === 'student' && $role === 'admin' => redirect(lroute('admin.overview')),
            default => $next($request),
        };
    }
}
