<?php

namespace App\Prototype;

use Illuminate\Support\Collection;

/** The cart, kept in the session as a list of product keys. See Content::product(). */
class Cart
{
    private const COUPONS = ['WELCOME10' => 10, 'OLD5' => null]; // percent; null = expired

    public function __construct(private Content $content) {}

    public function items(): Collection
    {
        return collect(session('cart', []))->map(fn ($key) => $this->content->product($key))->filter()->values();
    }

    public function count(): int
    {
        return count(session('cart', []));
    }

    public function add(string $key): ?array
    {
        if ($product = $this->content->product($key)) {
            // One plan of each kind: a new simulator or access plan replaces the old one.
            $family = in_array(strtok($key, ':'), ['bundle', 'access', 'sim'], true) ? substr($key, 0, strrpos($key, ':') + 1) : null;
            session(['cart' => collect(session('cart', []))->reject(fn ($k) => $k === $key || ($family && str_starts_with($k, $family)))->push($key)->values()->all()]);
        }

        return $product;
    }

    public function remove(string $key): void
    {
        session(['cart' => array_values(array_diff(session('cart', []), [$key]))]);
    }

    public function clear(): void
    {
        session()->forget(['cart', 'coupon']);
    }

    /** Returns null when the code works, otherwise the language key of the problem. */
    public function applyCoupon(string $code): ?string
    {
        $code = strtoupper(trim($code));
        if (! array_key_exists($code, self::COUPONS)) {
            return 'shop.cart.coupon_bad';
        }
        if (self::COUPONS[$code] === null) {
            return 'shop.cart.coupon_old';
        }
        session(['coupon' => $code]);

        return null;
    }

    public function coupon(): ?string
    {
        return session('coupon');
    }

    public function subtotal(): int
    {
        return $this->items()->sum('price');
    }

    public function discount(): int
    {
        return $this->coupon() ? (int) round($this->subtotal() * self::COUPONS[$this->coupon()] / 100) : 0;
    }

    public function total(): int
    {
        return $this->subtotal() - $this->discount();
    }
}
