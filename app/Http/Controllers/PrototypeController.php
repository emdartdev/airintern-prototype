<?php

namespace App\Http\Controllers;

use App\Prototype\State;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/** PROTOTYPE ONLY. The list of screens, the design system page and the control bar. */
class PrototypeController extends Controller
{
    public function index(Request $request)
    {
        $lang = array_key_exists((string) $request->query('lang'), config('academy.locales')) ? $request->query('lang') : 'en';
        $groups = array_map(fn ($rows) => array_map(function ($row) use ($lang) {
            [$route, $params, $role, $states] = $row;

            return [
                'role' => $role,
                'url' => lroute($route, [...$params, 'as' => $role], $lang),
                'states' => array_map(function ($state) use ($route, $params, $role, $lang) {
                    if (isset($state[0])) { // [route parameters, query]
                        return lroute($route, [...$state[0], 'as' => $role, ...$state[1]], $lang);
                    }
                    $keep = isset($state['route']) && ! str_starts_with($state['route'], 'admin.') ? [] : $params;

                    return lroute($state['route'] ?? $route, [...$keep, 'as' => $role, ...Arr::except($state, 'route')], $lang);
                }, $states),
            ];
        }, $rows), require resource_path('prototype/screens.php'));

        return view('prototype.index', compact('groups', 'lang'));
    }

    public function design()
    {
        return view('prototype.design', [
            'tokens' => json_decode(file_get_contents(base_path('design/tokens.json')), true),
            'icons' => array_map(fn ($file) => basename($file, '.svg'), glob(resource_path('svg/icons/*.svg'))),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(
            collect(State::OPTIONS)->map(fn ($values) => ['sometimes', Rule::in($values)])->all()
        );

        foreach ($data as $key => $value) {
            session(["prototype.$key" => $value]);
        }

        // Choosing a notice state again brings closed notices back.
        return isset($data['notices']) ? back()->withoutCookie('aia_closed_notices') : back();
    }
}
