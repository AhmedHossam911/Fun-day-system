<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendOrderAnnouncementJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    protected $email;
    protected $subject;
    protected $content;
    protected $order;

    /**
     * Create a new job instance.
     */
    public function __construct($email, $subject, $content, $order)
    {
        $this->email = $email;
        $this->subject = $subject;
        $this->content = $content;
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 120;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * Get the backoff values for the job.
     */
    public function backoff(): array
    {
        return [10, 30, 60];
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Safety delay to prevent SMTP rate limiting
        sleep(2);

        \Illuminate\Support\Facades\Mail::to($this->email)->send(new \App\Mail\OrderAnnouncement($this->subject, $this->content, $this->order));
    }
}
