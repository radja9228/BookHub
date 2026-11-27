<?php

namespace App\Services;

use App\Models\Book;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class CartService
{
    public const COOKIE = 'bookhub_cart';

    public static function token(Request $request): string
    {
        $token = $request->cookie(self::COOKIE);

        if (! is_string($token) || strlen($token) !== 40) {
            $token = bin2hex(random_bytes(20));
        }

        return $token;
    }

    public static function cart(Request $request): Cart
    {
        $token = self::token($request);

        return Cart::query()->firstOrCreate(
            ['token' => $token],
            ['user_id' => auth()->id()]
        );
    }

    public static function items(Request $request): \Illuminate\Support\Collection
    {
        return self::cart($request)
            ->items()
            ->with('book.category')
            ->get()
            ->filter(fn (CartItem $item) => $item->book !== null)
            ->values();
    }

    public static function subtotal(\Illuminate\Support\Collection $items = null): int
    {
        $items ??= collect();

        return (int) $items->sum(fn (CartItem $item) => $item->book->price * $item->quantity);
    }

    public static function count(Request $request): int
    {
        return (int) self::items($request)->sum('quantity');
    }

    public static function cookie(string $token): Cookie
    {
        return Cookie::make(self::COOKIE, $token, 60 * 24 * 30, '/', null, false, true);
    }
}
