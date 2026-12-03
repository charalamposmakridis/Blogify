<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="single-article-page">

        <!-- Link for back to feed with route home -->
        <div class="page-navigation">
            <a href="{{ route('home') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Feed
            </a>
        </div>

        <article class="full-article-content">
            <!-- Article Header -->
            <header class="article-header">
                <!-- Displays the article's title -->
                <h1 class="article-main-title">{{ $article->title }}</h1>

                <div class="article-meta-top large-meta">
                    <!-- Link for users.profile with param author's username -->
                    <a href="{{ route('user.profile', $article->user->username) }}" class="author-avatar-link">
                        <!-- If author has avatar load it from storage. Alternative display author's username -->
                        @if($article->user->avatar)
                            <img src="{{ asset('storage/' . $article->user->avatar) }}" alt="{{ $article->user->username }}" class="avatar-small">
                        @else
                            <!-- If author hasn't avatar displays in capital the first letter of display_name or username -->
                            <div class="avatar-default-small">
                                <span>{{ mb_strtoupper(mb_substr($article->user->display_name ?? $article->user->username, 0, 1)) }}</span>
                            </div>
                        @endif
                    </a>

                    <div class="meta-info-block">
                        <div class="meta-author-row">
                            <!-- Link for authors profile with param author's username and displays the display_name or username -->
                            <a href="{{ route('user.profile', $article->user->username) }}" class="meta-link name-large">
                                {{ $article->user->display_name ?? $article->user->username }}
                            </a>

                            <!-- Only for registered users -->
                            @auth
                                <!-- Checks if the current user is not the author of the article to display follow/unfollow button -->
                                @if(auth()->id() !== $article->user_id)
                                    <!--Form with route users.follow and param author's id with method POST-->
                                    <form action="{{ route('users.follow', $article->user->id) }}" method="POST" class="inline-form">
                                        <!-- CSRF token -->
                                        @csrf
                                        <!-- Checks if the current user is following the author -->
                                        @if(auth()->user()->isFollowing($article->user))
                                            <!-- Displays Unfollow button -->
                                            <button type="submit" class="btn-text text-danger">Unfollow</button>
                                        @else
                                            <!-- If user is not following the author displays follow button -->
                                            <button type="submit" class="btn-text text-success">Follow</button>
                                        @endif
                                    </form>
                                @endif
                            @endauth
                        </div>

                        <!-- Additional information for articles -->
                        <div class="meta-details-row">
                            <span class="meta-text">
                                <!-- Displays In category -->
                                In
                                <!-- Checks if article has category -->
                                @if($article->category)
                                    <!-- Link for categories.show with parameter category slug from article and displays the name of the category -->
                                    <a href="{{ route('categories.show', $article->category->slug) }}" class="meta-link">{{ $article->category->name }}</a>
                                @else
                                    <!-- If article don't have category display General -->
                                    <span>General</span>
                                @endif
                                <!-- Displays dot and formatted date that the article published -->
                                    &middot; {{ \Carbon\Carbon::parse($article->created_at)->format('M j, Y') }}
                                <!-- Displays dot and minutes to read this article or displays 1 -->
                                    &middot; {{ $article->minutes_to_read ?? 1 }} min read
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Like, Save, Repost actions -->
                <div class="article-actions-bar">
                    <div class="article-actions-left">
                        <!-- Like Form with route articles.like and param article's id and method POST -->
                        <form action="{{ route('articles.like', $article->id) }}" method="POST" class="inline-form">
                            <!-- CSRF Token -->
                            @csrf
                            @php
                                // This PHP code checks if the registered user has already liked the article
                                $hasLiked = auth()->check() && auth()->user()->likedArticles && auth()->user()->likedArticles->contains($article->id);
                            @endphp
                                <!-- Like button and displays count of likes or 0 -->
                            <button type="submit" class="action-icon-btn" title="Like">
                                <i class="fa-solid fa-hands-clapping {{ $hasLiked ? 'saved-icon' : '' }}"></i>
                                <span class="action-count">{{ $article->liked_by_users_count ?? 0 }}</span>
                            </button>
                        </form>


                        <!-- Use # to create anchor link because if a user clicks the comment button redirects in comments section -->
                        <a href="#comments" class="action-icon-btn meta-link" title="Comments">
                            <i class="fa-regular fa-comment"></i>
                            <!-- Displays number of comments with data from relation comments_count or displays it with function count() -->
                            <span class="action-count">{{ $article->comments_count ?? $article->comments->count() }}</span>
                        </a>

                        <!-- Repost Form with route articles.repost and param article's id and method POST -->
                        <form action="{{ route('articles.repost', $article->id) }}" method="POST" class="inline-form">
                            <!-- CSRF token for security -->
                            @csrf
                            @php
                                // Checks if user has already reposted the article
                                $hasReposted = auth()->check() && auth()->user()->repostedArticles && auth()->user()->repostedArticles->contains($article->id);
                            @endphp
                                <!-- Repost button with count of reposts with data from relation reposted_by_users or 0 -->
                            <button type="submit" class="action-icon-btn" title="Repost">
                                <i class="fa-solid fa-retweet {{ $hasReposted ? 'saved-icon' : '' }}"></i>
                                <span class="action-count">{{ $article->reposted_by_users_count ?? 0 }}</span>
                            </button>
                        </form>
                    </div>

                    <div class="article-actions-right">
                        <!-- Form Button with route articles.save and param article's id and method POST -->
                        <form action="{{ route('articles.save', $article->id) }}" method="POST" class="inline-form">
                            @csrf
                            <!-- Button for save article -->
                            <button type="submit" class="action-icon-btn" title="Save">
                                <!-- Only registered users can save an article -->
                                @auth
                                    @php
                                        // Checks if user has already saved the article based on relation articlesSaved
                                        // Searches in articlesSaved if article's id contained
                                        $hasSaved = auth()->user()->articlesSaved && auth()->user()->articlesSaved->contains($article->id);
                                    @endphp
                                        <!-- Displays the suitable icon for saving-->
                                    <i class="fa-bookmark {{ $hasSaved ? 'fa-solid saved-icon' : 'fa-regular' }}"></i>
                                @endauth
                            </button>
                        </form>

                        <!-- Drop down list for delete and update an article -->
                        @auth
                            <!-- Only if user is registered and the id of the current user equals with author's id -->
                            @if(auth()->id() === $article->user_id)
                                <div class="dropdown-container">
                                    <!--Button for options-->
                                    <button class="action-icon-btn dropdown-toggle" title="More options">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <!--There are two actions delete/edit-->
                                    <div class="dropdown-menu">
                                        <!--Link for articles.edit with param article's id-->
                                        <a href="{{ route('articles.edit', $article->id) }}" class="dropdown-item">
                                            <i class="fa-solid fa-pen"></i> Edit Article
                                        </a>
                                        <!--Form for delete an article with route articles.destroy, param article's id and method POST-->
                                        <!--When user clicks the button displays a confirmation message-->
                                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                            <!--CSRF token for security-->
                                            @csrf
                                            <!--Change method in 'DELETE' because form accepts methods POST/GET-->
                                            @method('DELETE')
                                            <!--Button for deleting the article-->
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="fa-solid fa-trash"></i> Delete Article
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </header>

            <!-- Article's media-->
            <!-- If article has thumbnail uploads it from storage with asset function-->
            @if($article->thumbnail)
                <div class="article-media-container">
                    <img src="{{ asset('storage/' . $article->thumbnail) }}" alt="Cover Image" class="article-main-image">
                </div>
            @endif

            <!-- Displays the body of the article-->
            <div class="article-content-body typography-body">
                {!! $article->body !!}
            </div>

            <!-- Tags display -->
            <!-- Checks if the relation of article tags exists and if it's not empty before rendering the footer -->
            @if($article->tags && $article->tags->isNotEmpty())
                <footer class="article-footer">
                    <div class="article-tags">
                        <!-- Retrieves array with tags and displays every tag with # -->
                        @foreach($article->tags as $tag)
                            <span class="tag-badge">
                                <a href="{{ route('tags.show', $tag) }}"> #{{ $tag->name }}</a>
                            </span>
                        @endforeach
                    </div>
                </footer>
            @endif
        </article>

        <!-- Comments Section -->
        <section id="comments" class="comments-section">
            <!--Label Comments and in parenthesis comments count-->
            <h3 class="section-title">Comments ({{ $article->comments_count ?? $article->comments->count() }})</h3>

            <!-- Comment Form -->
            @auth
                <!-- Only if user is registered can post a comment -->
                <!-- Form for comments with route comments.store param article's id and method POST--->
                <form action="{{ route('comments.store', $article->id) }}" method="POST" class="comment-form">
                    <!--CSRF token for security-->
                    @csrf
                    <div class="form-group">
                        <!--textarea for posting a comment (required)-->
                        <textarea
                            name="body"
                            class="form-input"
                            rows="3"
                            placeholder="Post your thoughts?"
                            required
                        ></textarea>
                    </div>
                    <div class="form-actions">
                        <!--Button for submit-->
                        <button type="submit" class="btn-primary">Respond</button>
                    </div>
                </form>
            @else
                <!--If users are not logged-in, displays a link to log in in their account-->
                <div class="login-prompt-box">
                    <p><a href="{{ route('login') }}" class="text-link">Log in</a> to leave a comment.</p>
                </div>
            @endauth

            <!-- Comments List -->
            <div class="comments-list">
                <!--Retrieve the relation of article's comments-->
                @forelse($article->comments as $comment)
                    <div class="comment-item">
                        <div class="comment-header">

                            <!-- Comment Author Info -->
                            <div class="comment-author">
                                <!--Displays the user's avatar if exists, uploaded from storage folder-->
                                @if($comment->user->avatar)
                                    <img src="{{ asset('storage/' . $comment->user->avatar) }}" alt="{{ $comment->user->username }}" class="avatar-micro">
                                @else
                                    <!--If users have not avatar displays in capital the first letter of their display name or their username-->
                                    <div class="avatar-default-micro">
                                        <span>{{ mb_strtoupper(mb_substr($article->user->display_name ?? $article->user->username, 0, 1)) }}</span>
                                    </div>
                                @endif
                                <div>
                                    <!--link for user's profile-->
                                    <a href="{{ route('user.profile', $comment->user->username) }}" class="meta-link">{{ $comment->user->display_name ?? $comment->user->username }}</a>
                                    <!--calculates the time since the article was published-->
                                    <span class="meta-text">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>

                            <!-- Comment Dropdown Actions (Edit / Delete) -->
                            @auth
                                <!-- Check if the logged-in user is the owner of this specific comment -->
                                @if(auth()->id() === $comment->user_id)
                                    <div class="dropdown-container">
                                        <button class="action-icon-btn dropdown-toggle" title="More options">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>

                                        <div class="dropdown-menu">
                                            <!-- Form to delete comment -->
                                            <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this comment?');">
                                                @csrf
                                                <!-- Change to delete method because form accepts only GET/POST method -->
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fa-solid fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @endif
                            @endauth

                        </div>

                        <!-- Displays the comment's body -->
                        <div class="comment-body">
                            {{ $comment->body }}
                        </div>
                    </div>
                @empty
                    <!-- If there are not comments displays the text -->
                    <p class="meta-text">No comments yet. Start the conversation!</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
