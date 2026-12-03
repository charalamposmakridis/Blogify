<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Denied</title>
    <!-- Connection with CSS file -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="error-body">

<div class="error-page-container">
    <div class="error-content">

        <div class="error-icon-wrapper">
            <i class="fa-solid fa-lock"></i>
        </div>

        <!-- Status Code -->
        <h1 class="error-code">403</h1>

        <!-- Status Message -->
        <h2 class="error-title">Access Denied</h2>

        <p class="error-description">
            You don't have permission to access this page. This action is restricted to the account owner or authorized users.
        </p>

        <!-- Redirects in feed -->
        <div class="error-actions">
            <a href="{{ route('home') }}" class="btn-primary">
                Return to Feed
            </a>
        </div>

    </div>
</div>

</body>
</html>
