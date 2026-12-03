<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMediaRequest;
use App\Models\Media;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreMediaRequest $request)
    {
        // Checks if the user has the permission to upload a media
        Gate::authorize('create', Media::class);

        // Requests the validated data from StoreMediaRequest
        $data = $request->validated();

        // Requests from the form the file 'upload' or the file 'file_path'
        $file = $request->file('upload') ?? $request->file('file_path');

        // If there isn't any file
        if (!$file) {
            // Returns error JSON with status code 400 (Bad Request)
            // Returns json because now we don't communicate with browser but with javascript in the background for CKEditor
            return response()->json([
                'error' => [
                    'message' => 'No file uploaded.'
                ]
            ], 400);
        }

        // Gets the file type
        $mime = $file->getMimeType();

        // Initialize the type as 'unknown'
        $type = 'unknown';

        // Checks if the file type starts with image/
        // Valid file types are image,video,pdf
        if (str_starts_with($mime, 'image/')) {
            // Stores the type
            $type = 'image';
        } elseif (str_starts_with($mime, 'video/')) {
            $type = 'video';
        } elseif ($mime === 'application/pdf') {
            $type = 'pdf';
        } else {
            // Returns error message for invalid type with status code 422 (unprocessable entity)
            return response()->json([
                'error' => [
                    'message' => 'Invalid file type. Only images, videos, and PDFs are allowed.'
                ]
            ], 422);
        }

        // Stores the file in /public/media
        $path = $file->store('media', 'public');

        // Create the article
        $media = Media::create([
            'user_id' => auth()->id(),
            // article_id is null because the user has not published the article yet and we don't know the article_id
            'article_id' => null,
            'file_path' => $path,
            'type' => $type
        ]);

        // Returns a json
        return response()->json([
            // Returns the whole url of the file
            'url' => asset('storage/' . $path),
            'media_id' => $media->id,
            'type' => $type
        ]);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Media $media)
    {
        // Checks if the user has the permission to delete a media
        Gate::authorize('delete', $media);

        // Search in the public folder if the file path of the media exists
        if(Storage::disk('public')->exists($media->file_path)){
            // Deletes from storage the media
            Storage::disk('public')->delete($media->file_path);
        }

        // Deletes the whole record
        $media->delete();

        // Returns json status success
        return response()->json(['status'=>'success']);
    }
}
