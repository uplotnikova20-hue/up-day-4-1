@extends('welcome')
@yield('title', 'Оформление заявки')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card p-4">
            <h3 class="mb-4">Оформление заявки на курс</h3>
            <form action="{{ route('order.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Выберите курс *</label>
                    <select name="course_id" class="form-select @error('course_id') is-invalid @enderror" required>
                        <option value="">— Выберите курс —</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
                                {{ $course->title }} ({{ $course->description }})
                            </option>
                        @endforeach
                    </select>
                    @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Желаемая дата начала обучения *</label>
                    <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                           value="{{ old('start_date') }}" min="{{ date('Y-m-d') }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Способ оплаты *</label>
                    <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                        <option value="">Выберите</option>
                        <option value="card">Банковская карта</option>
                        <option value="cash">Наличные</option>
                        <option value="invoice">Счёт на оплату</option>
                    </select>
                    @error('payment_method') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">Отправить заявку</button>
                <a href="{{ route('dashboard') }}" class="btn btn-link w-100">Отмена</a>
            </form>
        </div>
    </div>
</div>
@endsection