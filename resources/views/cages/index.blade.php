@extends('layouts.app')

@section('title', 'Клетки - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1> Клетки</h1>
            <a href="{{ route('cages.create') }}" class="btn btn-success">
                ➕ Добавить клетку
            </a>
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
                                    <li> {{ $animal->name }} ({{ $animal->species }})</li>
                                @endforeach
                            </ul>
                        @else
                            <p class="text-muted">Клетка пуста</p>
                        @endif
                    </div>
                    <div class="card-footer">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('cages.show', $cage) }}" class="btn btn-primary btn-sm">👁️ Просмотр</a>
                            <a href="{{ route('cages.edit', $cage) }}" class="btn btn-warning btn-sm">✏️ Изменить</a>
                            <form action="{{ route('cages.destroy', $cage) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Вы уверены, что хотите удалить эту клетку?')">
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
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info">
                <h4> Клетки</h4>
                <p>У вас пока нет клеток. Создайте первую клетку для животных.</p>
                <a href="{{ route('cages.create') }}" class="btn btn-primary"> Создать клетку</a>
            </div>
        </div>
    </div>
@endif
@endsection 