<?php

namespace MrJohnMain\Nina\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;
use MrJohnMain\Nina\Helpers\User;
use MrJohnMain\Nina\Notifications\TestEmail as TestEmailNotification;

class TestEmail extends Command
{
    protected $signature = 'nina:test-email {email? : An address to send it to, otherwise whoever is notified}';

    protected $description = 'Send a test email, to check the site can send them';

    public function handle(): int
    {
        if ($email = $this->argument('email')) {
            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $this->error("$email is not an email address.");

                return self::FAILURE;
            }

            Notification::routes(['mail' => $email])->notify(new TestEmailNotification());
        }
        elseif ($user = User::notifiable()) {
            $email = $user->email;
            $user->notify(new TestEmailNotification());
        }
        else {
            $this->error('There is nobody to email. Give an address, or make someone an administrator.');

            return self::FAILURE;
        }

        $this->info("Sent to $email.");

        return self::SUCCESS;
    }
}
