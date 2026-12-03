<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(Category $category){
        // For a certain category displays all the articles with the author and media and the number of liks,comments,reposts
        $articles = $category->articles()
            ->with(['user','media'])
            ->withCount(['likedByUsers','comments','repostedByUsers'])
            ->latest()
            ->paginate(15);

        // Returns a view with all the articles in the category
        return view('categories.show',compact(['category','articles']));
    }
}
