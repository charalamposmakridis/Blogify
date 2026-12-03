<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Notifications\UserFollow;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class UserProfileController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(User $user, Request $request)
    {
        // Requests the current tab, default tab is articles
        $tab = $request->query('tab','articles');

        $data = null;

        // Prepares the tables for eager loading to prevent N+1 query problem
        $relations = ['user', 'category', 'tags', 'media', 'likedByUsers', 'repostedByUsers', 'savedByUsers'];
        $counts = ['likedByUsers', 'comments', 'repostedByUsers'];

        // Use switch conditional to check for every tab
        switch ($tab){
            // First case: user articles (visible for everyone)
            case 'articles':
                // Displays the articles with user's articles with all relations and all counts
                $data = $user->articles()
                    ->with($relations)
                    ->withCount($counts)
                    ->latest()
                    // Displays 10 per page
                    ->paginate(10);
                break;
            case 'reposts':
                // Second case: user's reposts (visible for everyone)
                $data = $user->articlesReposted()
                    // Eager loading with relations and counts
                    ->with($relations)
                    ->withCount($counts)
                    ->latest()
                    ->paginate(10);
                break;
            case 'saves':
                // Third case: saves
                // Visible only for the owner of the profile
                Gate::authorize('viewPrivate', $user);

                // Displays the articles that user saved
                $data = $user->articlesSaved()
                    ->with($relations)
                    ->withCount($counts)
                    ->latest()
                    ->paginate(10);
                break;
            case 'notifications':
                // Fourth case: notifications
                // Visible only for the owner of the profile
                Gate::authorize('viewPrivate', $user);

                // Displays notifications 10 per page
                $data = $user->notifications()->paginate(10);

                // If user clicks the notification page all notifications will be read
                $user->unreadNotifications->markAsRead();
                break;
            default:
                // Default tab 'articles'
                $tab = 'articles';
                $data = $user->articles()
                    ->with($relations)
                    ->withCount($counts)
                    ->latest()
                    ->paginate(10);
        }

        // Returns the profile of the user with user,tab,data
        return view('profile.show', compact(['user','tab','data']));
    }

    public function toggleFollow(User $user)
    {
        // Gets current user
        $currentUser = auth()->user();

        // Checks if the current user equals the user that received the follow
        if($currentUser->id === $user->id){
            return back()->with('error','You cannot follow your account!');
        }
        // toggles the user id with the relation following() to fill the follows pivot table
        $changes = $currentUser->following()->toggle($user->id);

        // If there are changes sends a notification in the user
        if(!empty($changes['attached'])){
            $user->notify(new UserFollow($currentUser));
        }
        return back();
    }

    public function edit(Request $request)
    {
        // Gets the current user
        $user = $request->user();
        // Returns the edit form
        return view('profile.edit', compact('user'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        // Gets the current user
        $user = $request->user();
        // Gets the validated data from ProfileUpdateRequest
        $data = $request->validated();

        // Checks if the user has sent data for web links
        if (isset($data['web_links'])) {
            // array_filter clears the web_links array and removes the empty data
            $data['web_links'] = array_filter($data['web_links']);
        }

        // Checks if the user has update the avatar
        if ($request->hasFile('avatar')) {
            // If the user has avatar and the avatar exists in the folder public/
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                // Deletes from storage the avatar
                Storage::disk('public')->delete($user->avatar);
            }
            // New avatar stores in the public/avatars
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        // Updates the whole data
        $user->update($data);

        // Returns in the profile of the user
        return redirect()->route('user.profile', $user->username)
            ->with('success', 'Profile updated successfully!');
    }
}
