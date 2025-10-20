<?php
// app/Http/Controllers/ExampleController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExampleController extends Controller
{
    public function goToPage()
    {
        // redirect tới route articles.page trang 5
        return redirect()->route('articles.page', ['page' => 5]);
    }

    public function linkToSlug()
    {
        $url = route('articles.slug', ['slug' => 'abc-123']);
        return "URL cho slug abc-123 là: " . $url;
    }   
}
