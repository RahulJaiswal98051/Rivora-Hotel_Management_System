<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        // Fetch all orders with newest first
        $orders = Order::orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function thankyou(Order $order)
    {
        // Eager load order items and menu for summary
        $order->load('orderItems.menu');
        return view('thankyou', compact('order'));
    }


}
