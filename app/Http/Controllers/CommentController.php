<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Article;
use App\Models\Comment;
use App\Notifications\ArticleCommented;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommentRequest $request, Article $article)
    {
        // Checks if the user has permission to post a comment
        Gate::authorize('create',$article);

        // Validated the data from the comment
        $data = $request->validated();

        // Create the comment with the relation of articles
        $comment = $article->comments()->create([
            // Connect the current user with the comment
           'user_id' => auth()->id(),
           // Validated body
           'body' => $data['body']
        ]);

        // Checks if the user who posts the article is different from the user who posted a comment
        if($article->user_id !== auth()->id()){
            // sends notification
            $article->user->notify(new ArticleCommented(auth()->user(),$article,$comment));
        }

        return back()->with('success','Comment posted successfully');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Comment $comment)
    {
        // Checks if the user has the permission to delete a comment
        Gate::authorize('delete',$comment);

        // Deletes the comment
        $comment->delete();
        return back()->with('success','Comment deleted successfully');
    }
}
