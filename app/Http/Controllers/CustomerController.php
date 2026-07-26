<?php

namespace App\Http\Controllers;
use App\Models\Order;

use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index() {
        $customers = Order::selectRaw('customer_name,customer_email,customer_phone,COUNT(*) as total_orders, SUM(total_amount) as total_spent, MAX(created_at) as last_order_date')
        ->groupBy('customer_name', 'customer_email','customer_phone')
        ->orderByDesc('last_order_date')
        ->get();
        return view('admin.customer.index',compact('customers'));
    }
    public function show($email) {
        $orders = Order::where('customer_email', $email)->latest()->get();
        $customers = $orders->first();
        return view('admin.customer.show',compact('customers','orders'));

    }
}
