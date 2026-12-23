<?php

namespace App\Prototype;

/**
 * Who is looking and what is switched on. The prototype bar writes these
 * values to the session. In production, role() comes from Auth.
 */
class State
{
    public const OPTIONS = [
        'role' => ['guest', 'student', 'completed', 'affiliate', 'admin'],
        'campaign' => ['on', 'off'],
        'notices' => ['image', 'popup', 'bar', 'off'],
    ];

    public function get(string $key): string
    {
        $value = session("prototype.$key");

        return in_array($value, self::OPTIONS[$key], true) ? $value : self::OPTIONS[$key][0];
    }

    public function role(): string
    {
        return $this->get('role');
    }

    public function isGuest(): bool
    {
        return $this->role() === 'guest';
    }

    public function campaignOn(): bool
    {
        return $this->get('campaign') === 'on';
    }

    /** "image" and "popup" show the bar together with that kind of popup. */
    public function showsNotice(string $type): bool
    {
        $state = $this->get('notices');

        return $state !== 'off' && ($type === 'bar' || $state !== 'bar');
    }
}
