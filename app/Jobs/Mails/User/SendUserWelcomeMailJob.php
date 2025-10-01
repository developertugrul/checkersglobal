<?php

namespace App\Jobs\Mails\User;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use \App\Notifications\Mails\User\WelcomeUserNotification;

class SendUserWelcomeMailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $user)
    {
        $this->onQueue('emails');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Tüm kullanıcı tipleri için hoş geldin e-postası gönder
        // Desteklenen tipler: agency, provider, customer (diğerleri atlanır)
        $supported = ['agency', 'provider', 'customer'];
        if (in_array($this->user->user_type, $supported, true)) {
            $this->user->notify(new WelcomeUserNotification($this->user));
        }
    }
}
