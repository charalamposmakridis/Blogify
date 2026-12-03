<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Searches in the url for param 'q'
        // Search forms send the url with form '?q=search_word'
        $query=$request->input('q');

        // If search bar is empty
        if(!$query){
            // Creates empty collects to prevent pointless queries in the database
            $articles=collect();
            $users=collect();
            $categories=collect();
            $tags=collect();

            // Returns in search view with articles,users,categories,tags
            // Returns query for UX (dynamic messages with query)
            return view('search.index',compact(['query','articles','users','categories','tags']));
        }else{
            // Search for articles based on title and body
            $articles= Article::query()
                // Search for articles where the title or a part of the title (or body) exists in my search option
                ->where('title','like',"%{$query}%")
                ->orWhere('body','like',"%{$query}%")
                // Eager loading
                // Display with user,tags,category,media (prevents N+1 query problems)
                ->with(['user','tags','category','media'])
                ->latest()
                ->paginate()
                // Adds the param &page=... because we don't know to lose the search query if we change page
                ->withQueryString();

            $users=User::query()
                ->where('username', 'like',"%{$query}%")
                ->orWhere('display_name','like',"%{$query}%")
                // Use limit because to strictly display 10 results
                ->limit(10)
                ->get();

            $categories=Category::query()
                ->where('name','like',"%{$query}%")
                ->orWhere('slug','like',"%{$query}%")
                ->limit(10)
                ->get();

            $tags= Tag::query()
                ->where('name','like',"%{$query}%")
                ->orWhere('slug','like',"%{$query}%")
                ->limit(10)
                ->get();

            // Returns the search index with the query,articles,users,categories,tags
            return view('search.index',compact(['query','articles','users','categories','tags']));
        }

    }
}
