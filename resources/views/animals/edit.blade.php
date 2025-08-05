@extends('layouts.app')

@section('title', 'Изменить животное - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>✏️ Изменить животное: {{ $animal->name }}</h1>
            <a href="{{ route('animals.show', $animal) }}" class="btn btn-secondary">
                ← Назад к животному
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Информация о животном</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('animals.update', $animal) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="species" class="form-label">Вид животного *</label>
                        <input type="text" class="form-control @error('species') is-invalid @enderror" 
                               id="species" name="species" value="{{ old('species', $animal->species) }}" required>
                        @error('species')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Имя животного *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $animal->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="age" class="form-label">Возраст (лет) *</label>
                        <input type="number" class="form-control @error('age') is-invalid @enderror" 
                               id="age" name="age" value="{{ old('age', $animal->age) }}" min="0" required>
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $animal->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="cage_id" class="form-label">Клетка *</label>
                        <select class="form-select @error('cage_id') is-invalid @enderror" 
                                id="cage_id" name="cage_id" required>
                            <option value="">Выберите клетку</option>
                            @foreach($cages as $cage)
                                <option value="{{ $cage->id }}" 
                                        {{ old('cage_id', $animal->cage_id) == $cage->id ? 'selected' : '' }}
                                        {{ !$cage->hasAvailableSpace() && $cage->id != $animal->cage_id ? 'disabled' : '' }}>
                                    {{ $cage->name }} 
                                    ({{ $cage->animals_count }}/{{ $cage->capacity }})
                                    {{ !$cage->hasAvailableSpace() && $cage->id != $animal->cage_id ? '- заполнена' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('cage_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            ✏️ Обновить животное
                        </button>
                        <a href="{{ route('animals.show', $animal) }}" class="btn btn-secondary">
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
                <h5 class="card-title mb-0">📋 Текущая информация</h5>
            </div>
            <div class="card-body">
                <p><strong>Имя:</strong> {{ $animal->name }}</p>
                <p><strong>Вид:</strong> {{ $animal->species }}</p>
                <p><strong>Возраст:</strong> {{ $animal->age }} лет</p>
                <p><strong>Текущая клетка:</strong> {{ $animal->cage->name }}</p>
                @if($animal->description)
                    <p><strong>Описание:</strong> {{ $animal->description }}</p>
                @endif
                
                <div class="alert alert-info">
                    <strong>💡 Подсказка:</strong> При смене клетки убедитесь, что в новой клетке есть свободное место.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 