<?php
// app/Helpers/CartHelper.php

use App\Models\Cart;

if (!function_exists('getCartCount')) {
    function getCartCount()
    {
        $cart = new Cart();
        return $cart->count();
    }
}

if (!function_exists('getCartTotal')) {
    function getCartTotal()
    {
        $cart = new Cart();
        return $cart->formattedTotal();
    }
}