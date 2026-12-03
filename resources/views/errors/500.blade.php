<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 - Server Error</title>
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>

<div class="error-page-container">
    <div class="error-content">

        <div class="error-icon-wrapper">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>

        <!-- Status Code -->
        <h1 class="error-code">500</h1>

        <!-- Status message -->
        <h2 class="error-title">Server Error</h2>

        <p class="error-description">
            Oops, something went wrong on our end. We are looking into it right now. Please try again in a few minutes.
        </p>

        <!-- Redirects feed -->
        <div class="error-actions">
            <a href="{{ route('home') }}" class="btn-primary">
                Return to Feed
            </a>
        </div>

    </div>
</div>

</body>
</html>
