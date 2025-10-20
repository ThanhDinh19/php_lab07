<!doctype html>
<html>
<head><meta charset="utf-8"><title>Sửa bài viết</title></head>
<body>
<h1>Sửa bài viết #{{ $article['id'] }}</h1>
<form action="{{ route('articles.update', $article['id']) }}" method="POST">
    @csrf
    @method('PUT')
    <p>
        Title: <input type="text" name="title" value="{{ old('title', $article['title']) }}">
        @error('title') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        Body: <textarea name="body">{{ old('body', $article['body']) }}</textarea>
        @error('body') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Cập nhật</button>
</form>
<a href="{{ route('articles.index') }}">Quay lại danh sách</a>
</body>
</html>
