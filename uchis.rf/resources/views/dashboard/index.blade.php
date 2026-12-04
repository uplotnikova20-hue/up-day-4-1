@extends('welcome')
@yield('title', 'Личный кабинет')
@section('content')
<h2 class="mb-4">Личный кабинет</h2>

<a href="{{ route('order.create') }}" class="btn btn-success mb-4">
    <i class="bi bi-plus-circle"></i> Оформить новую заявку
</a>

<div class="card mb-4">
    <div class="card-header bg-white"><h5 class="mb-0">Мои заявки</h5></div>
    <div class="card-body">
        @forelse($orders as $order)
            <div class="border rounded p-3 mb-2">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $order->course->title }}</strong><br>
                        <small class="text-muted">
                            Начало: {{ \Carbon\Carbon::parse $order->start_date)->format('d.m.Y') }} |
                            Оплата: {{ ['card'=>'Карта','cash'=>'Наличные','invoice'=>'Счёт'] $order->payment_method] }}
                        </small>
                    </div>
                    <span class="badge status-{{ $order->status }}">
                        {{ ['new'=>'Новая','in_progress'=>'Идет обучение','completed'=>'Обучение завершено'] $order->status] }}
                    </span>
                </div>
                @if $order->status === 'completed' && $order->reviews->isEmpty())
                    <hr>
                    <form action="{{ route('review.store') }}" method="POST" class="mt-2">
                        @csrf
                        <input type="hidden" name $order_id" value="{{ $order->id }}">
                        <div class="mb-2">
                            <textarea name="text" class="form-control" placeholder="Ваш отзыв (мин. 10 символов)" required></textarea>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <select name="rating" class="form-select w-auto">
                                <option value="5">5</option>
                                <option value="4">4</option>
                                <option value="3">3</option>
                                <option value="2">2</option>
                                <option value="1">1</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Оставить отзыв</button>
                        </div>
                    </form>
                @endif
            </div>
        @empty
            <p class="text-muted">У вас пока нет заявок.</p>
        @endforelse
    </div>
</div>

@if($reviews->isNotEmpty())
<div class="card">
    <div class="card-header bg-white"><h5 class="mb-0">Мои отзывы</h5></div>
    <div class="card-body">
        @foreach($reviews as $review)
            <div class="border rounded p-3 mb-2">
                <strong>{{ $review->application->course->title }}</strong>
                <span class="badge bg-warning text-dark">{{ $review->rating }}</span>
                <p class="mb-0 mt-2">{{ $review->text }}</p>
                <small class="text-muted">{{ $review->created_at->format('d.m.Y H:i') }}</small>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection