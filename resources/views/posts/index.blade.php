<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog Posts</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f3f4f6; min-height: 100vh; padding: 2rem; }
        .container { max-width: 700px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; }
        h1 { font-size: 1.8rem; color: #111; }
        .btn { padding: 0.6rem 1.2rem; background: #6366f1; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.875rem; }
        .btn:hover { background: #4f46e5; }
        .btn-danger { background: #ef4444; border: none; cursor: pointer; padding: 0.5rem 1rem; color: #fff; border-radius: 8px; font-size: 0.875rem; }
        .btn-danger:hover { background: #dc2626; }
        .btn-edit { background: #f59e0b; padding: 0.5rem 1rem; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.875rem; }
        .btn-edit:hover { background: #d97706; }
        .btn-view { background: #10b981; padding: 0.5rem 1rem; color: #fff; border-radius: 8px; text-decoration: none; font-size: 0.875rem; }
        .btn-view:hover { background: #059669; }
        .card { background: #fff; border-radius: 12px; padding: 1.5rem; margin-bottom: 1rem; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .card h3 { font-size: 1.1rem; color: #111; margin-bottom: 0.5rem; }
        .card p { font-size: 0.875rem; color: #6b7280; margin-bottom: 1rem; }
        .actions { display: flex; gap: 0.5rem; }
        .success { background: #d1fae5; color: #065f46; padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem; font-size: 0.875rem; }
        .empty { text-align: center; color: #9ca3af; padding: 3rem; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Blog Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn">+ New Post</a>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($posts->isEmpty())
        <div class="empty">No posts yet. Create your first post!</div>
    @else
        @foreach($posts as $post)
            <div class="card">
                <h3>{{ $post->title }}</h3>
                <p>{{ Str::limit($post->body, 100) }}</p>
                <div class="actions">
                    <a href="{{ route('posts.show', $post->id) }}" class="btn-view">View</a>
                    <a href="{{ route('posts.edit', $post->id) }}" class="btn-edit">Edit</a>
                    <form action="{{ route('posts.destroy', $post->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
</div>
</body>
</html>