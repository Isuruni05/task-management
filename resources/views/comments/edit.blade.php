@extends('tasks.layout')

@section('content')
    <h3>Edit Comment</h3>

    <form action="{{ route('comments.update', $comment) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <textarea name="body" class="form-control" rows="3" required>{{ $comment->body }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update Comment</button>
        <a href="{{ route('tasks.show', $comment->task_id) }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection