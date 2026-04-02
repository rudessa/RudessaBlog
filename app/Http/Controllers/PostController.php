<?php


namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::published()
            ->latest('published_at')
            ->paginate(15);

        return view('posts.index', compact('posts'));
    }


    public function show(Post $post)
    {
        if (!$post->isPublished()) {
            abort(404, 'Пост не найден или еще не опубликован');
        }

        $comments = $post->approvedComments()
            ->latest()
            ->paginate(20);

        return view('posts.show', compact('post', 'comments'));
    }


    public function adminIndex(Request $request)
    {
        $query = Post::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $posts = $query->paginate(20)->withQueryString();

        $stats = [
            'total' => Post::count(),
            'published' => Post::where('status', 'published')->count(),
            'draft' => Post::where('status', 'draft')->count(),
            'scheduled' => Post::where('status', 'draft')
                ->whereNotNull('scheduled_at')
                ->where('scheduled_at', '>', now())
                ->count(),
        ];

        return view('admin.posts.index', compact('posts', 'stats'));
    }


    public function adminShow(Post $post)
    {
        $post->load(['comments' => function ($query) {
            $query->latest();
        }]);

        return view('admin.posts.show', compact('post'));
    }


    public function create()
    {
        return view('admin.posts.create');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'status' => ['sometimes', Rule::in(['draft', 'published'])],
            'scheduled_at' => 'nullable|date|after:now',
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        $post = Post::create([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'status' => $validated['status'] ?? 'draft',
            'scheduled_at' => $validated['scheduled_at'] ?? null,
            'published_at' => ($validated['status'] ?? 'draft') === 'published' ? now() : null,
        ]);

        return redirect()
            ->route('admin.posts.show', $post)
            ->with('success', 'Пост успешно создан!');
    }


    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }


    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10',
            'scheduled_at' => 'nullable|date',
        ]);

        $slug = $post->slug;
        if ($post->title !== $validated['title']) {
            $slug = Str::slug($validated['title']);
            $originalSlug = $slug;
            $counter = 1;

            while (Post::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }
        }

        $post->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'content' => $validated['content'],
            'scheduled_at' => $validated['scheduled_at'],
        ]);

        return redirect()
            ->route('admin.posts.show', $post)
            ->with('success', 'Пост успешно обновлен!');
    }


    public function destroy(Post $post)
    {
        $title = $post->title;
        $post->delete();

        return redirect()
            ->route('admin.posts.index')
            ->with('success', "Пост «{$title}» успешно удален!");
    }


    public function publish(Post $post)
    {
        if ($post->status === 'published') {
            return back()->with('info', 'Пост уже опубликован');
        }

        $post->publish();

        return back()->with('success', 'Пост успешно опубликован!');
    }


    public function unpublish(Post $post)
    {
        if ($post->status !== 'published') {
            return back()->with('info', 'Пост не опубликован');
        }

        $post->unpublish();

        return back()->with('success', 'Пост снят с публикации!');
    }


    public function schedule(Request $request, Post $post)
    {
        $validated = $request->validate([
            'scheduled_at' => 'required|date|after:now',
        ]);

        $post->update([
            'scheduled_at' => $validated['scheduled_at'],
            'status' => 'draft',
        ]);

        return back()->with(
            'success', 
            'Пост запланирован к публикации на ' . 
            $post->scheduled_at->format('d.m.Y H:i')
        );
    }


    public function cancelSchedule(Post $post)
    {
        $post->update([
            'scheduled_at' => null,
        ]);

        return back()->with('success', 'Планирование отменено');
    }


    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'post_ids' => 'required|array',
            'post_ids.*' => 'exists:posts,id',
        ]);

        $count = Post::whereIn('id', $validated['post_ids'])->delete();

        return back()->with('success', "Удалено постов: {$count}");
    }


    public function bulkUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'post_ids' => 'required|array',
            'post_ids.*' => 'exists:posts,id',
            'status' => ['required', Rule::in(['draft', 'published', 'unpublished'])],
        ]);

        $posts = Post::whereIn('id', $validated['post_ids'])->get();

        foreach ($posts as $post) {
            if ($validated['status'] === 'published') {
                $post->publish();
            } elseif ($validated['status'] === 'unpublished') {
                $post->unpublish();
            } else {
                $post->update(['status' => $validated['status']]);
            }
        }

        return back()->with('success', 'Статус обновлен для ' . count($posts) . ' постов');
    }
}

