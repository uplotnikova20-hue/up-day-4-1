<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Course;
use App\Http\Requests\StoreOrderRequest;

class OrderController extends Controller
{
    public function create()
    {
        $courses = Course::all();
        return view('orders.create', compact('courses'));
    }

    public function store(StoreOrderRequest $request)
    {
        Order::create([
            'user_id' => session('user_id'),
            'course_id' => $request->course_id,
            'start_date' => $request->start_date,
            'payment_method' => $request->payment_method,
            'status' => 'new',
        ]);

        return redirect()->route('dashboard')->with('success', 'Заявка успешно отправлена');
    }
}