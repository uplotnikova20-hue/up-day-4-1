@extends('welcome')
@section('title', 'Панель администратора')
@section('content')
<h2 class="mb-4">Панель администратора — Заявки</h2>

<div class="card">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Пользователь</th>
                    <th>Курс</th>
                    <th>Дата начала</th>
                    <th>Оплата</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->fio }}<br><small class="text-muted">{{ $order->user->login }}</small></td>
                    <td>{{ $order->course->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($order->start_date)->format('d.m.Y') }}</td>
                    <td>{{ ['card'=>'Карта','cash'=>'Наличные','invoice'=>'Счёт'][$order->payment_method] }}</td>
                    <td>
                        <span class="badge status-{{ $order->status }}">
                            {{ ['new'=>'Новая','in_progress'=>'Идет обучение','completed'=>'Обучение завершено'][$order->status] }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.orderlication.status', $order->id) }}" method="POST" class="d-flex gap-1">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select form-select-sm">
                                <option value="new" {{ $order->status=='new'?'selected':'' }}>Новая</option>
                                <option value="in_progress" {{ $order->status=='in_progress'?'selected':'' }}>Идет обучение</option>
                                <option value="completed" {{ $order->status=='completed'?'selected':'' }}>Обучение завершено</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Изменить</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">Заявок пока нет</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection