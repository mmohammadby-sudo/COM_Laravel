<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;

class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;
    protected $productName;

    public function __construct($user, $productName)
    {
        $this->user = $user;
        $this->productName = $productName;
    }

    public function handle(): void
    {
 
        Mail::to($this->user->email)
    ->send(new WelcomeEmail($this->user->name, $this->productName));

    }
}
