<?php

namespace App\Http\Middleware;

use App\Prototype\State;
use Closure;
use Illuminate\Http\Request;

/** PROTOTYPE ONLY. Lets links open a page in a chosen state: ?as=student&campaign=off&notices=popup */
class PrototypeParams
{
    public function handle(Request $request, Closure $next)
    {
        foreach (['as' => 'role', 'campaign' => 'campaign', 'notices' => 'notices'] as $param => $key) {
            if ($request->isMethod('GET') && in_array($request->query($param), State::OPTIONS[$key], true)) {
                session(["prototype.$key" => $request->query($param)]);
            }
        }

        if ($settings = session('admin.settings')) {
            config([
                'academy.contact' => [...config('academy.contact'), ...$settings['contact']],
                'academy.simulators' => $settings['simulators'],
                'academy.protect' => $settings['protect'],
                'academy.auto_language' => $settings['auto'],
            ]);
        }

        return $next($request);
    }
}
