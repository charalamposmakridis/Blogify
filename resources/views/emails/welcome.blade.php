<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>Welcome to Blogify</title>
    <!-- Inter loads in clients that allow web fonts (Apple Mail etc.); others fall back to the system font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Palette: bg #fafaf9 · card #ffffff · ink #1c1917 · muted #78716c · border #e7e5e4 · accent #2563eb */
        body {
            margin: 0;
            padding: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #fafaf9;
            -webkit-font-smoothing: antialiased;
        }
        .wrapper {
            width: 100%;
            background-color: #fafaf9;
            padding: 40px 16px;
            box-sizing: border-box;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #e7e5e4;
            border-radius: 16px;
            overflow: hidden;
        }
        .header {
            background-color: #ffffff;
            padding: 28px 20px 24px;
            text-align: center;
            border-bottom: 1px solid #e7e5e4;
        }
        .brand {
            margin: 0;
            color: #0c0a09;
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .hero {
            padding: 40px 30px 20px;
            text-align: center;
        }
        .hero__title {
            margin: 0 0 14px;
            color: #0c0a09;
            font-size: 26px;
            font-weight: 700;
            line-height: 1.25;
            letter-spacing: -0.5px;
        }
        .hero__text {
            margin: 0;
            color: #78716c;
            font-size: 16px;
            line-height: 1.6;
        }
        .content {
            padding: 0 30px 40px;
        }
        .text {
            color: #1c1917;
            font-size: 16px;
            line-height: 1.6;
            margin: 0 0 15px;
        }
        .text strong {
            color: #0c0a09;
        }
        .cta {
            text-align: center;
            margin: 32px 0;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
            text-decoration: none;
            padding: 13px 28px;
            border-radius: 8px;
            font-size: 16px;
        }
        .btn:hover {
            background-color: #1d4ed8;
        }
        .section-title {
            color: #0c0a09;
            font-size: 18px;
            font-weight: 700;
            margin: 36px 0 18px;
            border-bottom: 1px solid #e7e5e4;
            padding-bottom: 10px;
        }
        .steps {
            color: #1c1917;
            font-size: 16px;
            line-height: 1.6;
            padding-left: 20px;
            margin: 0 0 28px;
        }
        .steps__item {
            margin-bottom: 14px;
        }
        .steps__item:last-child {
            margin-bottom: 0;
        }
        .steps__title {
            color: #0c0a09;
        }
        .steps__title a {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
        }
        .steps__title a:hover {
            color: #1d4ed8;
            border-bottom-color: #1d4ed8;
        }
        .steps__text {
            color: #78716c;
            font-size: 15px;
        }
        .divider {
            border: none;
            border-top: 1px solid #e7e5e4;
            margin: 28px 0;
        }
        .signature {
            color: #0c0a09;
        }
        .footer {
            background-color: #fafaf9;
            padding: 24px 30px;
            text-align: center;
            border-top: 1px solid #e7e5e4;
        }
        .footer__text {
            color: #78716c;
            font-size: 12px;
            line-height: 1.5;
            margin: 0 0 10px;
        }
        .footer__text:last-child {
            margin: 0;
        }
        .footer__text strong {
            color: #44403c;
        }

        a {
            color: #2563eb;
        }

        /* Small screens */
        @media only screen and (max-width: 480px) {
            .wrapper { padding: 20px 10px; }
            .hero { padding: 32px 20px 16px; }
            .content { padding: 0 20px 32px; }
            .hero__title { font-size: 22px; }
            .btn { display: block; }
            .footer { padding: 20px; }
        }
    </style>
</head>
<body>

<div class="wrapper">
    <div class="container">

        <!-- Title of the webapp -->
        <div class="header">
            <h2 class="brand">{{ config('app.name') }}</h2>
        </div>

        <div class="card">

            <div class="hero">
                <!-- With $user (from WelcomeUserEmail) we take user's username -->
                <h1 class="hero__title">Welcome to Blogify, {{ $user->username }}.</h1>
                <p class="hero__text">Here people share articles, ideas, and stories, and good reads find their audience.</p>
            </div>

            <div class="content">
                <!-- Prints the display_name or the username-->
                <p class="text">Hi <strong>{{ $user->display_name ?? $user->username }}</strong>,</p>

                <p class="text">
                    Your account is ready. You can read articles from writers you care about,
                    discuss with other readers, and publish your own writing.
                </p>

                <p class="cta">
                    <!-- Route for feed-->
                    <!-- Colors are inline on purpose: Gmail overrides link colors set only in <style> -->
                    <a class="btn" href="{{ route('home') }}" style="display:inline-block; background-color:#2563eb; color:#ffffff; font-weight:600; text-decoration:none; padding:13px 28px; border-radius:8px; font-size:16px;">
                        <span style="color:#ffffff;">Start your first read</span>
                    </a>
                </p>

                <h2 class="section-title">Get started in three steps</h2>

                <ol class="steps">
                    <li class="steps__item">
                        <strong class="steps__title">
                            <!-- Route for editing profile -->
                            <a href="{{ route('profile.edit') }}" style="color:#2563eb; text-decoration:none;">Complete your profile.</a>
                        </strong>
                        <br>
                        <span class="steps__text">Add a photo and a short bio so others know who you are.</span>
                    </li>
                    <li class="steps__item">
                        <strong class="steps__title">
                            <!-- Route for searching -->
                            <a href="{{ route('search.index') }}" style="color:#2563eb; text-decoration:none;">Follow topics and writers.</a>
                        </strong>
                        <br>
                        <span class="steps__text">Choose what interests you and your feed will fill with articles worth reading.</span>
                    </li>
                    <li class="steps__item">
                        <strong class="steps__title">
                            <!-- Route for create -->
                            <a href="{{ route('articles.create') }}" style="color:#2563eb; text-decoration:none;">Publish your first article</a>
                        </strong>
                        <br>
                        <span class="steps__text">Write in the Blogify editor, add images, and share it with the community.</span>
                    </li>
                </ol>

                <hr class="divider">

                <p class="text">
                    Happy reading,<br>
                    <strong class="signature">The {{ config('app.name') }} team</strong>
                </p>
            </div>

        </div>

        <div class="footer">
            <p class="footer__text">You received this email because you created a Blogify account with the address <strong>{{ $user->email }}</strong>.</p>
            <p class="footer__text">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>

    </div>
</div>

</body>
</html>
