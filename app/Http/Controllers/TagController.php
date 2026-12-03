<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function show(Tag $tag){
        // From relation articles  get the tag with user,media and the number of likes,comments,reposts
        $articles = $tag->articles()
            ->with(['user','media'])
            ->withCount(['likedByUsers','comments','repostedByUsers'])
            ->latest()
            ->paginate(15);

        // Returns the tag show with tag and articles
        return view('tags.show',compact(['tag','articles']));
    }

    public function create(){
        // Takes all the tags
        $allTags=Tag::all();

        // Return the form to create a tag
        return view('articles.create',compact('allTags'));
    }
}
