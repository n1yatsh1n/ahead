@extends('layouts.app')

@section('title', $animal->name . ' - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>🐾 {{ $animal->name }}</h1>
            <div>
                @auth
                    <a href="{{ route('animals.edit', $animal) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>✏️ Изменить
                    </a>
                @endauth
                <a href="{{ route('animals.index') }}" class="btn btn-secondary">
                    ← Назад к списку
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">📋 Информация о животном</h5>
            </div>
            <div class="card-body">
                @if($animal->hasImage())
                    <img src="{{ $animal->image_url }}" alt="{{ $animal->name }}" class="animal-image">
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-image fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Фотография не загружена</p>
                    </div>
                @endif
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Имя:</strong></td>
                        <td>{{ $animal->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Вид:</strong></td>
                        <td>{{ $animal->species }}</td>
                    </tr>
                    <tr>
                        <td><strong>Возраст:</strong></td>
                        <td>{{ $animal->age }} лет</td>
                    </tr>
                    <tr>
                        <td><strong>Клетка:</strong></td>
                        <td>
                            <a href="{{ route('cages.show', $animal->cage) }}">
                                {{ $animal->cage->name }}
                            </a>
                        </td>
                    </tr>
                    @if($animal->description)
                        <tr>
                            <td><strong>Описание:</strong></td>
                            <td>{{ $animal->description }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td><strong>Дата добавления:</strong></td>
                        <td>{{ $animal->created_at->format('d.m.Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">🏠 Информация о клетке</h5>
            </div>
            <div class="card-body">
                <p><strong>Название клетки:</strong> {{ $animal->cage->name }}</p>
                <p><strong>Вместимость:</strong> {{ $animal->cage->capacity }} животных</p>
                <p><strong>Занято:</strong> {{ $animal->cage->animals_count }} животных</p>
                <p><strong>Свободно:</strong> {{ $animal->cage->available_space }} мест</p>
                
                @if($animal->cage->animals->count() > 1)
                    <h6>Другие животные в клетке:</h6>
                    <ul class="list-unstyled">
                        @foreach($animal->cage->animals as $cageAnimal)
                            @if($cageAnimal->id != $animal->id)
                                <li>🐾 {{ $cageAnimal->name }} ({{ $cageAnimal->species }})</li>
                            @endif
                        @endforeach
                    </ul>
                @endif
                
                <a href="{{ route('cages.show', $animal->cage) }}" class="btn btn-primary w-100">
                    <i class="fas fa-eye me-2"></i>👁️ Просмотреть клетку
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Действия</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @auth
                        <div class="col-md-4">
                            <a href="{{ route('animals.edit', $animal) }}" class="btn btn-warning w-100 mb-2">
                                <i class="fas fa-edit me-2"></i>✏️ Изменить информацию
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('cages.show', $animal->cage) }}" class="btn btn-primary w-100 mb-2">
                                <i class="fas fa-home me-2"></i>🏠 Просмотреть клетку
                            </a>
                        </div>
                        <div class="col-md-4">
                            <form action="{{ route('animals.destroy', $animal) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100 mb-2 delete-btn" 
                                        onclick="return confirm('Вы уверены, что хотите удалить это животное?')">
                                    <i class="fas fa-trash me-2"></i>🗑️ Удалить животное
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="col-12">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i>
                                <strong>Только для авторизованных пользователей:</strong> Войдите в систему, чтобы редактировать и удалять животных.
                                <a href="/login" class="btn btn-primary btn-sm ms-3">Войти</a>
                            </div>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 