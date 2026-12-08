@extends('layouts.app')

@section('title', 'Create Todo')

@section('content')
<div class="card mb-3">
    <h3 class="card-header">Create Todo</h3>
    
    <form method="POST" action="{{ route('todos.store') }}" novalidate>
        @csrf
        <div class="card-body">
            @include('todos._form')
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Create</button>
        </div>
    </form>
</div>
<a href="{{ route('todos.index') }}" class="">Back to Todos</a>
@endsection