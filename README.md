# Blogify

Blogify is a blogging and social reading platform built with **Laravel 13**. Users write rich-text articles, follow other authors, and interact with posts through likes, reposts, saves and comments. Every piece of user content goes through automated moderation (a profanity list plus the OpenAI Moderation API), and an **Explore** tab pulls in fresh articles from [dev.to](https://dev.to).

---

## Table of contents

- [Features](#features)
- [Tech stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the application](#running-the-application)
- [Content moderation](#content-moderation)
- [Artisan commands and scheduler](#artisan-commands-and-scheduler)
- [Routes](#routes)
- [Database schema](#database-schema)
- [Authorization](#authorization)
- [File storage](#file-storage)
- [Images, video and PDF in articles](#images-video-and-pdf-in-articles)
- [Project structure](#project-structure)
- [Known limitations](#known-limitations)
- [Credits](#credits)

---

## Features

**Accounts**
- Registration with name, username, email and password; login with "remember me" and rate limiting (5 failed attempts); logout.
- Password reset by email.
- A welcome email is sent (queued) when a user registers.

**Articles**
- Create, edit and delete articles with the **CKEditor 5** rich-text editor (headings, fonts, bold/italic, links, lists, tables, block quotes, media embeds).
- Images can be uploaded straight from the editor; videos and PDFs are added by **link** (see [Images, video and PDF in articles](#images-video-and-pdf-in-articles)).
- Optional cover image, one category (required) and any number of tags (type a tag and press Enter or comma).
- Automatic unique slug and an estimated reading time (200 words per minute).
- Only the author can edit or delete an article.

**Feed**
- **For You** tab: guests see all articles; logged-in users see their own articles plus the ones from authors they follow. Paginated, 15 per page.
- **Explore** tab: the latest articles from the dev.to API, refreshed every 5 minutes by the scheduler and served from the cache. Each item links to the original article on dev.to.

**Social interactions**
- Like, repost and save articles (each is a toggle).
- Follow and unfollow authors.
- Comment on articles and delete your own comments.
- Notifications (stored in the database) when someone likes, reposts or comments on your article, or follows you.

**Profiles**
- Public profile at `/users/{username}` with tabs for **Articles** and **Reposts**.
- Private tabs, visible only to the profile owner: **Saved** and **Notifications**. Opening the Notifications tab marks everything as read; the sidebar shows an unread badge.
- Profile editing: display name, username, short bio, avatar and links (website, Twitter/X, LinkedIn, Instagram).

**Discovery**
- Search across articles (title and body), users (username and display name), categories and tags.
- Category pages (30 categories are seeded) and tag pages.

**Housekeeping and UX**
- Daily cleanup of uploaded media that never ended up in an article.
- Custom 403, 404 and 500 pages.
- Responsive custom CSS design, with a live clock in the sidebar.

---

## Tech stack

| Layer | Technology |
|---|---|
| Language / framework | PHP ^8.3, Laravel ^13.17 (lock file: 13.40) |
| Auth scaffolding | Laravel Breeze 2.4 (dev dependency) |
| Database | SQLite by default; MySQL, MariaDB, PostgreSQL and SQL Server are available through `config/database.php` |
| Queue / cache / sessions | `database` driver for all three (defaults in `.env.example`) |
| Moderation | [`blaspsoft/blasp`](https://packagist.org/packages/blaspsoft/blasp) ^4.5 and the OpenAI Moderation API (`omni-moderation-latest`) |
| External content | dev.to public API |
| Frontend | Blade templates, plain custom CSS (`public/css/style.css`), Font Awesome 6.5.1 (CDN), Inter font (Google Fonts), CKEditor 5 super-build 39.0.1 (CDN) |

> The project was created from the Laravel skeleton with Breeze, so `composer.json` and `package.json` also include default development tooling (PHPUnit, Pint, Pail, Tinker, Vite, Tailwind, Alpine). The application itself does not rely on any of it.

---

## Requirements

- PHP **8.3** or newer, with the usual Laravel extensions (`mbstring`, `openssl`, `pdo`, `fileinfo`, `curl`, `xml`, `ctype`, `json`, `tokenizer`) and `pdo_sqlite` if you keep SQLite
- [Composer](https://getcomposer.org/)
- An **OpenAI API key** (needed for content moderation, see [Configuration](#configuration))
- Outbound internet access (OpenAI, dev.to, and the CDNs for CKEditor, Font Awesome and Google Fonts)

---

## Installation

### Quick start

The project ships with a helper command, `php artisan project:setup`, that takes care of the Laravel-specific steps that are easy to forget. The shortest path to a working install is:

```bash
git clone https://github.com/charalamposmakridis/Blogify.git Blogify
cd Blogify

composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed

# add OPENAI_API=<your key> to .env (see Configuration), then:
php artisan project:setup
```

`project:setup` runs, in order:

1. `storage:link` (only if `public/storage` does not exist yet)
2. `app:clean-orphan-media`
3. `app:fetch-external-articles` (fills the Explore tab right away)
4. `queue:work` (this keeps running and occupies the terminal; it processes the welcome emails and the article moderation jobs)

It does **not** install dependencies, create `.env`, generate the key, run migrations or seed the database, which is why those commands come first. It also does not start the web server or the scheduler, so open two more terminals:

```bash
php artisan serve              # http://localhost:8000
php artisan schedule:work      # keeps the Explore feed and media cleanup running
```

### Manual installation

If you prefer to run each step yourself:

```bash
# 1. Get the code
git clone https://github.com/charalamposmakridis/Blogify.git Blogify
cd Blogify

# 2. Install PHP dependencies
composer install

# 3. Create your environment file and application key
cp .env.example .env
php artisan key:generate

# 4. Create the SQLite database file (skip if you use MySQL/PostgreSQL)
touch database/database.sqlite

# 5. Create the tables and seed the 30 categories
php artisan migrate --seed

# 6. Expose uploaded files at /storage
php artisan storage:link
```

> **Seeding is required.** Publishing an article requires choosing a category, and categories only exist after `php artisan db:seed` (the `CategorySeeder`).

Alternatively, `composer run setup` installs dependencies, copies `.env`, generates the key and runs the migrations. It also runs `npm install` and `npm run build`, which this project does not need (the UI is plain CSS), so the manual steps above are enough. It does **not** seed the database or create the storage link, so run `php artisan db:seed` and `php artisan storage:link` afterwards.

---

## Configuration

Edit `.env` after copying it from `.env.example`.

| Variable | Notes |
|---|---|
| `APP_NAME` | Shown in the sidebar and the page title. Set it to `Blogify`. |
| `APP_URL` | **Must match the URL you actually serve the app from** (for example `http://localhost:8000`). Uploaded media are stored as `APP_URL/storage/...` inside article bodies, and the app compares those URLs to attach media to articles. |
| `OPENAI_API` | Your OpenAI API key. The variable is named `OPENAI_API` (read in `config/services.php`) and is **not** listed in `.env.example`, so add it yourself. |
| `DB_CONNECTION` | `sqlite` by default. For MySQL/PostgreSQL also set `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. |
| `QUEUE_CONNECTION` | `database` by default. A queue worker must be running (see below). |
| `MAIL_MAILER` etc. | Defaults to `log`, so emails (welcome message, password reset) are written to `storage/logs/laravel.log`. Configure an SMTP provider for real delivery. |
| `SESSION_DRIVER`, `CACHE_STORE` | `database` by default. The Explore feed is kept in the cache. |

> **About the OpenAI key:** text moderation runs as a validation rule on articles, comments, tags and profile fields. If the key is missing or the API is unreachable, validation fails with a message such as "There was a problem checking the text", so users cannot publish or comment until moderation is working. Image uploads behave the same way.

**Profanity list.** The local word-list check reads `config('blasp.profanities')`. `config/blasp.php` is listed in `.gitignore`, so it is not part of the repository; if that list is not available in your environment, the local check is skipped and only OpenAI moderation applies.

---

## Running the application

Three things need to run for the full experience:

```bash
php artisan serve              # the web server (http://localhost:8000)
php artisan queue:work         # processes queued jobs (welcome emails, article moderation)
php artisan schedule:work      # runs the scheduled tasks (Explore refresh, media cleanup)
```

Populate the Explore tab immediately instead of waiting for the first scheduled run:

```bash
php artisan app:fetch-external-articles
```

Shortcuts:

- `composer run dev` runs the `dev` script defined in `composer.json` (`php artisan dev`).
- `php artisan project:setup` replaces the `storage:link`, `app:fetch-external-articles` and `queue:work` commands above (it also runs the media cleanup). It blocks the terminal because it ends with `queue:work`. It does not run migrations or the seeder, and it does not start `serve` or `schedule:work`. See [Quick start](#quick-start).

---

## Content moderation

Moderation happens in three layers:

1. **`SafeText` validation rule** (`app/Rules/SafeText.php`), used on article titles and bodies, tags, comments and the username, display name and bio fields.
   HTML is stripped, the text is checked against the Blasp word list (whole-word, case-insensitive, Unicode-aware), and then sent to the OpenAI Moderation API. If the text is flagged, validation fails.
2. **`SafeImage` validation rule** (`app/Rules/SafeImage.php`), used on cover images, avatars and uploaded media. Images are sent to OpenAI as base64. An image is rejected if it is flagged or any category score exceeds the threshold (0.7 by default, 0.8 for avatars). Non-image files (video, PDF) are skipped.
3. **`ModerateArticleJob`** (`app/Jobs/ModerateArticleJob.php`), queued after an article is saved. It re-checks the title, body, cover image and all attached images in a single request. If the content is flagged or any score is above 0.7, the article, its cover image and its media are deleted and a warning is written to the log. The job is retried up to 3 times.

---

## Artisan commands and scheduler

| Command | Description | Schedule |
|---|---|---|
| `app:fetch-external-articles` | Fetches 15 articles from `https://dev.to/api/articles`, maps them to the local article shape and stores them in the cache under `external_explore_articles` | Every 5 minutes |
| `app:clean-orphan-media` | Deletes media records (and their files) that were uploaded in the editor but never attached to an article, when older than 24 hours | Daily at 03:00 |
| `project:setup` | Convenience command: storage link, cleanup, fetch, then `queue:work` | Manual |

Schedules are defined in `routes/console.php`.

---

## Routes

### Public

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/` | `home` | Feed (`?tab=for-you` or `?tab=explore`) |
| GET | `/search?q=` | `search.index` | Search articles, users, categories, tags |
| GET | `/categories/{slug}` | `categories.show` | Articles in a category |
| GET | `/tags/{slug}` | `tags.show` | Articles with a tag |
| GET | `/users/{username}` | `user.profile` | Profile (`?tab=articles\|reposts\|saves\|notifications`) |
| GET | `/articles/{id}` | `articles.show` | Single article with comments |
| GET | `/up` | | Health check |

### Authentication (Breeze, `routes/auth.php`)

`/register`, `/login`, `/forgot-password`, `/reset-password/{token}` for guests; `/logout`, `/verify-email`, `/confirm-password` and `PUT /password` for logged-in users.

### Logged-in users only

| Method | URI | Name | Description |
|---|---|---|---|
| GET | `/settings/profile` | `profile.edit` | Edit profile form |
| PUT | `/settings/profile` | `profile.update` | Save profile |
| POST | `/users/{user}/follow` | `users.follow` | Follow / unfollow |
| GET | `/articles/create` | `articles.create` | New article form |
| POST | `/articles` | `articles.store` | Publish article |
| GET | `/articles/{id}/edit` | `articles.edit` | Edit form (author only) |
| PUT/PATCH | `/articles/{id}` | `articles.update` | Update article (author only) |
| DELETE | `/articles/{id}` | `articles.destroy` | Delete article (author only) |
| POST | `/articles/{article}/like` | `articles.like` | Toggle like |
| POST | `/articles/{article}/repost` | `articles.repost` | Toggle repost |
| POST | `/articles/{article}/save` | `articles.save` | Toggle save |
| POST | `/articles/{article}/comments` | `comments.store` | Add a comment |
| DELETE | `/comments/{comment}` | `comments.destroy` | Delete own comment |
| POST | `/media` | `media.store` | Upload media (used by the editor, returns JSON) |
| DELETE | `/media/{media}` | `media.destroy` | Delete own media |
| GET | `/notifications/{id}/read` | `notifications.read` | Mark a notification as read and redirect |

---

## Database schema

| Table | Purpose | Key columns |
|---|---|---|
| `users` | Accounts and profiles | `name`, `username` (unique), `email` (unique), `password`, `display_name`, `short_bio`, `web_links` (JSON), `avatar` |
| `categories` | Article categories | `name`, `slug` (unique) |
| `tags` | Article tags | `name`, `slug` (unique) |
| `articles` | Posts | `user_id` (cascade), `category_id` (null on delete), `title`, `slug` (unique), `body`, `thumbnail`, `minutes_to_read` |
| `comments` | Comments | `user_id` (null on delete), `article_id` (cascade), `body` |
| `media` | Files uploaded in the editor | `user_id`, `article_id` (nullable until the article is saved), `file_path`, `type` (`image`, `video`, `pdf`) |
| `article_likes`, `article_saves`, `article_reposts` | Pivot tables (unique per user and article) | `user_id`, `article_id` |
| `article_tags` | Article to tag pivot | `article_id`, `tag_id` |
| `follows` | Follower relationships (unique pair) | `follower_id`, `followed_id` |
| `notifications` | Laravel database notifications | `type`, `notifiable`, `data` (JSON), `read_at` |
| `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens` | Framework tables | |

Main Eloquent relationships: `User` has many `Article`, `Comment` and `Media`; it belongs to many articles through likes, saves and reposts; and it follows and is followed by other users. `Article` belongs to a `User` and a `Category`, has many `Comment` and `Media`, and belongs to many `Tag`.

---

## Authorization

Laravel policies in `app/Policies`:

| Policy | Rules |
|---|---|
| `ArticlePolicy` | Anyone can view; any logged-in user can create, like, save and repost; only the author can update or delete |
| `CommentPolicy` | Any logged-in user can create; only the author can update or delete |
| `MediaPolicy` | Any logged-in user can upload; only the uploader can update or delete |
| `UserPolicy` | Only the owner can update their profile or view the private tabs (saved, notifications); users cannot follow themselves |

---

## File storage

Uploads go to the `public` disk (`storage/app/public`, served through the `public/storage` symlink):

| Folder | Content | Limits (from the validation rules) |
|---|---|---|
| `thumbnails/` | Article cover images | jpg, jpeg, png, webp; up to 5 MB |
| `avatars/` | Profile pictures | png, jpg, jpeg, webp; up to 2 MB |
| `media/` | Images uploaded inside the editor | png, jpg, jpeg; up to 50 MB (the endpoint also accepts mp4, mov and pdf, but the editor only uploads images) |

---

## Images, video and PDF in articles

Inside the article editor (CKEditor 5), the three kinds of content are handled differently:

| Content | How to add it | Stored on the server? |
|---|---|---|
| **Images** | Upload them with the editor's **image upload** button | Yes, on the `public` disk under `media/` |
| **Video** | Paste a **link** with the editor's **media embed** button (for example a YouTube or Vimeo URL) | No, the video stays on the external site |
| **PDF** | Add a **link** to the file with the editor's **link** button | No, the PDF stays on the external site |

So users cannot upload video or PDF files to Blogify; they host those files elsewhere (YouTube, Vimeo, Google Drive, Dropbox, their own site, and so on) and share the link in the article. For a PDF, use a public, directly accessible link so that readers can open it.

> Media embed only recognises the providers supported by CKEditor 5 (YouTube, Vimeo and similar). A link from any other site will not be embedded as a player; add it with the normal link button instead.

### Uploading images

Images are sent to `POST /media` (`MediaController`) by the CKEditor upload adapter (`public/javascript/ckeditorSetup.js`), in a field named `upload` together with the CSRF token. Only logged-in users can upload. The endpoint returns JSON with the file URL:

```json
{ "url": "http://localhost:8000/storage/media/<file>", "media_id": 12, "type": "image" }
```

Accepted image formats are png, jpg and jpeg, up to 50 MB, and every image is checked by the `SafeImage` rule (see [Content moderation](#content-moderation)). The endpoint also accepts mp4, mov and pdf, but the editor toolbar does not offer a way to upload them.

PHP's default limits are lower than the application's 50 MB (`upload_max_filesize = 2M`, `post_max_size = 8M`), and the repository does not change them. If your images are larger than that, raise the limits in `php.ini` (and, with Nginx, `client_max_body_size`) and restart PHP.

### How images are attached to an article

1. Make sure `php artisan storage:link` has been run and that `APP_URL` in `.env` matches the address you open in the browser.
2. Upload the image in the editor; the editor inserts the URL returned by `/media`.
3. Publish or save the article. On save, the controller scans the body for `src` and `href` URLs that start with `APP_URL/storage/` and attaches the matching media records to the article.

### Cleanup

- Images uploaded but never saved in an article keep `article_id = null`; the scheduled `app:clean-orphan-media` command deletes them after 24 hours.
- If you remove an image from an article body when editing, it is detached the same way and cleaned up later.
- Deleting an article deletes its cover image and every local file referenced in its body.

### Moderation

Uploaded images (cover image, avatar and editor images) are analysed with OpenAI, and the article's text is checked too. Linked videos and PDFs are external content, so their files are not analysed; only the text around them is moderated.

---

## Project structure

```
app/
  Console/Commands/     CleanOrphanMedia, FetchExternalArticles, SetupProject
  Http/Controllers/     Article, Category, Comment, Media, Notification, Search, Tag, UserProfile (+ Auth/)
  Http/Requests/        Form requests for articles, comments, media, tags, profile and login
  Jobs/                 ModerateArticleJob
  Mail/                 WelcomeUserEmail
  Models/               User, Article, Category, Tag, Comment, Media
  Notifications/        ArticleLiked, ArticleReposted, ArticleCommented, UserFollow
  Policies/             Article, Comment, Media, User
  Rules/                SafeText, SafeImage
config/                 Standard Laravel config (OpenAI key lives in services.php)
database/
  migrations/           Users, cache, jobs, categories, tags, articles, comments, pivots, notifications, media
  seeders/              CategorySeeder (30 categories), DatabaseSeeder
  factories/            UserFactory
public/
  css/style.css         The whole UI stylesheet
  javascript/           ckeditorSetup.js, displayTags.js, clock.js
resources/views/
  layouts/              app (main layout), navigation (sidebar)
  articles/             index (feed), show, create, edit
  profile/              show, edit
  auth/                 login, register, password reset, email verification
  categories/, tags/, search/
  emails/welcome.blade.php
  errors/               403, 404, 500
routes/                 web.php, auth.php, console.php
tests/                  Default Laravel/Breeze test scaffold (not used by the project)
```

---

## Known limitations

- **Comment editing:** a `PUT /comments/{comment}` route and the policy rule exist, but `CommentController` has no `update` method and the UI only offers deletion.
- **Breeze leftovers:** `ProfileController`, `ExploreController` and `TagController::create()` are not wired to any route, and some Breeze auth controllers (email verification, password confirmation) redirect to a `dashboard` route that does not exist. Email verification is not enforced (`MustVerifyEmail` is commented out on `User`).
- **No build step:** the whole UI is plain CSS (`public/css/style.css`) plus a few small scripts in `public/javascript/`, with CKEditor and Font Awesome loaded from CDNs. Node.js and npm are not needed to run the project; the Vite, Tailwind and Alpine setup that came with Breeze is unused.
- **Search** uses SQL `LIKE` queries, which is fine for small datasets but will not scale to large ones.
- **Explore items** are display-only: they cannot be liked, saved or commented on, and they link out to dev.to.

---

## Credits

- [Laravel](https://laravel.com) and [Laravel Breeze](https://laravel.com/docs/starter-kits#breeze)
- [OpenAI Moderation API](https://platform.openai.com/docs/guides/moderation) and [Blasp](https://github.com/Blaspsoft/blasp)
- [dev.to API](https://developers.forem.com/api) for the Explore feed
- [CKEditor 5](https://ckeditor.com/ckeditor-5/), [Font Awesome](https://fontawesome.com) and the [Inter](https://rsms.me/inter/) typeface

## License

The project's `composer.json` declares the MIT license.
