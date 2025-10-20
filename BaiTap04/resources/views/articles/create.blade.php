@extends('layouts.app')

@section('title','Tạo bài viết')

@section('content')
<h1>Tạo bài viết mới</h1>

<!-- Hiển thị flash message -->
@if(session('success'))
    <x-alert type="success" title="Thành công">
        {{ session('success') }}
    </x-alert>
@endif

<form action="{{ route('articles.store') }}" method="POST">
    @csrf

    <x-input name="title" label="Tiêu đề" />
    <x-input name="body" label="Nội dung" />

    <button type="submit" style="margin-top:12px">Lưu</button>
</form>

<a href="{{ route('articles.index') }}">Quay lại danh sách</a>
@endsection
