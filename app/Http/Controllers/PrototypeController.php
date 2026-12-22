<?php

namespace App\Http\Controllers;

use App\Prototype\State;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PrototypeController extends Controller
{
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
