<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Order;
class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }
    public function show(Order $order)
    {
        $order->load('items');
        return view('admin.orders.show',compact('order'));
    }
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);
        $order->update(['status' => $request->status]);
        return redirect()->back()->with('success', 'Order status updated');

    }
}
