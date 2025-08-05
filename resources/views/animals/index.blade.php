@extends('layouts.app')

@section('title', 'Животные - Виртуальный зоопарк')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>🐾 Животные</h1>
            <a href="{{ route('animals.create') }}" class="btn btn-success">
                ➕ Добавить животное
            </a>
        </div>
    </div>
</div>

@if($animals->count() > 0)
    <div class="row">
        @foreach($animals as $animal)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card animal-card h-100">
                    <div class="card-header">
                        <h5 class="card-title mb-0">{{ $animal->name }}</h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">
                            <strong>Вид:</strong> {{ $animal->species }}<br>
                            <strong>Возраст:</strong> {{ $animal->age }} лет<br>
                            <strong>Клетка:</strong> 
                            <a href="{{ route('cages.show', $animal->cage) }}">{{ $animal->cage->name }}</a><br>
                            @if($animal->description)
                                <strong>Описание:</strong> {{ Str::limit($animal->description, 100) }}
                            @endif
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="btn-group w-100" role="group">
                            <a href="{{ route('animals.show', $animal) }}" class="btn btn-primary btn-sm">👁️ Просмотр</a>
                            <a href="{{ route('animals.edit', $animal) }}" class="btn btn-warning btn-sm">✏️ Изменить</a>
                            <form action="{{ route('animals.destroy', $animal) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Вы уверены, что хотите удалить это животное?')">
                                    🗑️ Удалить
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
                <h4>🐾 Животные</h4>
                <p>У вас пока нет животных. Добавьте первое животное в зоопарк.</p>
                <a href="{{ route('animals.create') }}" class="btn btn-primary">➕ Добавить животное</a>
            </div>
        </div>
    </div>
@endif
@endsection 