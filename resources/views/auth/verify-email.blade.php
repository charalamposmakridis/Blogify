<!-- This page gets the elements of layouts/app.blade.php -->
@extends('layouts.app')

<!-- This is the content that displays in the app.blade.php -->
@section('content')
    <div class="auth-page">
        <div class="auth-container">

            <!-- Header with labels for verify email page -->
            <div class="auth-header">
                <h1 class="auth-title">Verify your email address</h1>
                <p class="auth-subtitle">
                    Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn't receive the email, we will gladly send you another.
                </p>
            </div>

            <!-- If the status of the current session is verification-sent-link -->
            @if (session('status') == 'verification-link-sent')
                <div class="alert alert-success">
                    <i class="fa-solid fa-circle-check"></i> A new verification link has been sent to the email address you provided during registration.
                </div>
            @endif

            <div class="auth-actions-row verify-actions">
                <!-- Form method to send a verification email -->
                <form method="POST" action="{{ route('verification.send') }}" class="inline-form">
                    <!-- CSRF for security -->
                    @csrf
                    <button type="submit" class="btn-primary">
                        Resend Verification Email
                    </button>
                </form>

                <!-- Form with link to logout -->
                <form method="POST" action="{{ route('logout') }}" class="inline-form">
                    @csrf
                    <button type="submit" class="btn-secondary">
                        Log Out
                    </button>
                </form>
            </div>

        </div>
    </div>
@endsection
