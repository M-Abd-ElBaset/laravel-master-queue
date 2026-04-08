<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\ThrottlesExceptions;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class Deploy implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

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
    public function handle(): void
    {
        /*Redis::throttle('deployments')
            ->allow(10) //allow 10 instances of this job to run every 60 seconds
            ->every(60)
            ->block(10)
            ->then(function(){
                info("Started deployment...");
                sleep(5);
                info("Deployment completed!");
            });*/

        /*Redis::funnel('deployments')
            ->limit(5) //max 5 concurrent deployments
            ->block(10)
            ->then(function(){
                info("Started deployment...");
                sleep(5);
                info("Deployment completed!");
            });*/

        // Cache::lock('deployments')->block(10, function(){
        //     info("Started deployment...");
        //     sleep(5);
        //     info("Deployment completed!");
        // });

        info("Started deployment...");
        sleep(5);
        info("Deployment completed!");
    }

    public function middleware()
    {
        return[
            new WithoutOverlapping('deployments',10),
            // prevent multiple deployments at the same time, 
            // wait for 10 seconds before releasing the job back to the queue if it fails to acquire the lock

            new ThrottlesExceptions(10)
            // throttle exceptions to prevent rapid retries,
            // allow 10 attempts before blocking the job for a certain period
        ];
    }
}
