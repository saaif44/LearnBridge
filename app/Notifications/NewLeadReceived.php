<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Fired whenever something new lands in the dashboard:
 * an enrollment, a teacher course submission or a promotion request.
 * Stored in the `notifications` table and also emailed (SMTP from .env).
 */
class NewLeadReceived extends Notification
{
    use Queueable;

    public function __construct(
        public string $type,     // enrollment | submission | promotion | message
        public string $title,
        public string $summary,
        public string $link
    ) {
    }

    public function via(object $notifiable): array
    {
        return config('learnbridge.mail_notifications') ? ['database', 'mail'] : ['database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('[LearnBridge] ' . $this->title)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line($this->summary)
            ->action('Open in dashboard', $this->link)
            ->line('This is an automatic message from the LearnBridge website.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => $this->type,
            'title' => $this->title,
            'summary' => $this->summary,
            'link' => $this->link,
        ];
    }
}
