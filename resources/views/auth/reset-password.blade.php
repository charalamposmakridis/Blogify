<!-- This page gets the elements of layouts/app.blade.php -->
@extends('layouts.app')

<!-- This is the content that displays in the app.blade.php -->
@section('content')
    <div class="auth-page">
        <div class="auth-container">

            <!-- Header with labels for log in page -->
            <div class="auth-header">
                <h1 class="auth-title">Reset Password</h1>
                <p class="auth-subtitle">Enter your email and create a new password for your account.</p>
            </div>

            <!-- Form with post method for Password Reset -->
            <form method="POST" action="{{ route('password.store') }}" class="auth-form">
                <!-- CSRF for security -->
                @csrf

                <!-- Hidden input with value the token from url -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Label and field for email-->
                <!-- If a user makes a mistake in the form with old('email') the value remains -->
                <!-- Class attribute checks if the email is invalid to load the right class for CSS -->
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email', $request->email) }}"
                        class="form-input @error('email') is-invalid @enderror"
                        required
                        autofocus
                        autocomplete="username"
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
                    <label for="password" class="form-label">New Password</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-input @error('password') is-invalid @enderror"
                        required
                        autocomplete="new-password"
                        placeholder="Create a new strong password"
                    >
                    <!-- Error flash message for password -->
                    @error('password')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Input and Label for Confirm New Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm New Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-input"
                        required
                        autocomplete="new-password"
                        placeholder="Repeat your new password"
                    >
                </div>

                <!-- Submit Button for reset password -->
                <button type="submit" class="btn-primary btn-full">
                    Reset Password
                </button>
            </form>

        </div>
    </div>
@endsection
