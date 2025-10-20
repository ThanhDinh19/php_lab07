<!doctype html>
<html>
<head><meta charset="utf-8"><title>Links</title></head>
<body>
    <h1>Demo Named Routes</h1>
    <ul>
        <li><a href="{{ route('articles.page', ['page' => 2]) }}">Trang bài số 2</a></li>
        <li><a href="{{ route('articles.slug', ['slug' => 'laravel-12-routing']) }}">Slug: laravel-12-routing</a></li>
        <li><a href="{{ route('articles.slug') }}">Slug mặc định</a></li>
        <li><a href="{{ route('admin.articles.index') }}">Admin: Quản trị bài viết</a></li>
    </ul>
</body>
</html>
