<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Read method triggers when the user opens a notification
    public function read($id){
        // Secures that user even if guesses a notification id in the url couldn't open it (error 404)
        // Finds the notification with the certain id
        $notification = auth()->user()->notifications()->findOrFail($id);

        // If notification is unread
        if($notification->unread()){
            // Mark as read
            $notification->markAsRead();
        }

        // If there is a url return in the page of the url else return in the user's profile
        $targetUrl = $notification->data['target_url'] ?? route('user.profile', auth()->user()->username);

        return redirect($targetUrl);
    }
}
