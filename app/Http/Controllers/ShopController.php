<?php

namespace App\Http\Controllers;

use App\Prototype\Cart;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function cart(Request $request)
    {
        if ($key = $request->query('add')) {
            $added = $this->cart->add($key);

            return redirect(lroute('cart'))->with('added', $added['title'] ?? null);
        }

        if ($request->query('state') === 'empty') { // lets /prototype open the empty cart
            $this->cart->clear();
        }

        return view('pages.cart', ['cart' => $this->cart]);
    }

    public function remove(Request $request)
    {
        $this->cart->remove((string) $request->input('key'));

        return redirect(lroute('cart'));
    }

    public function coupon(Request $request)
    {
        $problem = $this->cart->applyCoupon((string) $request->input('coupon'));

        return redirect(lroute('cart'))->withInput()->with('coupon_error', $problem);
    }

    public function checkout(Request $request)
    {
        if ($key = $request->query('add')) { // buy now: straight to payment
            $this->cart->add($key);
        }

        return $this->cart->count() ? view('pages.checkout', ['cart' => $this->cart]) : redirect(lroute('cart'));
    }

    public function result(Request $request)
    {
        $status = $request->route('status');
        $items = $this->cart->items();
        if ($status === 'success') {
            // Keep the receipt readable after a refresh, then empty the cart.
            $items->isEmpty() || session(['last_order' => $items->all(), 'last_total' => $this->cart->total()]);
            $this->cart->clear();
            $items = collect(session('last_order', []));
        }

        return view('pages.order-result', ['status' => $status, 'items' => $items, 'total' => $status === 'success' ? session('last_total', 0) : $this->cart->total()]);
    }
}
