<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // Hiển thị danh sách bài viết
    public function index()
    {
        $articles = [
            ['id' => 1, 'title' => 'Giới thiệu Laravel 12', 'body' => 'Nội dung A'],
            ['id' => 2, 'title' => 'Blade Components', 'body' => 'Nội dung B'],
        ];
        return view('articles.index', compact('articles'));
    }

    // Form tạo bài viết mới
    public function create()
    {
        return view('articles.create');
    }



    // Xem chi tiết bài viết
    public function show($id)
    {
        return "Xem chi tiết bài viết ID: " . (int)$id;
    }

    // Form chỉnh sửa bài viết
    public function edit($id)
    {
        $article = ['id' => $id, 'title' => 'Tiêu đề mẫu', 'body' => 'Nội dung mẫu'];
        return view('articles.edit', compact('article'));
    }



    // Xoá bài viết (demo)
    public function destroy($id)
    {
        return redirect()->route('articles.index')
            ->with('success', "Đã xoá bài viết #$id (demo).");
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        // Demo tạm: lưu session
        $articles = session('articles', []);
        $id = count($articles) + 1;
        $articles[] = ['id' => $id, 'title' => $validated['title'], 'body' => $validated['body']];
        session(['articles' => $articles]);

        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công (demo).');
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string', 'min:10'],
        ]);

        // Demo tạm: update session
        $articles = session('articles', []);
        foreach ($articles as &$a) {
            if ($a['id'] == $id) {
                $a['title'] = $validated['title'];
                $a['body'] = $validated['body'];
                break;
            }
        }
        session(['articles' => $articles]);

        return redirect()->route('articles.index')
            ->with('success', "Cập nhật bài viết #$id thành công (demo).");
    }
}
