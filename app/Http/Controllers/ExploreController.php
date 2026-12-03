<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ExploreController extends Controller
{
    public function index(Request $request){

        // Requests the current tab (default is for-you)
        $tab = $request->get('tab','for-you');

        if($tab === 'explore'){

            // If tab equals with explore
            // get the data from cache with the name external_explore_articles
            // Empty array is the default
            $cachedData = Cache::get('external_explore_articles', '[]');

            // json_decode converts JSON data in PHP array
            // Collect converts the data in Laravel Collection (it is easier to display on views)
            $articles = collect(json_decode($cachedData));
        }else{
            // If tab is for you get the articles
            $articles = Article::latest()
                ->withCount(['likedByUsers','comments','repostedByUsers'])
                ->paginate(15);
        }

        // Returns in feed with articles, and current tab
        return view('articles.index',compact('articles','tab'));
    }
}
