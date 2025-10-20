<!doctype html>
<html>
<head><meta charset="utf-8"><title>Tạo bài viết</title></head>
<body>
<h1>Tạo bài viết mới</h1>
<form action="{{ route('articles.store') }}" method="POST">
    @csrf
    <p>
        Title: <input type="text" name="title" value="{{ old('title') }}">
        @error('title') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <p>
        Body: <textarea name="body">{{ old('body') }}</textarea>
        @error('body') <span style="color:red">{{ $message }}</span> @enderror
    </p>
    <button type="submit">Lưu</button>
</form>
<a href="{{ route('articles.index') }}">Quay lại danh sách</a>
</body>
</html>
