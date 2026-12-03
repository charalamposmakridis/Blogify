<!DOCTYPE html>
<!-- Gets the local language for project -->
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- From .env file gets the app name and puts an alt name 'Blogify' -->
    <title>{{ config('app.name', 'Blogify') }}</title>

    <!-- This Google server is responsible for font family CSS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <!-- This Google server is responsible for core files of font family -->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Font Family -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap&subset=greek" rel="stylesheet">

    <!-- Logo for Blogify (stored in resources) -->
    <link rel="icon" href="{{ asset('blogify.svg') }}" type="image/svg+xml">
    <!-- Font Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Link for main CSS file -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <!-- Include the side navigation bar we created in navigation.blade.php -->
    @include('layouts.navigation')

    <!-- Main container of our pages -->
    <main class="main-content">
        <!-- Inherits the content of every page in the project -->
        @yield('content')
    </main>

</body>
</html>
