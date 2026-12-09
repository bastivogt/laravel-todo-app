<div @class([
    'card', 
    'mb-3',
    'border-success' => $todo->done,
    'border-danger' => !$todo->done,
    ])>
    <h3 @class([
        'card-header',
        'text-white',
        'bg-success' => $todo->done,
        'bg-danger' => !$todo->done,

        'text-success' => $todo->done,
        'text-danger' => !$todo->done,
        'border-success' => $todo->done,
        'border-danger' => !$todo->done,
        ])>
        @if($todo->done)
            <del>{{ $todo->title }}</del>
        @else
            {{ $todo->title }}
        @endif
    </h3>
    <div class="card-body">
        <p class="card-text">
            @if($todo->done)
                <del>{!! @nl2br(e($todo->description)) !!}</del>
            @else
               {!! @nl2br(e($todo->description)) !!}
            @endif
        </p>
        <p class="card-text">
            <div class="text-muted text-small">Created at: {{ $todo->created_at->format('Y-m-d H:i') }}</div>
            <div class="text-muted text-small">Updated at: {{ $todo->updated_at->format('Y-m-d H:i') }}</div>
        </p>

    </div>
    <div @class([
        'card-footer',
        'bg-white',
        'border-success' => $todo->done,
        'border-danger' => !$todo->done,
    ])>
        <div class="d-flex flex-wrap gap-2">
            <form action="{{ route('todos.toggle.done', $todo) }}" method="POST" class="d-inline">
                @csrf
                <button class="btn btn btn-secondary">
                    @if($todo->done)
                        Mark as Not Done
                    @else
                        Mark as Done
                    @endif
                </button>
            </form>
            <a href="{{ route('todos.edit', $todo) }}" class="btn btn-primary">Edit</a>
            <form 
                action="{{ route('todos.destroy', $todo) }}" 
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this todo?');"
                class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
</div>