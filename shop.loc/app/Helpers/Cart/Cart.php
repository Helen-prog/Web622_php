<?php

namespace App\Helpers\Cart;

use App\Models\Product;

class Cart{
    public static function hasProductInCart(int $productId){
        return session()->has("cart.$productId");
    }

    public static function add2Cart(int $productId, int $quantity = 1){
        $added = false;

        if(self::hasProductInCart($productId)){
            session(["cart.{$productId}.quantity" => session("cart.{$productId}.quantity") + $quantity]);
            $added = true;
        } else {
            $product = Product::find($productId);
            if($product){
                $new_product = [
                    'title' => $product->title,
                    'slug' => $product->slug,
                    'image' => $product->image,
                    'price' => $product->price,
                    'quantity' => $quantity
                ];
                session(["cart.{$productId}" => $new_product]);
                $added = true;
            }
        }
        return $added;
    }

    public static function getCart(){
        return session('cart') ?: [];
    }

    public static function getCartQuantityItems(){
        return count(self::getCart());
    }

    public static function getCartQuantityTotal(){
        $cart = self::getCart();
        return array_sum(array_column($cart, 'quantity'));
    }

    public static function getCartTotal(){
        $total = 0;
        $cart = self::getCart();

        foreach($cart as $item){
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public static function removeProductFromCart(int $productId){
        if(self::hasProductInCart($productId)){
            session()->forget("cart.{$productId}");
            return true;
        }
        return false;
    }

    public static function updateItemQuantity(int $productId, int $quantity){
        if(!self::hasProductInCart($productId)){
            return false;
        }

        if($quantity <= 0){
            return self::removeProductFromCart($productId);
        }

        session(["cart.{$productId}.quantity" => $quantity]);
        return true;
    }

    public static function updateItemQuantity1(int $productId, int $quantity){
        $update = false;
        if(self::hasProductInCart($productId)){
            session(["cart.{$productId}.quantity" => $quantity]);
            $update = true;
        }
        return $update;
    }

    public static function clearCart(){
        session()->forget('cart');
    }
}