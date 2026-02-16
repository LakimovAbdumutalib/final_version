@extends('layouts.app')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 600px;">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Редактирование заявки #{{ $application->id }}</h5>
        <a href="{{ route('applications.index') }}" class="btn btn-sm btn-outline-secondary">Назад</a>
    </div>
    <div class="card-body">
       
        <form action="{{ route('applications.update', $application->id) }}" method="POST">
            @csrf
            @method('PUT') 

            <div class="mb-3">
                <label class="form-label">ФИО клиента</label>
                <input type="text" name="customer_full_name" 
                       class="form-control @error('customer_full_name') is-invalid @enderror" 
                       value="{{ old('customer_full_name', $application->customer_full_name) }}">
                @error('customer_full_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">ИНН (обязательно)</label>
                <input type="text" name="inn" 
                       class="form-control @error('inn') is-invalid @enderror" 
                       value="{{ old('inn', $application->inn) }}">
                @error('inn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Тип продукта</label>
                <select name="product_type" class="form-select @error('product_type') is-invalid @enderror">
                    <option value="card" {{ old('product_type', $application->product_type) == 'card' ? 'selected' : '' }}>Карта</option>
                    <option value="deposit" {{ old('product_type', $application->product_type) == 'deposit' ? 'selected' : '' }}>Депозит</option>
                    <option value="credit" {{ old('product_type', $application->product_type) == 'credit' ? 'selected' : '' }}>Кредит</option>
                </select>
                @error('product_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Сумма (обязательно для депозита/кредита)</label>
                <input type="number" step="0.01" name="amount" 
                       class="form-control @error('amount') is-invalid @enderror" 
                       value="{{ old('amount', $application->amount) }}">
                <div class="form-text text-muted">Для продукта "карта" сумма должна оставаться пустой.</div>
                @error('amount') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Комментарий сотрудника</label>
                <textarea name="employee_comment" rows="3" 
                          class="form-control @error('employee_comment') is-invalid @enderror">{{ old('employee_comment', $application->employee_comment) }}</textarea>
                @error('employee_comment') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary">Обновить черновик</button>
            </div>
        </form>
    </div>
    <div class="card-footer text-muted small">
        Статус заявки: <strong>{{ $application->status }}</strong> 
    </div>
</div>
@endsection