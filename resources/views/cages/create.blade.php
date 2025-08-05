@extends('layouts.app')

@section('title', 'Создать клетку - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Создать клетку</h1>
            <a href="{{ route('cages.index') }}" class="btn btn-secondary">
                ← Назад к списку
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0">Информация о клетке</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('cages.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Название клетки *</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                            id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="capacity" class="form-label">Вместимость (количество животных) *</label>
                    <input type="number" class="form-control @error('capacity') is-invalid @enderror" 
                            id="capacity" name="capacity" value="{{ old('capacity') }}" min="1" required>
                    @error('capacity')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">
                        ➕ Создать клетку
                    </button>
                    <a href="{{ route('cages.index') }}" class="btn btn-secondary">
                        Отмена
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection 