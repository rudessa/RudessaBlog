<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class SendPostPublishedNotification
{
    public function handle(PostPublished $event): void
    {
        Log::info("Пост опубликован: {$event->post->title}");

    }
}