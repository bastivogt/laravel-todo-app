@extends('layouts.app')

@section('title', 'Todos')

@section('content')
    <h1>Todos</h1>

    <a href="{{ route('todos.create') }}" class="btn btn-primary mb-3">Create Todo</a>
    <div class="mb-3"></div>
    @if($todos->isEmpty())
        <p>No todos found.</p>
    @else
        @foreach($todos as $todo)
            @include('todos._todo-item', ['todo' => $todo])
        @endforeach
    @endif
@endsection