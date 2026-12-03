<!-- Extend the core layout file -->
@extends('layouts.app')

<!-- Content of the page for yield in layouts.app -->
@section('content')
    <div class="create-article-page">

        <!-- Link for redirection in route home -->
        <div class="page-navigation">
            <a href="{{ route('home') }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Back to Feed
            </a>
        </div>

        <div class="form-container-large">
            <!-- Labels and Texts for "Edit Article Form" -->
            <header class="form-header">
                <h1 class="page-title">Edit Article</h1>
                <p class="meta-text">Update your thoughts and share the revisions with the community.</p>
            </header>

            <!-- Form for update article with param article id -->
            <!-- Use enctype multipart because we want to upload many types of media -->
            <form action="{{ route('articles.update', $article->id) }}" method="POST" enctype="multipart/form-data" class="article-form">
                <!-- CSRF Token for security -->
                @csrf
                <!-- Change the method of form from POST in PUT for updates -->
                @method('PUT')

                <!-- Article title -->
                <!-- Use old('title') in case that user makes a mistake in the form to keep the data when the page refreshes -->
                <!-- In class attribute checks if the title is invalid to load the suitable class for CSS -->
                <div class="form-group">
                    <label for="title" class="form-label">Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $article->title) }}"
                        class="form-input @error('title') is-invalid @enderror"
                        placeholder="Enter an engaging title..."
                        required
                    >

                    <!-- Flash message for error in title -->
                    @error('title')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <!-- Label and Select tag for category -->
                <div class="form-group">
                    <label for="category_id" class="form-label">Category</label>
                    <!-- Class attribute checks if the selection is invalid to load the suitable CSS -->
                    <select
                        id="category_id"
                        name="category_id"
                        class="form-input @error('category_id') is-invalid @enderror"
                        required
                    >
                        <!-- Use old('category_id) and ternary operator if
                            checks if there is an old  category, if there is keep the old value else keep the new selected value
                        -->
                        <option value="" disabled {{ old('category_id', $article->category_id) ? '' : 'selected' }}>Select a category</option>
                        <!-- Checks if there are categories (from seeder) -->
                        @if(isset($categories))
                            <!-- For every category -->
                            @foreach($categories as $category)
                                <!-- Gets the category id -->
                                <!-- Checks if the old category id equals with new category id
                                     if equals types  selected else types '' and displays the category name
                                -->
                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <!-- Flash error message for category -->
                    @error('category_id')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <!-- Label and textarea (text editor) for article body -->
                <!-- Class attribute checks if the body is invalid to load the suitable CSS -->
                <!-- Use old('body') if the user made mistake keeps the data when the page refreshes -->
                <div class="form-group">
                    <label for="body" class="form-label">Content</label>
                    <textarea
                        id="body"
                        name="body"
                        class="@error('body') is-invalid @enderror"
                    >{{ old('body', $article->body) }}</textarea>
                    <!-- Flash error message -->
                    @error('body')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <!-- Label and input for thumbnail -->
                <!-- Class attribute checks if the thumbnail is invalid to load the suitable CSS -->
                <!-- Accepted types: png,jpeg,webp-->
                <div class="form-group">
                    <label for="thumbnail" class="form-label">Cover Image (Leave empty to keep current)</label>
                    <input
                        type="file"
                        id="thumbnail"
                        name="thumbnail"
                        class="form-input file-input @error('thumbnail') is-invalid @enderror"
                        accept="image/jpeg, image/png, image/webp"
                    >
                    <!-- Flash error message for thumbnail -->
                    <p class="meta-text">Recommended format: JPG, PNG, WEBP (Max 2MB)</p>
                    @error('thumbnail')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <!-- Label for tags -->
                <div class="form-group">
                    <label for="tag-input" class="form-label">Tags (Optional)</label>

                    <!-- Display tags with JavaScript -->
                    <div id="tags-display"></div>

                    <!-- Input for tags with JavaScript -->
                    <!-- Class attribute checks if tags is invalid to load the suitable CSS -->
                    <input
                        type="text"
                        id="tag-input"
                        class="form-input @error('tags') is-invalid @enderror"
                        placeholder="Type a tag and press Enter..."
                    >

                    <!-- Creates the div for display the selected tags -->
                    <div id="hidden-tags-inputs"></div>


                    <p class="meta-text">Press Enter or comma (,) to add a tag.</p>

                    <!-- Flash Error Message for tags -->
                    @error('tags')
                        <span class="error-message"><i class="fa-solid fa-circle-exclamation"></i> {{ $message }}</span>
                    @enderror
                </div>

                <!-- Cancel action and Update action -->
                <div class="form-actions">
                    <a href="{{ route('home') }}" class="btn-secondary">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <i class="fa-solid fa-paper-plane"></i> Update Article
                    </button>
                </div>

            </form>
        </div>
    </div>

    <!-- Laravel Data transfer for JavaScript -->
    <script>
        // Data for CKEditor

        //window is the global object for browser
        //editorUploadRoute and csrfToken are available for all JavaScript files
        window.editorUploadRoute = "{{ route('media.store') }}";
        window.csrfToken = "{{ csrf_token() }}";

        //Tag's data
        // If there are not found old tags gets the article's tags and tags from database and stores them in an array
        window.oldTags = @json(old('tags', $article->tags->pluck('name')->toArray()));
    </script>

    <!-- CKEditor Library -->
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/super-build/ckeditor.js"></script>

    <!-- Paths for JavaScript Files -->
    <script src="{{ asset('javascript/ckeditorSetup.js') }}"></script>
    <script src="{{ asset('javascript/displayTags.js') }}"></script>

@endsection
