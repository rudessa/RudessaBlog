<?php


use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;


Route::get('/', [PostController::class, 'index'])->name('home');

Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');

Route::post('/posts/{post}/comments', [CommentController::class, 'store'])->name('comments.store');



Route::prefix('admin')->name('admin.')->group(function () {
    
    
    Route::get('/posts', [PostController::class, 'adminIndex'])->name('posts.index');
    
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create');
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store');
    
    Route::get('/posts/{post}', [PostController::class, 'adminShow'])->name('posts.show');
    
    Route::get('/posts/{post}/edit', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}', [PostController::class, 'update'])->name('posts.update');
    
    Route::delete('/posts/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    
    Route::post('/posts/{post}/publish', [PostController::class, 'publish'])->name('posts.publish');
    Route::post('/posts/{post}/unpublish', [PostController::class, 'unpublish'])->name('posts.unpublish');
    
    Route::post('/posts/{post}/schedule', [PostController::class, 'schedule'])->name('posts.schedule');
    Route::post('/posts/{post}/cancel-schedule', [PostController::class, 'cancelSchedule'])->name('posts.cancel-schedule');
    
    Route::post('/posts/bulk/destroy', [PostController::class, 'bulkDestroy'])->name('posts.bulk.destroy');
    Route::post('/posts/bulk/update-status', [PostController::class, 'bulkUpdateStatus'])->name('posts.bulk.update-status');
    
    
    Route::get('/comments', [CommentController::class, 'adminIndex'])->name('comments.index');
    
    Route::get('/comments/{comment}', [CommentController::class, 'show'])->name('comments.show');
    
    Route::get('/comments/{comment}/edit', [CommentController::class, 'edit'])->name('comments.edit');
    Route::put('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    
    Route::post('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('comments.approve');
    Route::post('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('comments.reject');
    Route::post('/comments/{comment}/pending', [CommentController::class, 'pending'])->name('comments.pending');
    
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    
    Route::post('/comments/bulk/approve', [CommentController::class, 'bulkApprove'])->name('comments.bulk.approve');
    Route::post('/comments/bulk/reject', [CommentController::class, 'bulkReject'])->name('comments.bulk.reject');
    Route::post('/comments/bulk/destroy', [CommentController::class, 'bulkDestroy'])->name('comments.bulk.destroy');
    
    Route::get('/comments-stats', [CommentController::class, 'stats'])->name('comments.stats');
    
    
    
    Route::get('/', function () {
        $stats = [
            'posts_total' => \App\Models\Post::count(),
            'posts_published' => \App\Models\Post::where('status', 'published')->count(),
            'posts_draft' => \App\Models\Post::where('status', 'draft')->count(),
            'comments_pending' => \App\Models\Comment::where('status', 'pending')->count(),
            'comments_total' => \App\Models\Comment::count(),
        ];
        
        return view('admin.dashboard', compact('stats'));
    })->name('dashboard');
});



Route::prefix('api')->name('api.')->group(function () {
    
    Route::get('/posts/{post}/comments', [CommentController::class, 'getByPost'])->name('posts.comments');
    
});


Route::get('/debug/approve-all-comments', function () {
    $count = \App\Models\Comment::where('status', 'pending')->update(['status' => 'approved']);
    return redirect()->back()->with('success', "Одобрено комментариев: {$count}");
})->name('debug.approve-all');

Route::get('/search', function (\Illuminate\Http\Request $request) {
    $query = $request->get('q');
    
    $posts = \App\Models\Post::published()
        ->where(function($q) use ($query) {
            $q->where('title', 'like', "%{$query}%")
              ->orWhere('content', 'like', "%{$query}%");
        })
        ->latest('published_at')
        ->paginate(10);
    
    return view('posts.search', compact('posts', 'query'));
})->name('search');

Route::get('/feed', function () {
    $posts = \App\Models\Post::published()
        ->latest('published_at')
        ->take(20)
        ->get();
    
    return response()->view('posts.feed', compact('posts'))
        ->header('Content-Type', 'application/xml');
})->name('feed');