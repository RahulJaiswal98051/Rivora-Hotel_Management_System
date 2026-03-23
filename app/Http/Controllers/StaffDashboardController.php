<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Table;
use App\Models\Menu;
use Illuminate\Http\Request;
use Carbon\Carbon;

class StaffDashboardController extends Controller
{
    /**
     * Display the staff dashboard.
     */
    public function index()
    {
        // Get today's date range
        $today = Carbon::today();
        $todayEnd = Carbon::today()->endOfDay();
        
        // Today's orders
        $todayOrders = Order::whereBetween('created_at', [$today, $todayEnd])->get();
        
        // Order statistics
        $pendingOrders = $todayOrders->where('status', 'pending')->count();
        $preparingOrders = $todayOrders->where('status', 'Preparing')->count();
        $servedOrders = $todayOrders->where('status', 'Served')->count();
        
        // Total revenue today
        $todayRevenue = $todayOrders->where('status', '!=', 'cancelled')->sum('total_amount');
        
        // All orders for today (for the orders table)
        $orders = Order::whereBetween('created_at', [$today, $todayEnd])
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Table statistics
        $totalTables = Table::count();
        $availableTables = Table::where('status', 'available')->count();
        
        // Recent orders (last 10)
        $recentOrders = Order::orderBy('created_at', 'desc')
            ->take(10)
            ->get();
        
        return view('staff.dashboard', compact(
            'pendingOrders',
            'preparingOrders',
            'servedOrders',
            'todayRevenue',
            'orders',
            'totalTables',
            'availableTables',
            'recentOrders'
        ));
    }

    /**
     * Display all orders for staff.
     */
    public function orders(Request $request)
    {
        $query = Order::query();
        
        // Default to today's orders
        $today = Carbon::today();
        $todayEnd = Carbon::today()->endOfDay();
        $query->whereBetween('created_at', [$today, $todayEnd]);
        
        // Apply filter if provided
        if ($request->has('filter')) {
            $filter = $request->filter;
            if ($filter === 'pending') {
                $query->where('status', 'pending');
            } elseif ($filter === 'preparing') {
                $query->where('status', 'Preparing');
            } elseif ($filter === 'served') {
                $query->where('status', 'Served');
            } elseif ($filter === 'cancelled') {
                $query->where('status', 'cancelled');
            }
        }
        
        $orders = $query->with('orderItems.menu')->orderBy('created_at', 'desc')->get();
        return view('staff.orders', compact('orders'));
    }

    /**
     * Update order status.
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    /**
     * Display tables for staff.
     */
    public function tables()
    {
        $tables = Table::orderBy('T_number', 'asc')->get();
        return view('staff.tables', compact('tables'));
    }

    /**
     * Update table status.
     */
    public function updateTableStatus(Request $request, $id)
    {
        $table = Table::findOrFail($id);
        $table->status = $request->status;
        $table->save();

        return redirect()->back()->with('success', 'Table status updated successfully!');
    }

    /**
     * Generate printable bill for specific order.
     */
    public function bill(Order $order)
    {
        $order->load('orderItems.menu');
        return view('staff.order-bill', compact('order'));
    }
}

