<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="profile-edit-page">

        <div class="page-navigation">
            <!-- Link for users.profile with param user's username and label 'Back to Profile' -->
            <a href="{{ route('user.profile', $user->username) }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Profile
            </a>
        </div>

        <div class="form-container-large">
            <header class="form-header">
                <!-- Header for texts -->
                <h1 class="page-title">Edit Profile</h1>
                <p class="meta-text">Update your personal information, bio, and social links.</p>
            </header>

            <!-- Form method for profile.update with method POST and enctype multipart for many types of files -->
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="profile-form">
                <!-- CSRF token for security-->
                @csrf
                <!-- Change method in PUT for update profile -->
                @method('PUT')

                <!-- Avatar Upload Section -->
                <div class="form-group">
                    <div class="current-avatar">
                        <!-- If user has avatar brings it from storage else displays in capital the first letter of display_name or username -->
                        @if($user->avatar)
                            <img src="{{ asset('storage/' . $user->avatar) }}" alt="Current Avatar" class="avatar-large">
                        @else
                            <div class="avatar-default-large">
                                <span>{{ mb_strtoupper(mb_substr($user->display_name ?? $user->username, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>

                    <div class="avatar-upload-input">

                        <!-- Label and input for avatar -->
                        <label for="avatar" class="form-label">Profile Picture</label>

                        <!-- Class: checks if avatar is invalid to load the suitable CSS -->
                        <!-- Accept mimes jpeg,png,webp -->
                        <input
                            type="file"
                            id="avatar"
                            name="avatar"
                            class="form-input file-input @error('avatar') is-invalid @enderror"
                            accept="image/jpeg, image/png, image/webp"
                        >
                        <p class="meta-text">Recommended: Square image, max 2MB (JPG, PNG, WEBP).</p>

                        <!-- Error message for avatar -->
                        @error('avatar')
                            <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">

                    <!-- Label for Display Name -->
                    <label for="display_name" class="form-label">Display Name</label>

                    <!--
                        Keeps the old value of display_name if were found errors in the form
                        Class : checks if display_name is invalid to load the suitable css
                    -->
                    <input
                        type="text"
                        id="display_name"
                        name="display_name"
                        value="{{ old('display_name', $user->display_name) }}"
                        class="form-input @error('display_name') is-invalid @enderror"
                        placeholder="E.g. Nick Papadopoulos"
                    >
                    <!-- Error message for display_name -->
                    @error('display_name')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <!-- Label for Username -->
                    <label for="username" class="form-label">Username</label>

                    <!--
                        Keeps the old value of username if were found errors in the form
                        Class : checks if username is invalid to load the suitable css
                    -->
                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $user->username) }}"
                        class="form-input @error('username') is-invalid @enderror"
                        required
                    >
                    <p class="meta-text">This will change your profile URL.</p>

                    <!-- Error message for username -->
                    @error('username')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">

                    <!-- Textarea for Short Bio -->
                    <label for="short_bio" class="form-label">Short Bio</label>
                    <!--
                        Keeps the old value of short_bio if were found errors in the form
                        Class : checks if short_bio is invalid to load the suitable css
                    -->
                    <textarea
                        id="short_bio"
                        name="short_bio"
                        rows="4"
                        class="form-input @error('short_bio') is-invalid @enderror"
                        placeholder="Tell the community a little about yourself..."
                    >{{ old('short_bio', $user->short_bio) }}</textarea>

                    <!-- Error message for short_bio -->
                    @error('short_bio')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <!-- Web Links (JSON) -->
                <div class="form-group">
                    <h3 class="form-label">Social & Web Links</h3>

                    @php
                        // Checks if web_links is string
                        // If it is string with json_decode converts the JavaScript data into PHP data, with param true converts data in PHP associative array
                        // If it is not string checks if web_links exists and gets it, else returns an empty array
                        $links = is_string($user->web_links) ? json_decode($user->web_links, true) : ($user->web_links ?? []);
                    @endphp

                    <!-- Website Links -->
                    <div class="link-input-group">
                        <!-- Label for personal Website -->
                        <label class="meta-text">Personal Website</label>
                        <div class="input-with-icon">
                            <span class="icon-wrapper"><i class="fa-solid fa-link"></i></span>
                            <!-- Use name= web_links[website] because we want to store the link in array web_links -->
                            <!--
                                Gets the old value if user made a mistake.
                                Checks if in the variable $links there are stored data for the key website
                                If there are displays the value else displays an empty string
                            -->
                            <input type="url" name="web_links[website]" value="{{ old('web_links.website', $links['website'] ?? '') }}" class="form-input" placeholder="https://yourwebsite.com">
                        </div>
                    </div>

                    <!-- Twitter / X Link -->
                    <div class="link-input-group">
                        <!-- Label for Twitter / X -->
                        <label class="meta-text">Twitter / X</label>
                        <div class="input-with-icon">
                            <span class="icon-wrapper"><i class="fa-brands fa-x-twitter"></i></span>
                            <!-- Use name= web_links[website] because we want to store the link in array web_links -->
                            <!--
                                Gets the old value if user made a mistake.
                                Checks if in the variable $links there are stored data for the key website
                                If there are displays the value else displays an empty string
                            -->
                            <input type="url" name="web_links[twitter]" value="{{ old('web_links.twitter', $links['twitter'] ?? '') }}" class="form-input" placeholder="https://twitter.com/yourprofile">
                        </div>
                    </div>

                    <div class="link-input-group">
                        <!-- Label for LinkedIn -->
                        <label class="meta-text">LinkedIn</label>
                        <div class="input-with-icon">
                            <span class="icon-wrapper"><i class="fa-brands fa-linkedin"></i></span>
                            <!-- Use name= web_links[linkedin] because we want to store the link in array web_links -->
                            <!--
                                Gets the old value if user made a mistake.
                                Checks if in the variable $links there are stored data for the key linkedin
                                If there are displays the value else displays an empty string
                            -->
                            <input type="text" name="web_links[linkedin]" value="{{ old('web_links.linkedin', $links['linkedin'] ?? '') }}" class="form-input" placeholder="https://linkedin.com/in/yourprofile">
                        </div>
                    </div>


                    <div class="link-input-group">
                        <!-- Label for Instagram -->
                        <label class="meta-text">Instagram</label>
                        <div class="input-with-icon">
                            <span class="icon-wrapper"><i class="fa-brands fa-instagram"></i></span>
                            <!-- Use name= web_links[instagram] because we want to store the link in array web_links -->
                            <!--
                                Gets the old value if user made a mistake.
                                Checks if in the variable $links there are stored data for the key instagram
                                If there are displays the value else displays an empty string
                            -->
                            <input type="url" name="web_links[instagram]" value="{{ old('web_links.instagram', $links['instagram'] ?? '') }}" class="form-input" placeholder="https://instagram.com/yourprofile">
                        </div>
                    </div>
                </div>

                <!-- Submit Button, Cancel Button -->
                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-floppy-disk"></i> Save Changes
                    </button>
                    <a href="{{ route('user.profile', $user->username) }}" class="btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
