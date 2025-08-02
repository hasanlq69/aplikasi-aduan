<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Tag;
use App\Models\Post;
use Inertia\Inertia;
use App\Models\Aduan;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Services\FooterService;
use App\Http\Resources\TagResource;
use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Http\Resources\AduanResource;
use App\Http\Resources\CategoryResource;

class HomeController extends Controller
{
    public function home()
    {
        $categories = CategoryResource::collection(Category::latest()->take(4)->get());
        $posts = PostResource::collection(Post::latest()->take(4)->get());
        $tags = TagResource::collection(Tag::all());
        $dataTags = TagResource::collection(Tag::all());
        $aduans = AduanResource::collection(Aduan::latest()->take(4)->get());
        $footerData = FooterService::getFooterData();
        return Inertia::render('Home', compact('categories', 'posts', 'dataTags', 'tags', 'aduans','footerData'));
    }
}
