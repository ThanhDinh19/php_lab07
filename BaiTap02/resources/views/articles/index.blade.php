<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Danh sách bài viết</title>
</head>
<body>
<h1>Danh sách bài viết</h1>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

<a href="{{ route('articles.create') }}">Tạo bài viết mới</a>
<ul>
@foreach($articles as $article)
    <li>
        <strong>{{ $article['title'] }}</strong>
        <br>
        <a href="{{ route('articles.show', $article['id']) }}">Xem</a> |
        <a href="{{ route('articles.edit', $article['id']) }}">Sửa</a> |
        <form action="{{ route('articles.destroy', $article['id']) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit">Xoá</button>
        </form>
    </li>
@endforeach
</ul>
</body>
</html>
