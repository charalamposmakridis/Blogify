<!-- This page gets the elements of layouts/app.blade.php -->
@extends('layouts.app')

<!-- This is the content that displays in the app.blade.php -->
@section('content')
    <div class="auth-page">
        <div class="auth-container">

            <!-- Header with labels for verify email page -->
            <div class="auth-header">
                <h1 class="auth-title">Forgot Password</h1>
                <p class="auth-subtitle">
                    Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
                </p>
            </div>

            <!-- Checks if laravel has a message in the current session -->
            @if (session('status'))
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> {{ session('status') }}
                </div>
            @endif

            <!-- Form with POST method to enter the email for reset the password -->
            <form method="POST" action="{{ route('password.email') }}" class="auth-form">
                @csrf

                <!-- Label and field for email -->
                <!-- If a user makes a mistake in the form with old('email') the value remains -->
                <!-- Class attribute checks if the email is invalid to load the right class for CSS -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-input @error('email') is-invalid @enderror"
                        required
                        autofocus
                        placeholder="Enter the email associated with your account"
                    >

                    <!-- Error flash message for email -->
                    @error('email')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-primary btn-full">
                    Email Password Reset Link
                </button>
            </form>

            <!-- Footer with link for login to your account-->
            <div class="auth-footer">
                <p><a href="{{ route('login') }}" class="login-link">Back to log in</a></p>
            </div>

        </div>
    </div>
@endsection
