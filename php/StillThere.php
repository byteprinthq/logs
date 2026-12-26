<?php

declare(strict_types=1);

namespace Logs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** A log that was to be deleted at mclo.gs still lies there, and the panel no longer asks by itself. */
final class StillThere extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(public readonly string $file, public readonly string $link) {}

    /** @return list<string> */
    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        return (new MailMessage)
            ->subject(Owner::say('mail_subject'))
            ->greeting(Owner::say('mail_subject'))
            ->line(Owner::say('mail_text', ['file' => $this->file]))
            ->line($this->link)
            ->line(Owner::say('mail_do'));
    }
}
