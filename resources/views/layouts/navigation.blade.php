<!-- Whole side navigation -->
<aside class="sidebar">
    <!-- Navigation logo and project name -->
    <div class="sidebar-logo">
        <!-- If user clicks in logo or name redirects in home page (feed) -->
        <a href="{{ route('home') }}" class="logo-link">
            @include('svg.logo')
            <!-- Label for logo -->
            <span class="logo-text">{{config('app.name')}}</span>
        </a>
    </div>

    <!-- Navigation items
         if user is guest, navigation items are (home,search, login)
    -->
    <nav class="sidebar-nav">
        <!-- Link for For You page -->
        <a href="{{ route('home') }}" class="nav-item">
            <span class="nav-icon"><i class="fa-solid fa-house"></i></span>
            <!-- Label for For You page -->
            <span class="nav-text">For You</span>
        </a>

        <!-- Link for search page -->
        <a href="{{route('search.index')}}" class="nav-item">
            <span class="nav-icon"><i class="fa-solid fa-magnifying-glass"></i></span>
            <!-- Label for Search -->
            <span class="nav-text">Search</span>
        </a>

        <!-- If user is registered, navigation items are (home,search,notifications,write,profile) -->
        @auth
            <!-- if a user clicks the notification item
                 redirects in user.profile (with dynamic param 'user' => auth()->user()->username ) in the tab notifications
            -->
            <a href="{{ route('user.profile', ['user' => auth()->user()->username, 'tab' => 'notifications']) }}" class="nav-item nav-notifications">
                <span class="nav-icon notification-wrapper">
                    <i class="fa-regular fa-heart"></i>

                    <!-- Checks if user has unread notifications -->
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <!-- If has unread notifications displays a badge with number of unread notifications ( count() ) -->
                        <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </span>
                <!-- Label of notifications item -->
                <span class="nav-text">Notifications</span>
            </a>

            <!-- Link for create an article -->
            <a href="{{ route('articles.create') }}" class="nav-item">
                <span class="nav-icon"><i class="fa-solid fa-plus"></i></span>
                <!-- Label for navigation item -->
                <span class="nav-text">Write</span>
            </a>

            <!-- Navigation item for user's profile -->
            <!-- Link that redirects in users.profile with dynamic param ( auth()->user()->username ) -->
            <a href="{{ route('user.profile', auth()->user()->username) }}" class="nav-item nav-profile">
                <span class="nav-icon profile-wrapper">
                    <!-- Checks if user has an avatar to display in the navigation -->
                    @if(auth()->user()->avatar)
                        <!-- If there is avatar with asset method creates the url -->
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Profile" class="profile-avatar">
                    @else

                        <div class="profile-avatar-default">
                            <!-- If there is not an avatar displays the first letter inside the avatar -->
                            <!-- With method  strtoupper the string is capitalized -->
                            <!-- With method substr we cut the string. 0: starts from the first letter 1: stops in the second letter (keeps the first letter) -->
                            <span>{{ mb_strtoupper(mb_substr(auth()->user()->display_name ?? auth()->user()->username, 0, 1)) }}</span>
                        </div>
                    @endif
                </span>
                <!-- Label for Profile -->
                <span class="nav-text">Profile</span>
            </a>
        @endauth

        <!-- If the user is guest-->
        @guest
            <!-- Link for login route -->
            <a href="{{ route('login') }}" class="nav-item">
                <span class="nav-icon"><i class="fa-solid fa-arrow-right-to-bracket"></i></span>
                <!-- Label for login -->
                <span class="nav-text">Log in</span>
            </a>
        @endguest
    </nav>

    <!-- Element for live clock-->
    <div id="time"></div>
</aside>
@auth
    <!-- Footer of sidebar -->
    <div class="sidebar-footer">
        <!-- Form with method POST for users to logout -->
        <form method="POST" action="{{ route('logout') }}">
            <!-- Use csrf for security reasons -->
            <!-- Generates a random token and every time this form runs checks if the token equals with the token of the session -->
            @csrf

            <!-- Button for logout -->
            <button type="submit" class="nav-item btn-logout">
                <span class="nav-icon"><i class="fa-solid fa-arrow-right-from-bracket"></i></span>

                <!-- Label for logout -->
                <span class="nav-text">Log out</span>
            </button>
        </form>
    </div>
@endauth
<script src="{{asset('javascript/clock.js')}}"></script>
