<?php

namespace App\Listeners;

use App\Events\ProductCreated;
use Illuminate\Support\Facades\Log;

class LogProductCreated
{
    
    public function handle(ProductCreated $event): void
    {
        $product = $event->product;

        // Log the product info
       Log::info("New product created: {$product->id} - {$product->name}");
    }
}
