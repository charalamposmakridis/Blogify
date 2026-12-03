<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="tag-page">

        <!-- Tag Header -->
        <header class="page-header">
            <h1 class="page-title">#{{ $tag->name }}</h1>
            <p class="tag-stats">
                Explore {{ $articles->total() }} articles tagged with {{ $tag->name }}.
            </p>
        </header>

        <!-- Articles Feed -->
        <div class="articles-feed">
            <!-- Retrieves article's array -->
            @forelse ($articles as $article)
                <article class="article-card-horizontal">

                    <div class="article-content-wrapper">
                        <div class="article-meta-top">
                            <!-- Link for author's profile -->
                            <a href="{{ route('user.profile', $article->user->username) }}" class="author-avatar-link">
                                <!--Checks if author has avatar else displays in capital the first letter of username or display name-->
                                @if($article->user->avatar)
                                    <img src="{{ asset('storage/' . $article->user->avatar) }}" alt="{{ $article->user->username }}" class="avatar-micro">
                                @else
                                    <div class="avatar-default-micro">
                                        <span>{{ mb_strtoupper(mb_substr($article->user->display_name ?? $article->user->username, 0, 1)) }}</span>
                                    </div>
                                @endif
                            </a>
                            <!-- Displays author's name with link that redirects in profile and formatted date the article was published -->
                            <span class="meta-text">
                                by <a href="{{ route('user.profile', $article->user->username) }}" class="meta-link">{{ $article->user->display_name ?? $article->user->username }}</a>
                                &middot; {{ $article->created_at->format('M j, Y') }}
                            </span>
                        </div>

                        <div class="article-text-body">
                            <h2 class="article-title-large">
                                <!-- Displays article's title with link that redirects to show.blade -->
                                <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                            </h2>
                            <p class="article-subtitle-excerpt">
                                {!! Str::limit(strip_tags($article->body), 10) !!}
                            </p>
                        </div>
                        <!-- Like, Save , Repost and comment buttons with count -->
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
                    </div>
                    <!-- Checks if media relation has data -->
                    @if($article->media && $article->media->isNotEmpty())
                        <div class="article-thumbnail">
                            <!-- Image/link that redirects to the full view of article and displays the first media of article -->
                            <a href="{{ route('articles.show', $article->id) }}">
                                <img src="{{ asset('storage/' . $article->media->first()->file_path) }}" alt="Thumbnail">
                            </a>
                        </div>
                    @endif

                </article>
            @empty
                <!-- If there are no articles in the array display a text -->
                <div class="no-results-global">
                    <i class="fa-solid fa-hashtag empty-icon"></i>
                    <p class="empty-message">No articles found with this tag.</p>
                </div>
            @endforelse
        </div>

        <!-- Checks if there are plenty of articles to create another page -->
        @if($articles->hasPages())
            <!-- Displays pagination buttons -->
            <div class="pagination-wrapper">
                {{ $articles->links() }}
            </div>
        @endif

    </div>
@endsection
