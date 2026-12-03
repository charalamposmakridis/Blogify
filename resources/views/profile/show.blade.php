<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="profile-page">

        <!-- Profile Header Section -->
        <header class="profile-header">
            <div class="profile-header-main">

                <div class="profile-user-info">
                    <div class="profile-avatar-wrapper">
                        <!-- If user has avatar brings it from storage. Alternative displays the user's username -->
                        <!-- Else displays in capital the first letter of display_name or username -->
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->username }}" class="avatar-xlarge">
                        @else
                            <div class="avatar-default-xlarge">
                                <span>{{ mb_strtoupper(mb_substr($user->display_name ?? $user->username, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="profile-text-details">
                        <!-- Display the username or display_name -->
                        <h1 class="profile-name">{{ $user->display_name ?? $user->username }}</h1>
                        <p class="profile-username meta-text">{{ '@' . $user->username }}</p>

                        <!-- If user has short bio displays it -->
                        @if($user->short_bio)
                            <div class="profile-bio typography-body">
                                {{ $user->short_bio }}
                            </div>
                        @endif

                        <!-- Checks if the web_links column database has value and it is an array -->
                        @if(!empty($user->web_links) && is_array($user->web_links))
                            <div class="profile-links-section">
                                <!-- For every web_link takes the platform as key and url as value from associative array -->
                                @foreach($user->web_links as $platform => $url)
                                    <!-- If url is valid -->
                                    @if($url)
                                        <!-- Opens url in another page -->
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="profile-link-item">
                                            <!-- Checks the value of variable platform to display the suitable icon -->
                                            @if($platform === 'website')
                                                <i class="fa-solid fa-link"></i>
                                            @elseif($platform === 'linkedin')
                                                <i class="fa-brands fa-linkedin"></i>
                                            @elseif($platform === 'twitter')
                                                <i class="fa-brands fa-x-twitter"></i>
                                            @elseif($platform === 'instagram')
                                                <i class="fa-brands fa-instagram"></i>
                                            @else
                                                <i class="fa-solid fa-globe"></i>
                                            @endif
                                            <!-- Converts the first letter in uppercase -->
                                            <span>{{ ucfirst($platform) }}</span>
                                        </a>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        <!-- Count of followers/following or 0 -->
                        <div class="profile-stats">
                            <span><strong>{{ $user->followers()->count() ?? 0 }}</strong> Followers</span>
                            <span><strong>{{ $user->following()->count() ?? 0 }}</strong> Following</span>
                        </div>
                    </div>
                </div>

                <div class="profile-actions-wrapper">
                    <!-- Only registered users can make those actions -->
                    @auth
                        <!-- Checks if the id of the registered user is different from id of profile owner -->
                        @if(auth()->id() !== $user->id)
                            <!-- Form for follow with route users.follow, param user's id and method POST -->
                            <form action="{{ route('users.follow', $user->id) }}" method="POST" class="inline-form">
                                <!-- CSRF token -->
                                @csrf
                                <!-- Checks if in the relation 'following' contains the user id (user is already a follower) and displays unfollow button -->
                                @if(auth()->user()->following->contains($user->id))
                                    <button type="submit" class="btn-secondary">
                                        <i class="fa-solid fa-user-minus"></i> Unfollow
                                    </button>
                                @else
                                    <!-- Displays follow button -->
                                    <button type="submit" class="btn-primary">
                                        <i class="fa-solid fa-user-plus"></i> Follow
                                    </button>
                                @endif
                            </form>
                        @else
                            <!-- If the current user's id is equals with id of the profile owner (current user's profile) -->
                            <!-- Displays edit profile button -->
                            <a href="{{ route('profile.edit') }}" class="btn-secondary">
                                <i class="fa-solid fa-pen"></i> Edit Profile
                            </a>
                        @endif
                    @else
                        <!-- Else if it is not registered displays link for login -->
                        <a href="{{ route('login') }}" class="btn-primary">
                            <i class="fa-solid fa-user-plus"></i> Log in to follow
                        </a>
                    @endauth
                </div>

            </div>
        </header>

        <!-- Profile Tabs -->
        <nav class="profile-tabs">
            <!-- Link for users.profile and completes the URL with username and tab -->
            <!-- Dynamic css class if tab is 'article' class = "tab-link active-tab" else is "tab-link" -->
            <a href="{{ route('user.profile', ['user' => $user->username, 'tab' => 'articles']) }}" class="tab-link {{ $tab === 'articles' ? 'active-tab' : '' }}">
                <!-- Header of tab -->
                Articles
            </a>

            <!-- Link for users.profile and completes the URL with username and tab -->
            <!-- Dynamic css class if tab is 'reposts' class = "tab-link active-tab" else is "tab-link" -->
            <a href="{{ route('user.profile', ['user' => $user->username, 'tab' => 'reposts']) }}" class="tab-link {{ $tab === 'reposts' ? 'active-tab' : '' }}">
                Reposts
            </a>

            <!-- If the current user's id is equals with id of the profile owner (current user's profile) -->
            <!-- Only owner of profile can see saved articles and notifications -->
            @if(auth()->id() === $user->id)

                <!-- Link for users.profile and completes the URL with username and tab -->
                <!-- Dynamic css class if tab is 'saves' class = "tab-link active-tab" else is "tab-link" -->
                <a href="{{ route('user.profile', ['user' => $user->username, 'tab' => 'saves']) }}" class="tab-link {{ $tab === 'saves' ? 'active-tab' : '' }}">
                    Saved
                </a>

                <!-- Link for users.profile and completes the URL with username and tab -->
                <!-- Dynamic css class if tab is 'notifications' class = "tab-link active-tab" else is "tab-link" -->
                <a href="{{ route('user.profile', ['user' => $user->username, 'tab' => 'notifications']) }}" class="tab-link {{ $tab === 'notifications' ? 'active-tab' : '' }}">
                    Notifications

                    <!-- Checks if there are unread notifications for the user and displays the number in a badge -->
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="badge-danger">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
            @endif
        </nav>

        <!-- Tab Content Area -->
        <section class="profile-tab-content">

            <!-- Checks if the current tab is 'notifications' -->
            @if($tab === 'notifications')
                <div class="notifications-list">
                    <!-- Retrieves the notifications array -->
                    @forelse($data as $notification)
                        <div class="notification-item">
                            <div class="notification-icon">
                                @php
                                    // Gets the notification type (follow,comment,like,repost)
                                    // Column type stores the whole path e.g App\Notifications\ArticleLiked
                                    $type = $notification->type;
                                @endphp

                                    <!-- Checks if the 'ArticleLiked' exists in the notification type to load the suitable icon -->
                                @if(str_contains($type, 'ArticleLiked'))
                                    <i class="fa-solid fa-hands-clapping action-icon" title="Like"></i>
                                    <!-- Checks if the 'ArticleReposted' exists in the notification type to load the suitable icon -->
                                @elseif(str_contains($type, 'ArticleReposted'))
                                    <i class="fa-solid fa-retweet action-icon" title="Repost"></i>
                                    <!-- Checks if the 'ArticleCommented' exists in the notification type to load the suitable icon -->
                                @elseif(str_contains($type, 'ArticleCommented'))
                                    <i class="fa-regular fa-comment action-icon" title="Comment"></i>
                                    <!-- Checks if the 'UserFollow' exists in the notification type to load the suitable icon -->
                                @elseif(str_contains($type, 'UserFollow') || str_contains($type, 'Follow'))
                                    <i class="fa-solid fa-user-plus action-icon" title="Follow"></i>
                                @else
                                    <i class="fa-regular fa-bell action-icon" title="Notification"></i>
                                @endif
                            </div>

                            <div class="notification-content">
                                <p class="notification-text">
                                    @php
                                        // Initials the targetUrl
                                        $targetUrl = '#';

                                        // Checks if there are notifications for this article (like,comment,repost)
                                        if(isset($notification->data['article_id'])) {
                                            // Creates the target URL: route for articles.show and takes the article_id
                                            // Checks if the type of the notification contains the string 'ArticleCommented'
                                            // If contains it adds in the route the comment section #comments else adds an empty string
                                            $targetUrl = route('articles.show', $notification->data['article_id']) . (str_contains($type, 'ArticleCommented') ? '#comments' : '');

                                        // Checks if the type of the notification contains string 'UserFollow' and if username exists in the data of notification
                                        } elseif((str_contains($type, 'UserFollow')) && isset($notification->data['username'])) {
                                            $targetUrl = route('user.profile', $notification->data['username']);
                                        }
                                    @endphp

                                        <!-- Link that redirects in the target URL -->
                                    <a href="{{ $targetUrl }}" class="meta-link">
                                        <!-- Checks if there are message for notification and displays it else displays 'New Notification' -->
                                        {{ $notification->data['message'] ?? 'New notification.' }}
                                    </a>
                                </p>
                                <!-- Date that notification created -->
                                <span class="meta-text">{{ $notification->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    @empty
                        <!-- If there are not notifications -->
                        <div class="no-results-global">
                            <p class="meta-text">No notifications to show.</p>
                        </div>
                    @endforelse
                </div>
            @else
                <!-- Articles Feed  -->
                <div class="articles-feed">
                    <!-- forelse loops through the $data array (which contains articles).
                         If $data is empty, it skips to the empty directive at the bottom.
                    -->
                    @forelse ($data as $article)
                        <article class="article-card-horizontal">
                            <div class="article-content-wrapper">

                                <!-- Top Meta Information (Category, Author, Date, Read Time) -->
                                <div class="article-meta-top">
                                    <span class="meta-text">
                                        <!-- If the user is currently on the 'reposts' tab, show a "Reposted" label -->
                                        @if($tab === 'reposts')
                                            <i class="fa-solid fa-retweet"></i> Reposted &middot;
                                        @endif

                                        In
                                        <!-- Check if the article belongs to a category. If yes, link to it; otherwise, show "General" -->
                                        @if($article->category)
                                            <a href="{{ route('categories.show', $article->category->slug) }}" class="meta-link">{{ $article->category->name }}</a>
                                        @else
                                            <span class="meta-link">General</span>
                                        @endif

                                        <!-- If we are NOT in the 'articles' tab (meaning we are in Saves or Reposts),
                                                 show the original author's name, because the profile owner might not be the author -->
                                            @if($tab !== 'articles')
                                                &middot; by <a href="{{ route('user.profile', $article->user->username) }}" class="meta-link">{{ $article->user->display_name ?? $article->user->username }}</a>
                                            @endif

                                        <!-- Display the creation date (e.g., "Oct 12") and estimated reading time -->
                                            &middot; {{ $article->created_at->format('M j') }}
                                        &middot; {{ $article->minutes_to_read ?? 1 }} min read
                                    </span>
                                </div>

                                <!-- Article Title -->
                                <div class="article-text-body">
                                    <h3 class="article-title-large">
                                        <a href="{{ route('articles.show', $article->id) }}">{{ $article->title }}</a>
                                    </h3>
                                </div>

                                <!-- Article Tags -->
                                <!-- Check if the article has tags and the collection is not empty -->
                                @if($article->tags && $article->tags->isNotEmpty())
                                    <div class="article-tags">
                                        @foreach($article->tags as $tag)
                                            <span class="tag-badge">
                                                <a href="{{ route('tags.show', $tag) }}">#{{ $tag->name }}</a>
                                            </span>
                                        @endforeach
                                    </div>
                                @endif

                                <!-- Action Buttons (Like, Comment, Repost, Save, Options) -->
                                <div class="article-actions-bar">

                                    <!-- Left Side Actions: Like, Comment, Repost -->
                                    <div class="article-actions-left">

                                        <!-- Like Button Form -->
                                        <form action="{{ route('articles.like', $article->id) }}" method="POST" class="inline-form">
                                            @csrf
                                            @php
                                                // This PHP code checks if the registered user has already liked the article
                                                $hasLiked = auth()->check() && auth()->user()->likedArticles && auth()->user()->likedArticles->contains($article->id);
                                            @endphp
                                            <button type="submit" class="action-icon-btn" title="Like">
                                                <i class="fa-solid fa-hands-clapping {{ $hasLiked ? 'saved-icon' : '' }}"></i>
                                                <span class="action-count">{{ $article->liked_by_users_count ?? 0 }}</span>
                                            </button>
                                        </form>

                                        <!-- Comments Link (Navigates directly to the #comments anchor in the article page) -->
                                        <a href="{{ route('articles.show', $article->id) }}#comments" class="action-icon-btn meta-link" title="Comments">
                                            <i class="fa-regular fa-comment"></i>
                                            <span class="action-count">{{ $article->comments_count ?? 0 }}</span>
                                        </a>

                                        <!-- Repost Button Form -->
                                        <form action="{{ route('articles.repost', $article->id) }}" method="POST" class="inline-form">
                                            @csrf
                                            @php
                                                // Checks if user has already reposted the article
                                                $hasReposted = auth()->check() && auth()->user()->repostedArticles && auth()->user()->repostedArticles->contains($article->id);
                                            @endphp
                                            <button type="submit" class="action-icon-btn" title="Repost">
                                                <i class="fa-solid fa-retweet {{ $hasReposted ? 'saved-icon' : '' }}"></i>
                                                <span class="action-count">{{ $article->reposted_by_users_count ?? 0 }}</span>
                                            </button>
                                        </form>
                                    </div>

                                    <!-- Right Side Actions: Save and Dropdown Options -->
                                    <div class="article-actions-right">

                                        <!-- Save/Bookmark Button Form -->
                                        <form action="{{ route('articles.save', $article->id) }}" method="POST" class="inline-form">
                                            @csrf
                                            <button type="submit" class="action-icon-btn" title="Save">
                                                @auth
                                                    {{-- Check if the authenticated user has already saved this article to show a solid/filled icon --}}
                                                    @php
                                                        $hasSaved = auth()->user()->articlesSaved && auth()->user()->articlesSaved->contains($article->id);
                                                    @endphp
                                                    <i class="fa-bookmark {{ $hasSaved ? 'fa-solid saved-icon' : 'fa-regular' }}"></i>
                                                @else
                                                    <i class="fa-regular fa-bookmark"></i>
                                                @endauth
                                            </button>
                                        </form>

                                        <!-- Dropdown Menu for Extra Options (Edit, Delete, Follow) -->
                                        @auth
                                            <div class="dropdown-container">
                                                <button class="action-icon-btn dropdown-toggle" title="More options">
                                                    <i class="fa-solid fa-ellipsis"></i>
                                                </button>
                                                <div class="dropdown-menu">
                                                    <!-- If the logged-in user is the author of the article, show Edit and Delete options -->
                                                    @if(auth()->id() === $article->user_id)
                                                        <a href="{{ route('articles.edit', $article->id) }}" class="dropdown-item">
                                                            <i class="fa-solid fa-pen"></i> Edit Article
                                                        </a>
                                                        <form action="{{ route('articles.destroy', $article->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this article?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="dropdown-item text-danger">
                                                                <i class="fa-solid fa-trash"></i> Delete Article
                                                            </button>
                                                        </form>
                                                        <!-- If the logged-in user is NOT the author, show Follow/Unfollow options for the author -->
                                                    @else
                                                        <form action="{{ route('users.follow', $article->user->id) }}" method="POST">
                                                            @csrf
                                                            @if(auth()->user()->isFollowing($article->user))
                                                                <button type="submit" class="dropdown-item text-danger">
                                                                    <i class="fa-solid fa-user-minus"></i> Unfollow {{ $article->user->username }}
                                                                </button>
                                                            @else
                                                                <button type="submit" class="dropdown-item text-success">
                                                                    <i class="fa-solid fa-user-plus"></i> Follow {{ $article->user->username }}
                                                                </button>
                                                            @endif
                                                        </form>
                                                    @endif
                                                </div>
                                            </div>
                                        @endauth
                                    </div>
                                </div>

                            </div>
                        </article>
                        <!-- If $data is empty, the forelse loop ends here and displays this fallback UI -->
                    @empty
                        <div class="no-results-global">
                            <i class="fa-solid fa-file-lines empty-icon"></i>
                            <p class="meta-text">No articles found in this tab.</p>
                        </div>
                    @endforelse
                </div>
            @endif

            <!--Pagination -->
            <!-- If the $data has enough items to create multiple pages, render the pagination links -->
            @if($data->hasPages())
                <div class="pagination-wrapper">
                    {{ $data->links() }}
                </div>
            @endif
        </section>
    </div>
@endsection
