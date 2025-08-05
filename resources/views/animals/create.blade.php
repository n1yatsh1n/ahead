@extends('layouts.app')

@section('title', 'Добавить животное - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>➕ Добавить животное</h1>
            <a href="{{ route('animals.index') }}" class="btn btn-secondary">
                ← Назад к списку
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
                <form action="{{ route('animals.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="species" class="form-label">Вид животного *</label>
                        <input type="text" class="form-control @error('species') is-invalid @enderror" 
                               id="species" name="species" value="{{ old('species') }}" required>
                        @error('species')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Имя животного *</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="age" class="form-label">Возраст (лет) *</label>
                        <input type="number" class="form-control @error('age') is-invalid @enderror" 
                               id="age" name="age" value="{{ old('age') }}" min="0" required>
                        @error('age')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Описание</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Фотография животного</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" 
                               id="image" name="image" accept="image/*">
                        <div class="form-text">Поддерживаемые форматы: JPEG, PNG, JPG, GIF. Максимальный размер: 2MB</div>
                        @error('image')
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
                                        {{ old('cage_id') == $cage->id ? 'selected' : '' }}
                                        {{ !$cage->hasAvailableSpace() ? 'disabled' : '' }}>
                                    {{ $cage->name }} 
                                    ({{ $cage->animals_count }}/{{ $cage->capacity }})
                                    {{ !$cage->hasAvailableSpace() ? '- заполнена' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('cage_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-plus me-2"></i>➕ Добавить животное
                        </button>
                        <a href="{{ route('animals.index') }}" class="btn btn-secondary">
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
                <h5 class="card-title mb-0">💡 Подсказка</h5>
            </div>
            <div class="card-body">
                <p>При добавлении животного учитывайте:</p>
                <ul>
                    <li>Укажите точный вид животного</li>
                    <li>Дайте животному уникальное имя</li>
                    <li>Возраст указывается в годах</li>
                    <li>Описание необязательно, но полезно</li>
                    <li>Фотография поможет лучше запомнить животное</li>
                    <li>Выберите клетку с свободным местом</li>
                </ul>
                
                @if($cages->count() == 0)
                    <div class="alert alert-warning">
                        <strong>⚠️ Внимание:</strong> У вас нет клеток. 
                        Сначала <a href="{{ route('cages.create') }}">создайте клетку</a>.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 