<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class UserFollow extends Notification
{
    use Queueable;

    // Initialize the variables
    public $follower;

    /**
     * Create a new notification instance.
     */

    // Pass the variables through the constructor
    public function __construct(User $follower)
    {
        $this->follower=$follower;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */

    // We wanto store the data in the database not in an email or SMS
    public function via(object $notifiable): array
    {
        return ['database'];
    }
//
//    /**
//     * Get the mail representation of the notification.
//     */
//    public function toMail(object $notifiable): MailMessage
//    {
//        return (new MailMessage)
//            ->line('The introduction to the notification.')
//            ->action('Notification Action', url('/'))
//            ->line('Thank you for using our application!');
//    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */

    // We include the information we want to appear in the notifications tab.
    public function toArray(object $notifiable): array
    {
        $displayName = $this->follower->display_name ? " ({$this->follower->display_name})" : '';
        return [
            'follower_id' => $this->follower->id,
            'username' => $this->follower->username,
            'follower_display_name' => $this->follower->display_name,
            'follower_avatar' => $this->follower->avatar,

            'message' => "User: {$this->follower->username}{$displayName} started following you!",
        ];
    }
}
