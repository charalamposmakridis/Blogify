<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Jobs\ModerateArticleJob;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\Tag;
use App\Notifications\ArticleLiked;
use App\Notifications\ArticleReposted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Checks if the current tab is explore tab
        if ($request->input('tab') === 'explore') {
            // Takes from cache the external_explore_articles (Fetched Data for Articles from API)
            $cachedArticles = Cache::get('external_explore_articles');

            // If there are articles in the cache
            if ($cachedArticles) {
                // Returns a Laravel collection with decoded data
                // json_decode converts a JSON in PHP array
                $articles = collect(json_decode($cachedArticles));
            } else {
                // If cache is empty return an empty collection
                $articles = collect([]);
            }

        } else {
            // For You tab
            // Query to take all articles with user,tags,category,media with number of likes,comments,reposts
            $query = Article::with(['user', 'tags', 'category', 'media'])
                ->withCount(['likedByUsers','comments','repostedByUsers']);

            // Checks if the user is logged in
            if (auth()->check()) {
                // From user's relation following() we take the followed_id column from all records( method pluck() ) and stores input array for feed
                $followingIds = auth()->user()->following()->pluck('followed_id')->toArray();
                // Add user's id in the array to display our article in the feed
                $followingIds[] = auth()->id();

                // Based on the previous query we load the column user_id if it is equals with values of array
                $query->whereIn('user_id', $followingIds);
            }

            // Paginate the articles 15 per page
            $articles = $query->paginate(15)->withQueryString();
        }

        return view('articles.index', compact('articles'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retrieve all available categories from the database
        $categories = Category::all();

        // Returns a view with create form and pass the variable of categories
        return view('articles.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreArticleRequest $request)
    {
        // $request->validated() returns an array with validated data from StoreArticleRequest
        $data = $request->validated();

        // Logic to calculate minutes_to_read (200 words per minute)
        // str_word_count: counts the words
        // strip_tags: removes HTML tags

        // Gets all words divided to count
        $cleanText = trim(strip_tags(html_entity_decode($data['body'])));
        $words = preg_split('/\s+/u', $cleanText, -1, PREG_SPLIT_NO_EMPTY);
        $wordCount = count($words);
        $minutesToRead = max(1, (int)ceil($wordCount / 200));

        // With helper method Str::slug we create the slug based on validated title
        $baseSlug = Str::slug($data['title']);
        $slug = $baseSlug;

        // Query to check if there is article with this slug (same title)
        // If article exists we add a -unique id to prevent error for duplicate slug
        if (Article::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . uniqid();
        }

        $thumbnailPath = null;
        // Check if the form filled by user includes thumbnail ('thumbnail' is the name of the attribute name in input tag)
        if ($request->hasFile('thumbnail')) {
            // If there is thumbnail we store it in the public/thumbnails folder
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // With request variable we store in the articles relation the new article
        // With combining the data from StoreRequestArticle and data we create in controller
        $article = $request->user()->articles()->create([
            'title'           => $data['title'],
            'body'            => $data['body'],
            'category_id'     => $data['category_id'],
            'slug'            => $slug,
            'thumbnail'       => $thumbnailPath,
            'minutes_to_read' => $minutesToRead
        ]);

        // Here we use the prepareForValidation function in StoreArticleRequest
        // If the user has sent through the form tags (not empty)
        if(!empty($data['tags'])){
            // Initialize an empty array to store tag ids
            $tagsIds = [];
            // Traverse the array of tags that user filled in
            foreach ($data['tags'] as $tagName){
                // If the string is not empty string or null or 0
                if(!empty($tagName)) {
                    // Use the first or create function and pass 2 arrays
                    $tag = Tag::firstOrCreate(
                        // First array: gets the name and performs a search with SELECT query
                        // If the name found the query stops here and stores the value $tagName in the variable $tag
                        ['name' => $tagName],
                        // If the query SELECT failed, gets the name of the first array creates the slug and
                        // Performs insert in variable $tag
                        ['slug' => Str::slug($tagName)],
                    );
                    // For every tag found or created stores the id in the array $tagsIds
                    $tagsIds [] = $tag->id;
                }
            }

            //Function sync takes the tagsIds array and connects with the pivot table article_tags
            $article->tags()->sync($tagsIds);
        }


        // Helping variable to create the url, for example "http://localhost:8000/storage/"
        $appUrl = asset('storage') . '/';
        $usedPaths = [];

        // preg_match_all scans the HTML tags from the body of the articles and keeps only the src tag
        // and stores in the $matches associative array
        // The first array contains whole src/href tag $matches[0]
        // The second array
        // Contains only the urls $matches[1]
        preg_match_all('/(?:src|href)="([^"]+)"/', $data['body'], $matches);

        // If the second array is not empty
        if (!empty($matches[1])) {
            // Retrieve the data of the $matches[1]
            foreach ($matches[1] as $url) {
                // Checks if the url starts with the appUrl
                if (str_starts_with($url, $appUrl)) {
                    // Function str_replace()
                    // Search the first param in the third param and replace it with the second param
                    $usedPaths[] = str_replace($appUrl, '', $url);
                }
            }
        }

        // We check if the variable is not empty
        if (!empty($usedPaths)) {
            // If it's not empty
            // whereIn query searches if exists a file_path column with value $usedPaths
            // and updates the article
            // In CKEditor a media will uploaded before the article published
            Media::whereIn('file_path', $usedPaths)
                ->update(['article_id' => $article->id]);
        }

        // Calls the Job file to get the article and put it in the job
        ModerateArticleJob::dispatch($article);

        // Redirects in the user profile with username param
        return redirect()->route('user.profile', $request->user()->username)->with('success', 'Article posted successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        // With eager loading, loads articles with user, category,tags, media
        $article->load(['user', 'category', 'tags', 'media']);

        // With loadCount we load the number of likes,comments,reposts
        $article->loadCount(['likedByUsers', 'comments', 'repostedByUsers']);

        // Return view show with param to display a single article
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Article $article)
    {
        // Article Policy: we check if the user has permission to edit the article
        Gate::authorize('update', $article);

        //Load all categories
        $categories = Category::all();

        // Return a form to edit the article with params articles and categories
        return view('articles.edit', compact(['article','categories']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateArticleRequest $request, Article $article)
    {
        // Article Policy: check if a user has the permission to update the article
        Gate::authorize('update', $article);

        // With $request->validate() return validated data and stores them in the $data array
        $data = $request->validated();

        // Logic to count the words of the body of the article
        $wordCount = str_word_count(strip_tags($data['body']));
        $minutesToRead = max(1, (int) ceil($wordCount / 200));

        // Keep the old url
        $slug = $article->slug;

        // Check if the title has updated must update and the url
        if ($data['title'] !== $article->title) {
            // create the temporary slug
            $baseSlug = Str::slug($data['title']);
            $slug = $baseSlug;

            // Query to find the article where exists a column slug with value $slug and id different from the id of article which I update
            if (Article::where('slug', $slug)->where('id', '!=', $article->id)->exists()) {
                // If exists add an id to prevent the duplicate
                $slug = $baseSlug . '-' . uniqid();
            }
        }

        // Keep the old thumbnail
        $thumbnailPath = $article->thumbnail;
        // If the user has updated the previous thumbnail
        if ($request->hasFile('thumbnail')) {
            // Check if thumbnail is not empty
            if ($thumbnailPath) {
                // First we delete from the disk the old thumbnail
                Storage::disk('public')->delete($thumbnailPath);
            }
            // Store the new thumbnail in storage/public/thumbnails
            $thumbnailPath = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        // Update the article data
        $article->update([
            'title' => $data['title'],
            'body' => $data['body'],
            'category_id'=> $data['category_id'],
            'slug' => $slug,
            'thumbnail' => $thumbnailPath,
            'minutes_to_read' => $minutesToRead,
        ]);

        // Check if user has sent data for tags (not empty)
        if (!empty($data['tags'])) {
            // Initialize an empty array to fill it with the new tags
            $tagsIds = [];

            // Retrieve the data that user sent
            foreach ($data['tags'] as $tagName) {
                // With function trim remove the spaces in the start and in the end of the name tag
                $tagName = trim($tagName);

                // If user has type a tag
                if (!empty($tagName)) {
                    // Use the first or create function and pass 2 arrays
                    $tag = Tag::firstOrCreate(
                        // First array: gets the name and performs a search with SELECT query
                        // If the name found the query stops here and stores the value $tagName in the variable $tag
                        ['name' => $tagName],
                        // If the query SELECT failed, gets the name of the first array creates the slug and
                        // performs insert in variable $tag
                        ['slug' => Str::slug($tagName)]
                    );
                    // Insert the id of the tag we found or create in the array that we initialize in the start
                    $tagsIds[] = $tag->id;
                }
            }
            // Synchronize the tag array to fill the pivot table article_tags we create
            $article->tags()->sync($tagsIds);
        } else {
            // If the user has not sent data for tags we pass an empty array
            $article->tags()->sync([]);
        }

        // Helping variable to create the url, for example "http://localhost:8000/storage/"
        $appUrl = asset('storage') . '/';
        $usedPaths = [];

        //preg_match_all scans the validated body of the article for src/href HTML tags
        //$matches is an associative array
        //$matches[0] has all the HTML tags with data and path
        //$matches[1] has only the path
        preg_match_all('/(?:src|href)="([^"]+)"/', $data['body'], $matches);

        // If there are data in $matches[1] (file paths)
        if (!empty($matches[1])) {
            // Retrieve the array
            foreach ($matches[1] as $url) {
                // Check if the $url starts with the $appUrl (url = haystack and appUrl = needle)
                if (str_starts_with($url, $appUrl)) {
                    // Search in the first param for the third param and we replace with the second param
                    // Store in the array
                    $usedPaths[] = str_replace($appUrl, '', $url);
                }
            }
        }

        // Checks if the array is not empty (there are file paths)
        if (!empty($usedPaths)) {
            // Search if the column file_path has value $usedPaths and for all those records insert in the article_id
            Media::whereIn('file_path', $usedPaths)
                ->update(['article_id' => $article->id]);
        }

        // We store in a variable all the media in a certain article based on the article_id
        $orphansQuery = Media::where('article_id', $article->id);

        // From all the file paths in the article exclude the file paths from $usedPaths
        if (!empty($usedPaths)) {
            $orphansQuery->whereNotIn('file_path', $usedPaths);
        }
        // For orphan medias set the article_id null
        $orphansQuery->update(['article_id' => null]);

        // When update is completed redirects the user in the user profile
        return redirect()->route('user.profile', auth()->user()->username)->with('success', 'Article updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        // Checks if the user has the permission to delete an article
        Gate::authorize('delete', $article);

        // If article has thumbnail
        if ($article->thumbnail) {
            // Delete the thumbnail from the disk
            Storage::disk('public')->delete($article->thumbnail);
        }

        // Search the body of the article for href/src tags and stores in the array matches
        preg_match_all('/(?:src|href)="([^"]+)"/', $article->body, $matches);

        // If the $matches[1] (with file paths)
        if (!empty($matches[1])) {

            // Helping variable to create the localhost/storage/ file path
            $appUrl = asset('storage') . '/';

            // Retrieves the table for urls
            foreach ($matches[1] as $url) {
                // Checks if the url starts with appUrl
                if (str_starts_with($url, $appUrl)) {
                    // Search in the first param for the third param, and replace with the second param
                    $path = str_replace($appUrl, '', $url);
                    // Delete from storage/public the path
                    Storage::disk('public')->delete($path);
                }
            }
        }

        // Delete the whole article
        $article->delete();

        // When delete is completed redirects the user in their own profile
        return redirect()->route('user.profile', auth()->user()->username)->with('success', 'Article Updated Successfully');
    }

    public function toggleLike(Article $article){

        // Check if the user has the permission to like the article
        Gate::authorize('like',$article);

        // Get the logged in user
        $user= auth()->user();

        // Based on the relation of article model and function toggle we create/delete the connection between user (user_id) and the article_likes pivot table
        $changes= $article->likedByUsers()->toggle($user->id);

        // Check if there are changes with toggle
        if(!empty($changes['attached'])){
            // Check if the current user is different from user that posts the article
            if($user->id !== $article->user_id){
                // If it's different sent notification
                $article->user->notify(new ArticleLiked($user,$article));
            }
        }
        return back();
    }

    public function toggleSave(Article $article){

        // Checks if the user has the permission to save the article
        Gate::authorize('save',$article);

        // Get current user
        $user=auth()->user();

        // With toggle, we create/delete a record in savedByUsers relation
        $article->savedByUsers()->toggle($user->id);

        return back();
    }

    public function toggleRepost(Article $article){

        // Checks if the user has permission to repost an article
        Gate::authorize('repost',$article);

        // Get current user
        $user = auth()->user();

        // We create/delete a record in the relation repostedByUsers
        $changes =  $article->repostedByUsers()->toggle($user->id);

        // Checks if there are any changes
        if(!empty($changes['attached'])){
            // Checks if the current user is different from the user that posted the article
            if($user->id !== $article->user_id){
                // Sent a notification in the current user
                $article->user->notify(new ArticleReposted($user,$article));
            }
        }
        return back();
    }
}
