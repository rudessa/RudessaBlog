<?php

namespace App\Providers;

use App\Events\PostPublished;
use App\Events\CommentCreated;
use App\Events\CommentApproved;
use App\Listeners\SendPostPublishedNotification;
use App\Listeners\NotifyAdminAboutNewComment;
use App\Listeners\NotifyAuthorAboutApprovedComment;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        PostPublished::class => [
            SendPostPublishedNotification::class,
        ],
        CommentCreated::class => [
            NotifyAdminAboutNewComment::class,
        ],
        CommentApproved::class => [
            NotifyAuthorAboutApprovedComment::class,
        ],
    ];

    public function boot(): void
    {
        //
    }
}