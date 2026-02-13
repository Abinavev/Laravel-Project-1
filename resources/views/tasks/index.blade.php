<h2>Your Tasks</h2>

<a href="{{ route('tasks.create') }}">Create Task</a>

@foreach($tasks as $task)
    <p>
        {{ $task->title }} - {{ $task->status }} - {{ $task->due_date }}
        <form method="POST" action="{{ route('tasks.destroy', $task) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </p>
@endforeach 