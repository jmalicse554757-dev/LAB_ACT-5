<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Post</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 2rem; }
        .card { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); width: 100%; max-width: 600px; }
        h1 { font-size: 1.5rem; margin-bottom: 1.5rem; color: #111; }
        label { display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem; }
        input, textarea { width: 100%; padding: 0.6rem 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; margin-bottom: 1rem; font-family: sans-serif; }
        textarea { height: 150px; resize: vertical; }
        input:focus, textarea:focus { outline: none; border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        .btn { padding: 0.7rem 1.5rem; background: #6366f1; color: #fff; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; }
        .btn:hover { background: #4f46e5; }
        .btn-back { color: #6b7280; text-decoration: none; font-size: 0.875rem; margin-left: 1rem; }
        .error { background: #fee2e2; color: #991b1b; padding: 0.5rem 0.75rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Create New Post</h1>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('posts.store') }}" method="POST">
        @csrf
        <label>Title</label>
        <input type="text" name="title" placeholder="Enter post title" value="{{ old('title') }}" required>

        <label>Body</label>
        <textarea name="body" placeholder="Write your post here..." required>{{ old('body') }}</textarea>

        <button type="submit" class="btn">Save Post</button>
        <a href="{{ route('posts.index') }}" class="btn-back">Cancel</a>
    </form>
</div>
</body>
</html>