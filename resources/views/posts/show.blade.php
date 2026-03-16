<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $post->title }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 2rem; }
        .card { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); width: 100%; max-width: 600px; }
        h1 { font-size: 1.5rem; color: #111; margin-bottom: 1rem; }
        .body { font-size: 1rem; color: #374151; line-height: 1.7; margin-bottom: 1.5rem; }
        .meta { font-size: 0.75rem; color: #9ca3af; margin-bottom: 1.5rem; }
        .actions { display: flex; gap: 0.5rem; }
        .btn-back { padding: 0.6rem 1.2rem; background: #6366f1; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.875rem; }
        .btn-back:hover { background: #4f46e5; }
        .btn-edit { padding: 0.6rem 1.2rem; background: #f59e0b; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.875rem; }
        .btn-edit:hover { background: #d97706; }
        .btn-danger { background: #ef4444; border: none; cursor: pointer; padding: 0.6rem 1.2rem; color: #fff; border-radius: 8px; font-size: 0.875rem; }
        .btn-danger:hover { background: #dc2626; }
    </style>
</head>
<body>
<div class="card">
    <h1>{{ $post->title }}</h1>
    <div class="meta">Posted on {{ $post->created_at->format('M d, Y') }}</div>
    <div class="body">{{ $post->body }}</div>

    <div class="actions">
        <a href="{{ route('posts.index') }}" class="btn-back">Back</a>
        <a href="{{ route('posts.edit', $post->id) }}" class="btn-edit">Edit</a>
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
</body>
</html>