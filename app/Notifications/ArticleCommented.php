<?php

namespace App\Notifications;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class ArticleCommented extends Notification
{
    use Queueable;

    // Initialize the variables
    public $article;
    public $user;
    public $comment;

    /**
     * Create a new notification instance.
     */

    // Pass the variables through the constructor
    public function __construct(User $user, Article $article, Comment $comment)
    {
        $this->user = $user;
        $this->article = $article;
        $this->comment = $comment;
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
        return [
            // Label for the action to pass through front end
            'action' => 'comment',

            'user_commented_name' => $this->user->name,
            'user_commented_username'=> $this->user->username,
            'user_commented_id' => $this->user->id,
            'user_commented_avatar' => $this->user->avatar,

            'article_id' => $this->article->id,
            'article_title' => $this->article->title,
            'article_slug' => $this->article->slug,
            'article_thumbnail' => $this->article->thumbnail,

            'comment_body' => Str::limit($this->comment->body, 100),
            'message' => $this->user->username . ' commented on your article "' . $this->article->title . '": "' . Str::limit($this->comment->body, 100) . '"',
            'comment_id' => $this->comment->id,
        ];
    }
}
