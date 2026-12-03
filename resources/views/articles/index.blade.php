@extends('layouts.app')

@section('content')
    <div class="feed-page">

        <!-- Tabs (For You / Explore) -->
        <div class="feed-tabs">
            <!-- Link for For You tab -->
            <!-- Class tab item requests the current tab if it's not explore loads active class else loads the class tab-item -->
            <a href="{{ route('home', ['tab' => 'for-you']) }}"
               class="tab-item {{ request('tab') !== 'explore' ? 'active' : '' }}">
                For You
            </a>
            <!-- Link for Explore tab -->
            <!-- Class tab item requests the current tab if it's not explore loads active class else loads the class tab-item -->
            <a href="{{ route('home', ['tab' => 'explore']) }}"
               class="tab-item {{ request('tab') === 'explore' ? 'active' : '' }}">
                Explore
            </a>
        </div>

        <!-- Articles List -->
        <div class="articles-list">
            <!-- Retrieves the articles array for every article -->
            @forelse($articles as $article)
                <article class="article-card">

                    <!-- Author Info -->
                    <div class="article-header">
                        <div class="article-author-wrapper">
                            <!-- Checks if the article came from API and checks if the variable is_external is true -->
                            @if(isset($article->is_external) && $article->is_external)
                                <!-- External API Author (No Links to local profile, direct external avatar) -->
                                <span class="author-avatar-link">
                                    <!-- Checks if the author from API has avatar and displays it. Alternative display is author's username -->
                                    @if($article->user->avatar)
                                        <img src="{{ $article->user->avatar }}" alt="{{ $article->user->username }}" class="avatar-micro">
                                    @else
                                        <!-- If author has not avatar displays the first letter of username
                                            0: index that starts, 1:index that stops (first letter)
                                        -->
                                        <div class="avatar-default-micro">
                                            <span>{{ strtoupper(substr($article->user->display_name ?? $article->user->username, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                </span>
                                <span class="meta-link">
                                    <!-- Displays the author's username: if the author has display_name, displays this, else display username -->
                                    {{ $article->user->display_name ?? $article->user->username }}
                                </span>
                            @else
                                <!-- Else the article is from local DB -->
                                <!-- Link for user's profile with param user's username -->
                                <a href="{{ route('user.profile', $article->user->username) }}" class="author-avatar-link">
                                    <!-- If author of the article (user) has avatar brings it from storage and displays it. Alternative displays their name -->
                                    @if($article->user->avatar)
                                        <img src="{{ asset('storage/' . $article->user->avatar) }}" alt="{{ $article->user->username }}" class="avatar-micro">
                                    @else
                                        <!-- If user has not avatar checks if has display_name. If it's true displays the first name of display_name else displays the first name of the username -->
                                        <div class="avatar-default-micro">
                                            <span>{{ mb_strtoupper(mb_substr($article->user->display_name ?? $article->user->username, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                </a>

                                <!-- Link for author's profile with param their username -->
                                <a href="{{ route('user.profile', $article->user->username) }}" class="meta-link">
                                    {{ $article->user->display_name ?? $article->user->username }}
                                </a>
                            @endif
                            <span class="meta-text">
                                <!-- Displays dot and formatted date that the article published -->
                                    &middot; {{ \Carbon\Carbon::parse($article->created_at)->format('M j, Y') }}
                                <!-- Displays dot and minutes to read this article or displays 1 -->
                                @if(!isset($article->is_external) && !$article->is_external)
                                    &middot; {{ $article->minutes_to_read ?? 1 }} min read
                                @endif
                            </span>
                        </div>

                        <!-- Displays follow button (top right) if users are registered and the article is not their -->
                        @auth
                            <!-- Checks if the article is from local DB -->
                            @if(!isset($article->is_external))
                                <!-- Checks if the author is not the user that clickes the follow -->
                                @if(auth()->id() !== $article->user_id)
                                    <!-- Form for follow with users.follow rute and method POST -->
                                    <form action="{{ route('users.follow', $article->user->id) }}" method="POST" class="inline-form">
                                        <!-- CSRF token for security -->
                                        @csrf
                                        <!-- If user is following the author loads the button for unfollow with suitable CSS -->
                                        @if(auth()->user()->isFollowing($article->user))
                                            <button type="submit" class="btn-text text-danger">Unfollow</button>
                                        @else
                                            <!-- If user is not following the author loads the button for follow with suitable CSS -->
                                            <button type="submit" class="btn-text text-success">Follow</button>
                                        @endif
                                    </form>
                                @endif
                            @endif
                        @endauth
                    </div>

                    <!-- Article Title -->
                    <h2 class="article-title">
                        <!-- Checks if the article is from local db -->
                        @if(isset($article->is_external) && $article->is_external)
                            <!-- Link in the title. Redirects the user in website that we took the article -->
                            <a href="{{ $article->url }}" target="_blank" rel="noopener noreferrer">
                                {{ $article->title }}
                            </a>
                        @else
                            <!-- Link for local title and redirects user in the full view of article -->
                            <a href="{{ route('articles.show', $article->id) }}">
                                {{ $article->title }}
                            </a>
                        @endif
                    </h2>



                    <!-- Checks if article is not from API ( like,repost,save buttons are only for local articles) -->
                    @if(!isset($article->is_external))
                        <div class="article-actions-bar">
                            <div class="article-actions-left">

                                <!-- Only for registered users -->
                                @auth
                                    <!-- Form for LIKE with route articles.like and param article's id with method POST -->
                                    <form action="{{ route('articles.like', $article->id) }}" method="POST" class="inline-form">
                                        <!-- CSRF token for security -->
                                        @csrf
                                        @php
                                            // This PHP code checks if the registered user has already liked the article
                                            // Call relation likedArticles without parenthesis because don't want to create query, but we want to check data
                                            $hasLiked = auth()->user()->likedArticles && auth()->user()->likedArticles->contains($article->id);
                                        @endphp

                                            <!-- Like button -->
                                        <button type="submit" class="action-btn" title="Like">
                                            <!-- Checks if the user has liked the article, if has liked loads 'fa-solid fa-hands-clapping saved-icon' class if it has not loads 'fa-solid fa-hands-clapping' -->
                                            <i class="fa-solid fa-hands-clapping {{ $hasLiked ? 'saved-icon' : '' }}"></i>
                                            <!-- If article has likes displays the number else displays 0 -->
                                            <!-- In ArticleController created a query for articles withCount and relations for likes,comments,reposts -->
                                            <!-- Relation for likes is likedByUser -->
                                            <!-- Laravel allows us to take data from this relation with ->liked_by_users_count (snake case for likedByUsers and adds the _count) -->
                                            <span>{{ $article->liked_by_users_count ?? 0 }}</span>
                                        </button>
                                    </form>
                                @else
                                    <!-- If user is guest when he clicks LIKE button redirects in login form -->
                                    <a href="{{ route('login') }}" class="action-btn" title="Like">
                                        <i class="fa-solid fa-hands-clapping"></i>
                                        <!-- Count for likes -->
                                        <span>{{ $article->liked_by_users_count ?? 0 }}</span>
                                    </a>
                                @endauth

                                <!-- Link for post a comment. Redirects in articles.show with param article's id in the section of comments (#comments) -->
                                <a href="{{ route('articles.show', $article->id) }}#comments" class="action-btn" title="Comments">
                                    <i class="fa-regular fa-comment"></i>
                                    <!-- Count for comments -->
                                    <span>{{ $article->comments_count ?? 0 }}</span>
                                </a>

                                <!-- Only registered users can repost an article  -->
                                @auth
                                    <!-- Form for repost an article with route articles.repost and param article's id with method POST -->
                                    <form action="{{ route('articles.repost', $article->id) }}" method="POST" class="inline-form">
                                        <!-- CSRF token for security -->
                                        @csrf
                                        @php
                                            // Checks if user has already reposted the article. Use repostArticles without parenthesis because we want to get data from relation not creat a query
                                            $hasReposted = auth()->user()->repostedArticles && auth()->user()->repostedArticles->contains($article->id);
                                        @endphp
                                            <!-- Repost button -->
                                        <button type="submit" class="action-btn" title="Repost">
                                            <!-- Based on $hasReposted variable decides if loads class 'fa-solid fa-retweet saved-icon' else fa-solid fa-retweet -->
                                            <i class="fa-solid fa-retweet {{ $hasReposted ? 'saved-icon' : '' }}"></i>
                                            <!-- If article has reposts displays the count else 0 -->
                                            <span>{{ $article->reposted_by_users_count ?? 0 }}</span>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="action-btn" title="Repost">
                                        <i class="fa-solid fa-retweet"></i>
                                        <span>{{ $article->reposted_by_users_count ?? 0 }}</span>
                                    </a>
                                @endauth
                            </div>

                            <!-- Container for save button -->
                            <div class="article-actions-right">
                                @auth
                                    <!-- Form for articles save with route articles.save and param article's id with method POST -->
                                    <form action="{{ route('articles.save', $article->id) }}" method="POST" class="inline-form">
                                        <!-- CSRF token -->
                                        @csrf

                                        <!-- Save -->
                                        <button type="submit" class="action-btn" title="Save">
                                            @php
                                                // Checks if user has already saved the post to load the suitable CSS
                                                $hasSaved = auth()->user()->articlesSaved && auth()->user()->articlesSaved->contains($article->id);
                                            @endphp
                                                <!-- Based on $hasSaved variable loads the suitable CSS for icon -->
                                            <i class="fa-bookmark {{ $hasSaved ? 'fa-solid saved-icon' : 'fa-regular'}}"></i>
                                        </button>
                                    </form>
                                @else
                                    <!-- If user is guest when he clicks the button save redirects in login page -->
                                    <a href="{{ route('login') }}" class="action-btn" title="Save">
                                        <i class="fa-regular fa-bookmark"></i>
                                    </a>
                                @endauth
                            </div>
                        </div>
                    @endif
                </article>
                <!-- If for-you tab is empty (there are no articles) -->
            @empty
                <div class="empty-state">
                    <!-- Displays text and a button/link for search -->
                    <p class="empty-text">No articles found in your feed. Follow more authors or explore public posts!</p>
                    <a href="{{ route('search.index') }}" class="btn-primary">Explore Articles</a>
                </div>
            @endforelse

            <!-- Pagination (Protected with LengthAwarePaginator)
                 our feed displays two types of data
                 First type: objects (articles from local database)
                 Second type: JSON data converted in Laravel Collections (list)
            -->
            @if($articles instanceof \Illuminate\Pagination\LengthAwarePaginator && $articles->hasPages())
                <div class="pagination-wrapper">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
