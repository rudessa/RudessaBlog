<?php

namespace App\Listeners;

use App\Events\CommentCreated;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class NotifyAdminAboutNewComment
{
    public function handle(CommentCreated $event): void
    {
        Log::info("Новый комментарий к посту: {$event->comment->post->title}");
        
    }
}