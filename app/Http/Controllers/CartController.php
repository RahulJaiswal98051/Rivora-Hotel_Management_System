<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;


class CartController extends Controller
{
/**
 * Show the cart page.
 *
 * @return \Illuminate\View
 */

    public function index()
    {
        $cart = session()->get('cart', []);
        $table_number = session('table_number');
        $currentOrders = $table_number ? Order::where('table_number', $table_number)
            ->where('status', 'pending')
            ->with('orderItems.menu')
            ->latest()
            ->get() : collect();
        return view('cart.index', compact('cart', 'currentOrders'));
    }

    
    public function add($id)
    {
        $product = Menu::findOrFail($id);

        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1
            ];
        }

        session()->put('cart', $cart);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Item added to cart',
                'cartCount' => count($cart)
            ]);
        }

        return back()->with('success', 'Item added to cart');
    }

public function update(Request $request, $id)
{
    $cart = session()->get('cart');

    if(isset($cart[$id])) {
        $cart[$id]['quantity'] = $request->quantity;
        session()->put('cart', $cart);
    }

    return back();
}

public function remove($id)
{
    $cart = session()->get('cart');

    if(isset($cart[$id])) {
        unset($cart[$id]);
        session()->put('cart', $cart);
    }

    return back();
}

public function checkout(Request $request)
{
    $cart = session()->get('cart');

    if(!$cart){
        return back()->with('error','Cart is empty');
    }

    $table_number = session()->get('table_number');

    if(!$table_number) {
        return back()->with('error', 'No table selected. Please scan the QR code on your table before ordering.');
    }

    $total = 0;

    foreach($cart as $item){
        $total += $item['price'] * $item['quantity'];
    }

$order = Order::create([
        'table_number' => $table_number,
        'total_amount' => $total,
        'status' => 'pending'
    ]);

    foreach($cart as $id => $item){
        OrderItem::create([
            'order_id' => $order->id,
            'menu_id' => $id,
            'quantity' => $item['quantity']
        ]);
    }

    session()->forget('cart');
    session()->forget('table_number'); // Optionally clear the table number after order, or keep it. Let's keep it in case they order more later, actually wait, no, let's keep it.
    // Re-set it back so they don't have to scan again if they want to add more to their order right away!
    session()->put('table_number', $table_number);

    return redirect()->route('thankyou', $order->id)->with('success', 'Order #' . $order->id . ' placed successfully for Table ' . $table_number . '!');
}

}
