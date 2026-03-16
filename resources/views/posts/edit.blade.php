<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: sans-serif; background: #f3f4f6; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 2rem; }
        .card { background: #fff; padding: 2rem; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,0.08); width: 100%; max-width: 600px; }
        h1 { font-size: 1.5rem; margin-bottom: 1.5rem; color: #111; }
        label { display: block; font-size: 0.875rem; color: #374151; margin-bottom: 0.25rem; margin-top: 1rem; }
        input[type="text"] { display: block; width: 100%; padding: 0.6rem 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; margin-bottom: 1rem; font-family: sans-serif; }
        textarea { display: block; width: 100%; padding: 0.6rem 0.75rem; border: 1px solid #d1d5db; border-radius: 8px; font-size: 1rem; margin-bottom: 1rem; font-family: sans-serif; height: 150px; resize: vertical; }
        input[type="text"]:focus, textarea:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,0.1); }
        .btn-row { display: flex; align-items: center; gap: 1rem; margin-top: 1rem; }
        .btn { padding: 0.7rem 1.5rem; background: #f59e0b; color: #fff; border: none; border-radius: 8px; font-size: 1rem; cursor: pointer; }
        .btn:hover { background: #d97706; }
        .btn-back { color: #6b7280; text-decoration: none; font-size: 0.875rem; }
        .error { background: #fee2e2; color: #991b1b; padding: 0.5rem 0.75rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Edit Post</h1>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('posts.update', $post->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" required>

        <label for="body">Body</label>
        <textarea id="body" name="body" required>{{ old('body', $post->body) }}</textarea>

        <div class="btn-row">
            <button type="submit" class="btn">save