@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-white text-center"><h3>Новая заявка</h3></div>
    <div class="card-body">
        <form action="{{ route('applications.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">ФИО клиента</label>
                <input type="text" name="customer_full_name" class="form-control" value="{{ old('customer_full_name') }}">
            </div>
            <div class="mb-3">
                <label class="form-label">ИНН (обязательно)</label>
                <input type="text" name="inn" class="form-control @error('inn') is-invalid @enderror">
                @error('inn') <div class="invalid-feedback">{{ $message }}</div> @enderror {{-- [cite: 90] --}}
            </div>
            <div class="mb-3">
                <label class="form-label">Тип продукта </label>
                <select name="product_type" class="form-select">
                    <option value="card">Карта</option>
                    <option value="deposit">Депозит</option>
                    <option value="credit">Кредит</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Сумма (для депозита/кредита) </label>
                <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror">
                @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Комментарий</label>
                <textarea name="employee_comment" class="form-control"></textarea>
            </div>
            <button type="submit" class="btn btn-primary w-100">Создать как черновик</button>
        </form>
    </div>
</div>
@endsection