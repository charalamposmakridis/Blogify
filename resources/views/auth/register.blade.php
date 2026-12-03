<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="auth-page">
        <div class="auth-container">

            <!-- Header for registration page -->
            <div class="auth-header">
                <h1 class="auth-title">Create an account</h1>
                <p class="auth-subtitle">Join Blogify today and connect with others.</p>
            </div>

            <!-- Form with post method for register -->
            <form method="POST" action="{{ route('register') }}" class="auth-form">
                <!--CSRF token for security-->
                @csrf

                <!-- Label and Field for Name -->
                <!-- If a user makes a mistake in the form with old('name') the value remains -->
                <!-- Class attribute checks if the name is invalid to load the right class for CSS -->
                <div class="form-group">
                    <label for="name" class="form-label">Full Name</label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="form-input @error('name') is-invalid @enderror"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Full Name"
                    >

                    <!-- Error flash message for Name -->
                    @error('name')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Label and Field for Username -->
                <!-- If a user makes a mistake in the form with old('username') the value remains -->
                <!-- Class attribute checks if the name is invalid to load the right class for CSS -->
                <div class="form-group">
                    <label for="username" class="form-label">Username</label>
                    <input
                        id="username"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        class="form-input @error('username') is-invalid @enderror"
                        required
                        autocomplete="username"
                        placeholder="Username"
                    >
                    <!-- Error flash message for Username -->
                    @error('username')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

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
                        autocomplete="email"
                        placeholder="you@example.com"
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
                        autocomplete="new-password"
                        placeholder="Create a strong password"
                    >

                    <!-- Error flash message for password -->
                    @error('password')
                    <span class="error-message">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                    </span>
                    @enderror
                </div>

                <!-- Input and Label for Confirm Password -->
                <div class="form-group">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        class="form-input"
                        required
                        autocomplete="new-password"
                        placeholder="Repeat your password"
                    >
                </div>

                <!-- Submit Button for sign up -->
                <button type="submit" class="btn-primary btn-full">
                    Sign up
                </button>
            </form>

            <!-- Link to Login page -->
            <div class="auth-footer">
                <p>Already have an account? <a href="{{ route('login') }}" class="login-link">Log in</a></p>
            </div>

        </div>
    </div>
@endsection
