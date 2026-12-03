<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="search-page">
        <!-- Search Header and Form -->
        <div class="search-header">
            <!-- Title for search page -->
            <h1 class="page-title">Search</h1>

            <!-- Form for search with route search.index and method GET -->
            <form action="{{ route('search.index') }}" method="GET" class="search-form">
                <div class="search-input-wrapper">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                    <!--
                        type = "search" : informs the browser that is a search field to
                        name = "q" : parameter name that sends to the Controller (url after search is ?q=search_word
                        value = query : after the search the field displays the value of query
                        autofocus : when the page loads cursor puts in the search field
                    -->
                    <input
                        type="search"
                        name="q"
                        placeholder="Search for users, articles, categories or tags..."
                        value="{{ $query }}"
                        class="search-input"
                        autofocus
                    >
                    <!-- Search button -->
                    <button type="submit" class="btn-search">Search</button>
                </div>
            </form>
        </div>

        <!-- Search Results -->
        <div class="search-results">
            <!--If the query is not null is not empty and it exists -->
            @if($query)
                <!-- For UX displays the query -->
                <p class="search-meta">Results for: <strong>{{ $query }}</strong></p>

                <!-- Checks if the user's list is not empty  -->
                @if($users->isNotEmpty())
                    <section class="search-section">
                        <h2 class="section-title">Users</h2>
                        <div class="users-grid">
                            <!--Retrieves the array of the user that were found-->
                            @foreach($users as $user)
                                <!--Link for users.profile-->
                                <a href="{{ route('user.profile', $user->username) }}" class="result-user-item">
                                    <!--If user has avatar displays the avatar from storage else displays in capital the first letter of username or display name-->
                                    @if($user->avatar)
                                        <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}" class="avatar">
                                    @else
                                        <div class="avatar-default">
                                            <span>{{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}</span>
                                        </div>
                                    @endif
                                    <!--Displays the display_name or username and the username with @-->
                                    <div class="user-info">
                                        <span class="display-name">{{ $user->display_name ?? $user->username }}</span>
                                        <span class="username">{{ '@' . $user->username }}</span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif

                <!-- Categories & Tags Results -->
                @if($categories->isNotEmpty() || $tags->isNotEmpty())
                    <section class="search-section meta-section">
                        <!--if categories found-->
                        @if($categories->isNotEmpty())
                            <div class="meta-group">
                                <!--Label for categories-->
                                <h2 class="section-title">Categories</h2>
                                <div class="pills-list">
                                    <!--Retrieves the category's table with link for categories.show and param category slug-->
                                    @foreach($categories as $category)
                                        <a href="{{ route('categories.show', $category->slug) }}" class="pill category-pill">{{ $category->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!--If tags found-->
                        @if($tags->isNotEmpty())
                            <div class="meta-group">
                                <!--Label for tags-->
                                <h2 class="section-title">Tags</h2>
                                <div class="pills-list">
                                    <!--Retrieves the tag's table with link for tags.show and tag slug-->
                                    @foreach($tags as $tag)
                                        <a href="{{ route('tags.show', $tag->slug) }}" class="pill tag-pill">#{{ $tag->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>
                @endif

                <!-- Articles Results -->
                <section class="search-section">
                    <!--Title of the page-->
                    <h2 class="section-title">Articles</h2>

                    <!--Checks if article list were found is not empty-->
                    @if($articles->isNotEmpty())
                        <div class="articles-list">
                            <!--Retrieves the article's array-->
                            @foreach($articles as $article)
                                <article class="result-article-item">
                                    <h3>
                                        <!-- Link/title that redirects in articles.show with param article's id -->
                                        <a href="{{ route('articles.show', $article->id) }}" class="article-title">{{ $article->title }}</a>
                                    </h3>
                                    <div class="article-meta">
                                        <!--Author's username-->
                                        <span class="article-author">
                                            <i class="fa-regular fa-user"></i> {{ $article->user->username }}
                                        </span>
                                        <!--If article has category displays the category name-->
                                        @if($article->category)
                                            <span class="article-category">
                                                <i class="fa-regular fa-folder"></i> {{ $article->category->name }}
                                            </span>
                                        @endif
                                        <!--date the article was published-->
                                        <span class="article-date">{{ $article->created_at->diffForHumans() }}</span>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <!-- Pagination for articles -->
                        <div class="pagination-wrapper">
                            {{ $articles->links() }}
                        </div>
                    @else
                        <!-- If there are not results for articles displays the label-->
                        <p class="no-results">No relevant articles found.</p>
                    @endif
                </section>

                <!-- If absolutely nothing is found -->
                @if($users->isEmpty() && $categories->isEmpty() && $tags->isEmpty() && $articles->isEmpty())
                    <div class="no-results-global">
                        <i class="fa-regular fa-face-frown empty-icon"></i>
                        <p>Nothing was found for "<strong>{{ $query }}</strong>". Try using different keywords.</p>
                    </div>
                @endif
            @else
                <!-- State before user searches -->
                <div class="search-placeholder">
                    <i class="fa-solid fa-magnifying-glass placeholder-icon"></i>
                    <p>Type something to start searching.</p>
                </div>
            @endif
        </div>
    </div>
@endsection
