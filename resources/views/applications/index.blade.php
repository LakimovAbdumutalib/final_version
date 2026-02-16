@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Список заявок</h1>
    <a href="{{ route('applications.create') }}" class="btn btn-success">Создать новую</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('applications.index') }}" class="row g-3">
            <div class="col-md-3">
                <input type="text" name="inn" class="form-control" placeholder="ИНН" value="{{ request('inn') }}">
            </div>
            <div class="col-md-3">
                <select name="product_type" class="form-select">
                    <option value="">Все продукты</option>
                    <option value="card" {{ request('product_type') == 'card' ? 'selected' : '' }}>Карта</option>
                    <option value="deposit" {{ request('product_type') == 'deposit' ? 'selected' : '' }}>Депозит</option>
                    <option value="credit" {{ request('product_type') == 'credit' ? 'selected' : '' }}>Кредит</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Все статусы</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Черновик</option>
                    <option value="submitted" {{ request('status') == 'submitted' ? 'selected' : '' }}>Подано</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">Фильтровать</button>
            </div>
        </form>
    </div>
</div>

<table class="table table-striped table-hover bg-white shadow-sm">
    <thead>
        <tr>
            <th>ФИО</th><th>ИНН</th><th>Тип</th><th>Статус</th><th>Дата создания</th><th>Действия</th>
        </tr>
    </thead>
    <tbody>
        @foreach($applications as $app)
        <tr>
            <td>{{ $app->customer_full_name }}</td>
            <td>{{ $app->inn }}</td>
            <td>{{ $app->product_type }}</td>
            <td>
                <span class="badge {{ $app->status === 'draft' ? 'bg-secondary' : 'bg-success' }}">
                    {{ $app->status }}
                </span>
            </td>
            <td>{{ $app->created_at->format('d.m.Y') }}</td>
            <td>
                @if($app->status === 'draft')
                    <a href="{{ route('applications.edit', $app->id) }}" class="btn btn-sm btn-outline-primary">Редактировать</a>
                    <form action="{{ route('applications.submit', $app->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-sm btn-success">Подать заявку</button>
                    </form>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center mt-4">
    {{ $applications->appends(request()->query())->links() }}
</div>
@endsection