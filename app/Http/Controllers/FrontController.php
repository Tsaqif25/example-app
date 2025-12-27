<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\articlenews;
use App\Models\author;
use App\Models\category;
use App\Models\banneradvertisement;
use Illuminate\Http\Request;

class FrontController extends Controller
{
  public function index()
  {
    $categories = category::all();
    $article = articlenews::with(['category'])
    ->where('is_featured','not_featured')
    ->latest()
    ->take(3)
    ->get();

      $featured_article = articlenews::with(['category'])
    ->where('is_featured','featured')
    ->inRandomOrder()
    ->take(3)
    ->get();

    $authors = author::all();

    $bannerads = banneradvertisement::where('is_active','active')
    ->where('type','banner')
    ->inRandomOrder()->take(1)->first();

    $entertainment_articles = articlenews::whereHas('category',function ($query){
      $query->where('name','Entertainment');
    })
->where('is_featured','not_featured')
    ->latest()
    ->take(3)
    ->get();

       $entertainment_featured_articles = articlenews::whereHas('category',function ($query){
      $query->where('name','Entertainment');
    })

    ->where('is_featured','featured')
    ->latest()
    ->take(3)
    ->get();
    
   return view('front.index', compact('categories', 'article', 'authors','featured_article','bannerads','entertainment_articles','entertainment_featured_articles'));

  }

  public function category(category $category)
  {

    $bannerads = banneradvertisement::where('is_active','active')
    ->where('type','banner')
    ->inRandomOrder()->take(1)->first();
    $categories = category::all();
    return view('front.category',compact('category','categories','bannerads'));
  }

  public function author(Author $author)
  {
        $categories = category::all();
           $bannerads = banneradvertisement::where('is_active','active')
    ->where('type','banner')
    ->inRandomOrder()->take(1)->first();
    return view('front.author',compact('categories','author','bannerads'));
  }

  public function search(Request $request)
{
    $request->validate([
        'keyword' => ['required', 'string', 'max:255'],
    ]);

    $categories = Category::all();

    $keyword = $request->keyword;

    $articles = ArticleNews::with(['category', 'author'])
        ->where('name', 'like', '%' . $keyword . '%')
        ->paginate(6);

    return view('front.search', compact('articles', 'keyword', 'categories'));
}

public function details (articlenews $articlenews)
{
  //  dd($articlenews);
    $categories = Category::all();

    // 👉 INI COLLECTION (banyak data)
    $article = articlenews::with(['category'])
        ->where('is_featured','not_featured')
        ->where('id','!=',$articlenews->id)
        ->latest()
        ->take(3)
        ->get();
    
    $bannerads = banneradvertisement::where('is_active','active')
        ->where('type','banner')
        ->inRandomOrder()->take(1)->first();

        $square_ads = BannerAdvertisement::where('type', 'square')
    ->where('is_active', 'active')
    ->inRandomOrder()
    ->take(2)
    ->get();

if ($square_ads->count() < 2) {
    $square_ads_1 = $square_ads->first();
    $square_ads_2 = $square_ads->first();
} else {
    $square_ads_1 = $square_ads->get(0);
    $square_ads_2 = $square_ads->get(1);
}

$author_news = ArticleNews::where('author_id', $articlenews->author_id)
    ->where('id', '!=', $articlenews->id)
    ->inRandomOrder()
    ->get();


    return view('front.details',compact('articlenews','categories','article','bannerads','square_ads_1','square_ads_2','author_news'));
}


}
