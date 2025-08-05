@extends('layouts.app')

@section('title', 'Главная - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <h1 class="mb-4">Виртуальный зоопарк</h1>
        <p class="lead mb-4">Добро пожаловать в ваш виртуальный зоопарк! Здесь вы можете управлять клетками и животными.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="stats-card text-center">
            <h3 id="totalAnimals">{{ $animals->count() }}</h3>
            <p class="mb-0">Животных в зоопарке</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card text-center">
           
            <h3 id="totalCages">{{ $cages->count() }}</h3>
            <p class="mb-0">Клеток</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-card text-center">
          
            <h3>{{ $cages->sum('capacity') }}</h3>
            <p class="mb-0">Общая вместимость</p>
        </div>
    </div>
</div>

@if($cages->count() > 0)
    <div class="row">
        @foreach($cages as $cage)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card cage-card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ $cage->name }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <strong>Вместимость:</strong> {{ $cage->capacity }} животных<br>
                            <strong>Занято:</strong> {{ $cage->animals_count }} животных<br>
                            <strong>Свободно:</strong> {{ $cage->available_space }} мест
                        </p>
                        
                        @if($cage->animals->count() > 0)
                            <h6>Животные в клетке:</h6>
                            <ul class="list-unstyled">
                                @foreach($cage->animals as $animal)
                                    <li>🐾 {{ $animal->name }} ({{ $animal->species }})</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Клетка пуста</p>
                        @endif
                    </div>
                    <div class="card-footer">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('cages.show', $cage) }}" class="btn btn-primary btn-sm"> Просмотр</a>
                            @auth
                                <a href="{{ route('cages.edit', $cage) }}" class="btn btn-warning btn-sm"> Изменить</a>
                                <form action="{{ route('cages.destroy', $cage) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm delete-btn" 
                                            onclick="return confirm('Вы уверены, что хотите удалить эту клетку?')">
                                         Удалить
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <h4> Добро пожаловать в ваш зоопарк!</h4>
                <p>У вас пока нет клеток. Начните с создания первой клетки для животных.</p>
                @auth
                    <a href="{{ route('cages.create') }}" class="btn btn-primary">➕ Создать первую клетку</a>
                @else
                    <p class="text-muted">Войдите в систему, чтобы создавать клетки и животных.</p>
                @endauth
            </div>
        </div>
    </div>
@endif

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5>Быстрые действия</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @auth
                        <div class="col-md-6">
                            <a href="{{ route('cages.create') }}" class="btn btn-success w-100 mb-2">
                                <i class="fas fa-plus me-2"></i>Создать новую клетку
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('animals.create') }}" class="btn btn-info w-100 mb-2">
                                <i class="fas fa-plus me-2"></i>Добавить животное
                            </a>
                        </div>
                    @else
                        <div class="col-12">
                            <div class="alert alert-warning">
                                <i class="fas fa-lock me-2"></i>
                                <strong>Требуется авторизация:</strong> Войдите в систему, чтобы добавлять клетки и животных.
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