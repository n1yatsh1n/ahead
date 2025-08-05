@extends('layouts.app')

@section('title', $cage->name . ' - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>{{ $cage->name }}</h1>
            <div>
                <a href="{{ route('cages.edit', $cage) }}" class="btn btn-warning">
                    Изменить клетку
                </a>
                <a href="{{ route('cages.index') }}" class="btn btn-secondary">
                    ← Назад к списку
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Информация о клетке</h5>
            </div>
            <div class="card-body">
                <p><strong>Название:</strong> {{ $cage->name }}</p>
                <p><strong>Вместимость:</strong> {{ $cage->capacity }} животных</p>
                <p><strong>Занято:</strong> {{ $cage->animals_count }} животных</p>
                <p><strong>Свободно:</strong> {{ $cage->available_space }} мест</p>
                
                
                @if($cage->hasAvailableSpace())
                    <a href="{{ route('animals.create') }}" class="btn btn-success w-100">
                        Добавить животное
                    </a>
                @else
                    <div class="alert alert-warning">
                        Клетка заполнена! Нельзя добавить больше животных.
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Животные в клетке</h5>
            </div>
            <div class="card-body">
                @if($cage->animals->count() > 0)
                    <div class="row">
                        @foreach($cage->animals as $animal)
                            <div class="col-md-6 mb-3">
                                <div class="card animal-card">
                                    <div class="card-body">
                                        <h6 class="card-title">{{ $animal->name }}</h6>
                                        <p class="card-text">
                                            <strong>Вид:</strong> {{ $animal->species }}<br>
                                            <strong>Возраст:</strong> {{ $animal->age }} лет<br>
                                            @if($animal->description)
                                                <strong>Описание:</strong> {{ $animal->description }}
                                            @endif
                                        </p>
                                        <div class="btn-group w-100" role="group">
                                            <a href="{{ route('animals.show', $animal) }}" class="btn btn-primary btn-sm">
                                                Просмотр
                                            </a>
                                            <a href="{{ route('animals.edit', $animal) }}" class="btn btn-warning btn-sm">
                                               Изменить
                                            </a>
                                            <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" 
                                                        onclick="return confirm('Вы уверены, что хотите удалить это животное?')">
                                                    Удалить
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">В этой клетке пока нет животных</p>
                        <a href="{{ route('animals.create') }}" class="btn btn-success">
                           Добавить первое животное
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection 