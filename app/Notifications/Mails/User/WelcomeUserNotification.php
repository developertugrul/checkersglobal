<?php

namespace App\Notifications\Mails\User;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\App;
use Illuminate\Notifications\Notification;

class WelcomeUserNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public $user)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        // Kullanıcıya göre locale ayarla (user->locale varsa onu, yoksa app locale)
        $locale = $this->user->locale ?? App::getLocale();
        App::setLocale($locale);

        $name = $this->user->name ?? null;

        $message = (new MailMessage);

        if ($this->user->user_type === 'agency') {
            $message->subject(__('mail.welcome.subject.agency'))
                ->view('emails.user.welcome.agency', ['name' => $name]);
        } elseif ($this->user->user_type === 'provider') {
            $message->subject(__('mail.welcome.subject.provider'))
                ->view('emails.user.welcome.provider', ['name' => $name]);
        } elseif ($this->user->user_type === 'customer') {
            $message->subject(__('mail.welcome.subject.customer'))
                ->view('emails.user.welcome.customer', ['name' => $name]);
        } else {
            // Varsayılan: müşteri şablonu
            $message->subject(__('mail.welcome.subject.customer'))
                ->view('emails.user.welcome.customer', ['name' => $name]);
        }

        return $message;
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
