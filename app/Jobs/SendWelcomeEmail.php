<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    // public $timeout = 1;

    public $tries = 10; // retry 3 times
    public $maxExceptions = 2; // fail after 2 exceptions
    // public $tries = -1; // retry indefinitely
    // public $backoff = 2; // retry after 2 second

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle()
    {
        throw new \Exception('Failed to send welcome email!');
        sleep(3);
        info('Welcome email sent!');
        return $this->release(3);
    }

    // public function retryUntil()
    // {
    //     return now()->addSeconds(10);
    // }

    public function failed($e)
    {
        info('SendWelcomeEmail job failed after maximum attempts.');
    }
}
