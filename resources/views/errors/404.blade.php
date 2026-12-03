<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>

<div class="error-page-container">
    <div class="error-content">

        <div class="error-icon-wrapper">
            <i class="fa-solid fa-map-location-dot"></i>
        </div>

        <!-- Status Code -->
        <h1 class="error-code">404</h1>
        <!-- Status Message -->
        <h2 class="error-title">Page Not Found</h2>

        <p class="error-description">
            We couldn't find the page you're looking for. It might have been removed, renamed, or didn't exist in the first place.
        </p>

        <div class="error-actions">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn-secondary">
                Go Back
            </a>
            <a href="{{ route('home') }}" class="btn-primary">
                Return to Feed
            </a>
        </div>
    </div>
</div>

</body>
</html>
