<?php

namespace MrJohnMain\Nina\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * @package NINA
 * @author John Main <john@johnmain.co.uk>
 */
abstract class Base extends Notification implements ShouldQueue
{
    use Queueable;

    protected $user;

    protected $record;


    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($record = null)
    {
        $this->record = $record;

        $this->user = \Auth::user();

        $this->connection = config('queue.notification');
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function toArray($notifiable)
    {
        return $this->record ? $this->record->toArray() : [];
    }
}
