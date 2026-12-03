<?php

namespace App\Notifications;

use App\Models\Article;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ArticleLiked extends Notification
{
    use Queueable;

    // Initialize the variables
    public $user;
    public $article;

    /**
     * Create a new notification instance.
     */
    // Pass the variables through the constructor
    public function __construct(User $user, Article $article)
    {
        $this->user=$user;
        $this->article=$article;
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

    /**
     * Get the mail representation of the notification.
     */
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
        return [
            //label for the action to pass through front end
            'action' => 'article_liked',

            'message' => 'User: '.$this->user->username . ' liked your article with title "' . $this->article->title . '"',

            'liker_id' => $this->user->id,
            'liker_name' => $this->user->name,
            'liker_avatar' => $this->user->avatar,

            'article_id' => $this->article->id,
            'article_title' => $this->article->title,
            'article_thumbnail' => $this->article->thumbnail,
            'article_slug' => $this->article->slug
        ];
    }
}
