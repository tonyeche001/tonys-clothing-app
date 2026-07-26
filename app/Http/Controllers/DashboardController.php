<?php

namespace App\Http\Controllers;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller 
{

public function index()
{
    $totalRevenue = Order::sum('total_amount') ?? 0;
    $totalOrders = Order::count();
    $totalProducts = product::count();
    $lowStockProducts = product::where('stock', '<=', 5)->take(5)->get();
    return view('admin.dashboard', compact('totalRevenue','totalOrders','totalProducts','lowStockProducts'));
}
}

