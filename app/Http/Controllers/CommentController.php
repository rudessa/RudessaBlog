<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CommentController extends Controller
{

    public function store(Request $request, Post $post)
    {
        if (!$post->isPublished()) {
            abort(404, 'Пост не найден');
        }

        $validated = $request->validate([
            'author_name' => 'required|string|max:255',
            'author_email' => 'required|email|max:255',
            'content' => 'required|string|min:3|max:2000',
        ], [
            'author_name.required' => 'Пожалуйста, введите ваше имя',
            'author_email.required' => 'Пожалуйста, введите ваш email',
            'author_email.email' => 'Введите корректный email адрес',
            'content.required' => 'Комментарий не может быть пустым',
            'content.min' => 'Комментарий должен содержать минимум 3 символа',
            'content.max' => 'Комментарий не может превышать 2000 символов',
        ]);

        $comment = $post->comments()->create([
            'author_name' => $validated['author_name'],
            'author_email' => $validated['author_email'],
            'content' => $validated['content'],
            'status' => 'pending',
        ]);

        return back()
            ->with('success', 'Спасибо за комментарий! Он будет опубликован после модерации.')
            ->with('comment_id', $comment->id);
    }


    public function adminIndex(Request $request)
    {
        $query = Comment::with('post');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('post_id')) {
            $query->where('post_id', $request->post_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('author_name', 'like', "%{$search}%")
                    ->orWhere('author_email', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $comments = $query->paginate(30)->withQueryString();

        $stats = [
            'total' => Comment::count(),
            'pending' => Comment::where('status', 'pending')->count(),
            'approved' => Comment::where('status', 'approved')->count(),
            'rejected' => Comment::where('status', 'rejected')->count(),
        ];

        $posts = Post::orderBy('title')->get(['id', 'title']);

        return view('admin.comments.index', compact('comments', 'stats', 'posts'));
    }


    public function show(Comment $comment)
    {
        $comment->load('post');

        return view('admin.comments.show', compact('comment'));
    }


    public function approve(Comment $comment)
    {
        if ($comment->status === 'approved') {
            return back()->with('info', 'Комментарий уже одобрен');
        }

        $comment->approve();

        return back()->with('success', 'Комментарий одобрен и опубликован!');
    }


    public function reject(Comment $comment)
    {
        if ($comment->status === 'rejected') {
            return back()->with('info', 'Комментарий уже отклонен');
        }

        $comment->reject();

        return back()->with('success', 'Комментарий отклонен');
    }


    public function pending(Comment $comment)
    {
        $comment->update(['status' => 'pending']);

        return back()->with('success', 'Комментарий возвращен на модерацию');
    }


    public function destroy(Comment $comment)
    {
        $postTitle = $comment->post->title;
        $comment->delete();

        return back()->with(
            'success',
            "Комментарий к посту «{$postTitle}» удален"
        );
    }


    public function edit(Comment $comment)
    {
        return view('admin.comments.edit', compact('comment'));
    }


    public function update(Request $request, Comment $comment)
    {
        $validated = $request->validate([
            'content' => 'required|string|min:3|max:2000',
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected'])],
        ]);

        $comment->update($validated);

        return redirect()
            ->route('admin.comments.show', $comment)
            ->with('success', 'Комментарий обновлен');
    }


    public function bulkApprove(Request $request)
    {
        $validated = $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'exists:comments,id',
        ]);

        $comments = Comment::whereIn('id', $validated['comment_ids'])->get();

        foreach ($comments as $comment) {
            if ($comment->status !== 'approved') {
                $comment->approve();
            }
        }

        return back()->with('success', 'Одобрено комментариев: ' . count($comments));
    }

    public function bulkReject(Request $request)
    {
        $validated = $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'exists:comments,id',
        ]);

        Comment::whereIn('id', $validated['comment_ids'])
            ->update(['status' => 'rejected']);

        return back()->with('success', 'Отклонено комментариев: ' . count($validated['comment_ids']));
    }


    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'exists:comments,id',
        ]);

        $count = Comment::whereIn('id', $validated['comment_ids'])->delete();

        return back()->with('success', "Удалено комментариев: {$count}");
    }


    public function getByPost(Post $post)
    {
        $comments = $post->comments()
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'comments' => $comments,
        ]);
    }


    public function stats()
    {
        $stats = [
            'total' => Comment::count(),
            'today' => Comment::whereDate('created_at', today())->count(),
            'pending' => Comment::pending()->count(),
            'approved' => Comment::approved()->count(),
            'rejected' => Comment::where('status', 'rejected')->count(),
            'by_status' => Comment::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status'),
            'recent_pending' => Comment::pending()
                ->with('post')
                ->latest()
                ->take(5)
                ->get(),
            'top_posts' => Comment::selectRaw('post_id, COUNT(*) as comments_count')
                ->with('post')
                ->groupBy('post_id')
                ->orderByDesc('comments_count')
                ->take(5)
                ->get(),
        ];

        return view('admin.comments.stats', compact('stats'));
    }
}