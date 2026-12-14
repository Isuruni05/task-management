@extends('tasks.layout')

@section('content')
    <div class="card mb-4">
        <div class="card-body">
            <h3>{{ $task->title }}</h3>
            <p class="text-muted">Created by: {{ $task->user->name ?? 'Unknown' }}</p>
            <p>{{ $task->description }}</p>
            <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-secondary">← Back to List</a>
        </div>
    </div>

    
    <div class="card mb-4">
        <div class="card-header">Add a Comment</div>
        <div class="card-body">
            <form action="{{ route('comments.store', $task) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <textarea name="body" class="form-control" rows="2" placeholder="Write your comment here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-sm">Post Comment</button>
            </form>
        </div>
    </div>

   
    <h5>Comments ({{ $task->comments->count() }})</h5>
    @forelse($task->comments as $comment)
        <div class="card mb-2">
            <div class="card-body py-2">
                <div class="d-flex justify-content-between">
                    <strong>{{ $comment->user->name }}</strong>
                    <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                </div>
                <p class="mb-1 mt-1">{{ $comment->body }}</p>

                
                @if($comment->user_id === auth()->id())
                    <div>
                        <a href="{{ route('comments.edit', $comment) }}" class="btn btn-sm btn-outline-warning py-0">Edit</a>
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger py-0" onclick="return confirm('Delete this comment?')">Delete</button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">No comments yet. Be the first to comment!</p>
    @endforelse
@endsection