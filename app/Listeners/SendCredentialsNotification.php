<?php
namespace App\Listeners;

use App\Events\AccountCreated;
use App\Notifications\SendCredentialsEmail;

class SendCredentialsNotification
{
    /**
     * Create the event listener.
     */
    public function __construct() {}

    /**
     * Handle the event.
     */
    public function handle(AccountCreated $event): void
    {
        $user = $event->user;
        $user->notify(new SendCredentialsEmail($event->password));
    }
}
