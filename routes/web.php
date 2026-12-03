<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ExploreController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;

// THESE ARE PUBLIC ROUTES (users without an account can use them)


// Route for feed:  call from ArticleController the method index, give the name home (in /articles/index.blade.php we use in href route('home')
Route::get('/', [ArticleController::class, 'index'])->name('home');

// Route for search: call from SearchController method index and give the name search.index from blade
Route::get('/search', [SearchController::class, 'index'])->name('search.index');

// Route for display categories: call for CategoryController method show
// {category:slug}: searches the category based on tag slug (not id)
Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

// Route for display tags: calls from TagController the method show and give them the name tags.show from blade
// {tag:slug}: searches the tag based on tag slug
Route::get('/tags/{tag:slug}', [TagController::class, 'show'])->name('tags.show');

// Route for display user's profile : calls from UserProfileController the method show and give the name user.profile for blade
// {user:username}: searches the user profile based in user's username (not id)
Route::get('/users/{user:username}', [UserProfileController::class, 'show'])->name('user.profile');

// Route for display a certain article: calls from ArticleController the method show and give the name articles.show
// Use where('article', '[0-9]+'), because the parameter {article} allowed to contain only numbers to prevent confusion regarding how Laravel reads routes
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show')->where('article', '[0-9]+');


// THESE ARE PROTECTED ROUTES (only registered accounts can use them)

// Use middleware from Laravel breeze to group all routes
Route::middleware('auth')->group(function () {

    // Route for display edit profile form
    // Calls from UserProfileController method edit and give the profile.edit name for blade
    Route::get('/settings/profile', [UserProfileController::class, 'edit'])->name('profile.edit');

    // Put method for updating user's profile
    // Calls from UserProfileController method update and give the profile.update name for blade
    Route::put('/settings/profile', [UserProfileController::class, 'update'])->name('profile.update');

    // Post method for follow system
    // Calls from UserProfileController method toggleFollow and give the name users.follow
    // From all users (/users), take the id of a certain user (/{user}) and apply follow
    Route::post('/users/{user}/follow', [UserProfileController::class, 'toggleFollow'])->name('users.follow');

    // With route resource we create whole CRUD system routes and give the name articles
    // Exclude methods index and show because they are public methods
    // Use regex because /{article} parameter must contain only numbers
    Route::resource('articles',ArticleController::class)
        ->except(['index','show'])
        ->where(['article' => '[0-9]+']);

    // Post method for like,repost and save
    // Call from ArticleController methods for like,repost and save
    // From all articles (/articles) get the certain article ( /{article} ) and apply toggleLike, toggleRepost, toggleSave
    Route::post('/articles/{article}/like', [ArticleController::class, 'toggleLike'])->name('articles.like');
    Route::post('/articles/{article}/repost', [ArticleController::class, 'toggleRepost'])->name('articles.repost');
    Route::post('/articles/{article}/save', [ArticleController::class, 'toggleSave'])->name('articles.save');

    // Post method to store a comment in a certain article
    // Form all articles (/articles) for a certain article ( /{article} ) apply a comment
    // Call from CommentController method store method and name it comments.store
    Route::post('/articles/{article}/comments', [CommentController::class, 'store'])->name('comments.store');

    // Put method for updating comment
    // From all comments ( /comments ) get the certain comment /{comment} and update
    // Call from CommentController method update and give the name comments.update
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');

    // Delete method for comments
    // From all comments ( /comments ) get the certain comment ( /{comment} ) and delete it
    // Call from CommentController destroy method and give it the name comments.destroy
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // Post method for storing media in article's body
    // Call from MediaController store method and give the name media.store
    Route::post('/media', [MediaController::class, 'store'])->name('media.store');

    // Delete method for media in article's body
    // From MediaController call
    // From all media ( /media ) get a certain ( /{media} ) and give it the name media.destroy
    Route::delete('/media/{media}', [MediaController::class, 'destroy'])->name('media.destroy');

    // Get method for notifications reading
    // From all notifications ( /notifications ) take the id ( /{id} ) and apply the method read
    // Call from NotificationController read method and give the name notificaitons.read for blade
    Route::get('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
});

require __DIR__.'/auth.php';
