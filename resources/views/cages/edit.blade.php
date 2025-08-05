@extends('layouts.app')

@section('title', 'Изменить клетку - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>{{ $cage->name }}</h1>
            <a href="{{ route('cages.show', $cage) }}" class="btn btn-secondary">
                ← Назад к клетке
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Информация о клетке</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('cages.update', $cage) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Название клетки</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $cage->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="capacity" class="form-label">Вместимость (количество животных)</label>
                        <input type="number" class="form-control @error('capacity') is-invalid @enderror" 
                               id="capacity" name="capacity" value="{{ old('capacity', $cage->capacity) }}" 
                               min="{{ $cage->animals_count }}" required>
                        @error('capacity')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            Сохранить
                        </button>
                        <a href="{{ route('cages.show', $cage) }}" class="btn btn-secondary">
                            Отмена
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Текущее состояние</h5>
            </div>
            <div class="card-body">
                <p><strong>Название:</strong> {{ $cage->name }}</p>
                <p><strong>Текущая вместимость:</strong> {{ $cage->capacity }} животных</p>
                <p><strong>Животных в клетке:</strong> {{ $cage->animals_count }}</p>
                <p><strong>Свободных мест:</strong> {{ $cage->available_space }}</p>
            </div>
        </div>
    </div>
</div>
@endsection 