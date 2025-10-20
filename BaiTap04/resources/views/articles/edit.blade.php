@extends('layouts.app')

@section('title','Sửa bài viết')

@section('content')
<h1>Sửa bài viết #{{ $article['id'] }}</h1>

<!-- Hiển thị flash message -->
@if(session('success'))
    <x-alert type="success" title="Thành công">
        {{ session('success') }}
    </x-alert>
@endif

<form action="{{ route('articles.update', $article['id']) }}" method="POST">
    @csrf
    @method('PUT')

    <x-input name="title" label="Tiêu đề" :value="$article['title']" />
    <x-input name="body" label="Nội dung" :value="$article['body']" />

    <button type="submit" style="margin-top:12px">Cập nhật</button>
</form>

<a href="{{ route('articles.index') }}">Quay lại danh sách</a>
@endsection
