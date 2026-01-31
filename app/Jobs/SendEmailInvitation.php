<?php

namespace App\Jobs;

use App\Models\Invitation;
use App\Notifications\SendInvitationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Notification;

class SendEmailInvitation implements ShouldQueue
{
    use Queueable;

    public Invitation $invitation;
    /**
     * Create a new job instance.
     */
    public function __construct(Invitation $invitation)
    {
        $this->invitation = $invitation;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Notification::route('mail', $this->invitation->email)
             ->notify(new SendInvitationNotification($this->invitation));
    }
}
