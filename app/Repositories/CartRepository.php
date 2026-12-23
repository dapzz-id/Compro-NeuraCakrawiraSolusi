<?php

namespace App\Repositories;

use App\Models\Cart;

class CartRepository
{
    public function getByUserId(string $userId)
    {
        return Cart::with(['service', 'servicePlan'])->where('user_id', $userId)->get();
    }

    public function clearByUserId(string $userId)
    {
        return Cart::where('user_id', $userId)->delete();
    }

    public function add(array $data)
    {
        return Cart::create($data);
    }

    public function find(string $id)
    {
        return Cart::find($id);
    }

    public function delete(Cart $cart)
    {
        return $cart->delete();
    }
}
