<?php

namespace App\Listeners;

use App\Events\CommentApproved;
use Illuminate\Support\Facades\Log;

class NotifyAuthorAboutApprovedComment
{
    public function handle(CommentApproved $event): void
    {
        Log::info("Комментарий одобрен: ID {$event->comment->id}");
        
    }
}