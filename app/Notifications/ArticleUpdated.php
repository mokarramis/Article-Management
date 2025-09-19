<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class ArticleUpdated extends Notification
{
    use Queueable;

    public $article;

    /**
     * Create a new notification instance.
     */
    public function __construct($article)
    {
        $this->article = $article;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toDatabase(object $notifiable)
    {
        return [
            'title'        => $this->article->title,
            'author'       => $this->article->user->name,
            'published_at' => $this->article->published_at
        ];
    }

    public function toBroadcast(object $notifiable) : BroadcastMessage
    {
        \Log::info("Broadcasting notification to user {$notifiable->id}");
        return new BroadcastMessage([
            'title'        => $this->article->title,
            'author'       => $this->article->user->name,
            'published_at' => $this->article->published_at
        ]);
    }

}
