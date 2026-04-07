<?php

use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    // App\Jobs\SendWelcomeEmail::dispatch();
    // App\Jobs\ProcessPayment::dispatch()->onQueue('payments');
    // $chain = [
    //     new App\Jobs\PullRepo,
    //     new App\Jobs\RunTests,
    //     new App\Jobs\Deploy
    // ];
    // Bus::chain($chain)->dispatch();

    // $batch = [
    //     new App\Jobs\PullRepo('repo1'),
    //     new App\Jobs\PullRepo('repo2'),
    //     new App\Jobs\PullRepo('repo3')
    // ];

    // Bus::batch($batch)
    //     ->allowFailures()
    //     ->catch(function($batch, $e){

    //     })
    //     ->then(function($batch){
    //         // all jobs completed successfully...
    //     })
    //     ->finally(function($batch){
    //         // The batch has finished executing... (all jobs have either succeeded or failed)
    //     })
    //     ->onQueue('deployments')
    //     ->onConnection('database')
    //     ->dispatch();

    // //chain inside batch
    // $batchOfChains = [
    //     [
    //         new App\Jobs\PullRepo('repo1'),
    //         new App\Jobs\RunTests('repo1'),
    //         new App\Jobs\Deploy('repo1')
    //     ],
    //     [
    //         new App\Jobs\PullRepo('repo2'),
    //         new App\Jobs\RunTests('repo2'),
    //         new App\Jobs\Deploy('repo2')
    //     ]
    // ];

    // Bus::batch($batchOfChains)->dispatch();

    // //batch inside chain
    // Bus::chain([
    //     new App\Jobs\Deploy(),
    //     function() use ($batch) {
    //         Bus::batch([$batch])->dispatch();
    //     }
    // ]);

    App\Jobs\Deploy::dispatch();

    return view('welcome');
});
