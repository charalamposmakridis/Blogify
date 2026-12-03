<!-- This page gets the elements of layouts/app.blade.php -->
@extends('layouts.app')

<!-- This is the content that displays in the app.blade.php -->
@section('content')

    <!-- Whole page for auth -->
    <div class="auth-page">
        <!-- Container for login form -->
        <div class="auth-container">

            <!-- Header with labels for log in page -->
            <div class="auth-header">
                <h1 class="auth-title">Log in to your account.</h1>
                <p class="auth-subtitle">Welcome back! Please enter your details.</p>
            </div>

            <!-- Flash Success Message after a successfully action (form successfully completed ) -->
            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form with post method for log in -->
            <form method="POST" action="{{ route('login') }}" class="auth-form">
                <!--CSRF for security-->
                @csrf

                <!-- Label and field for email -->
                <!-- If a user makes a mistake in the form with old('email') the value remains -->
                <!-- Class attribute checks if the email is invalid to load the right class for CSS -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-input @error('email') is-invalid @enderror"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="Enter your email"
                    >

                    <!-- Error flash message for email -->
                    @error('email')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Input and Label for password -->
                <!-- Class attribute checks if the password is invalid to load the right class for CSS -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-input @error('password') is-invalid @enderror"
                        required
                        autocomplete="current-password"
                        placeholder="Enter your password"
                    >
                    <!-- Error flash message for password -->
                    @error('password')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Remember me label and input field (checkbox) -->
                <div class="form-actions-row">
                    <label for="remember_me" class="checkbox-label">
                        <input id="remember_me" type="checkbox" name="remember" class="form-checkbox">
                        <span class="checkbox-text">Remember me</span>
                    </label>

                    <!-- Checks if exists a route for password request for security -->
                    @if (Route::has('password.request'))
                        <!-- Route for password request -->
                        <a href="{{ route('password.request') }}" class="forgot-password-link">
                            Forgot your password?
                        </a>
                    @endif
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary btn-full">
                    Log in
                </button>
            </form>

            <!-- Footer for log in page -->
            <div class="auth-footer">
                <!-- Link for register to your account -->
                <p>Don't have an account? <a href="{{ route('register') }}" class="register-link">Sign up</a></p>
            </div>

        </div>
    </div>
@endsection
