<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = session('user_id');
        $applications = Order::with('course')->where('user_id', $userId)->get();
        $reviews = Review::with('application.course')->where('user_id', $userId)->get();

        return view('dashboard.index', compact('orders', 'reviews'));
    }
}