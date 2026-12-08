@extends('layouts.app')

@section('content')
<div class="card mb-3">
    <h5 class="card-header">Edit Todo</h5>
    
    <form method="POST" action="{{ route('todos.update', $todo) }}" novalidate>
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('todos._form')
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Update</button>
        </div>
    </form>
</div>
<a href="{{ route('todos.index') }}" class="">Back to Todos</a>

@endsection