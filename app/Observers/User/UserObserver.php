<?php

namespace App\Observers\User;

use App\Jobs\Mails\User\SendUserWelcomeMailJob;
use App\Notifications\Mails\User\UserRegisteredAdminNotification;
use App\Models\User;
use Illuminate\Support\Facades\Notification;

class UserObserver
{
    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        SendUserWelcomeMailJob::dispatch($user);

        // Müşteri veya employee değilse admin'e bilgi maili gönder
        if (!in_array($user->user_type, ['customer', 'employee'], true)) {
            Notification::route('mail', 'info@checkersglobal.com')
                ->notify(new UserRegisteredAdminNotification($user));
        }
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        //
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        //
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        //
    }

    /**
     * Handle the User "force deleted" event.
     */
    public function forceDeleted(User $user): void
    {
        //
    }
}
