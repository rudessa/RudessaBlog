@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold text-gray-900">{{ $post->title }}</h2>
        <div class="flex gap-2">
            <a href="{{ route('admin.posts.edit', $post) }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Редактировать
            </a>
            <a href="{{ route('admin.posts.index') }}" 
               class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                Назад к списку
            </a>
        </div>
    </div>

    <!-- Post Info -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <span class="text-sm text-gray-500">Статус:</span>
                @if($post->status === 'published')
                    <span class="ml-2 px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">Опубликовано</span>
                @elseif($post->status === 'draft')
                    <span class="ml-2 px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800">Черновик</span>
                @else
                    <span class="ml-2 px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-800">Снято</span>
                @endif
            </div>
            <div>
                <span class="text-sm text-gray-500">Slug:</span>
                <span class="ml-2 text-sm text-gray-900 font-mono">{{ $post->slug }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-500">Создано:</span>
                <span class="ml-2 text-sm text-gray-900">{{ $post->created_at->format('d.m.Y H:i') }}</span>
            </div>
            <div>
                <span class="text-sm text-gray-500">Обновлено:</span>
                <span class="ml-2 text-sm text-gray-900">{{ $post->updated_at->format('d.m.Y H:i') }}</span>
            </div>
            @if($post->published_at)
            <div>
                <span class="text-sm text-gray-500">Опубликовано:</span>
                <span class="ml-2 text-sm text-gray-900">{{ $post->published_at->format('d.m.Y H:i') }}</span>
            </div>
            @endif
            @if($post->scheduled_at)
            <div>
                <span class="text-sm text-gray-500">Запланировано:</span>
                <span class="ml-2 text-sm text-gray-900">{{ $post->scheduled_at->format('d.m.Y H:i') }}</span>
            </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="flex gap-2 pt-4 border-t">
            @if($post->status !== 'published')
                <form action="{{ route('admin.posts.publish', $post) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                        📢 Опубликовать
                    </button>
                </form>
            @else
                <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-yellow-600 text-white px-4 py-2 rounded-lg hover:bg-yellow-700">
                        ⏸️ Снять с публикации
                    </button>
                </form>
            @endif

            @if($post->status === 'published')
                <a href="{{ route('posts.show', $post->slug) }}" target="_blank"
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    👁️ Посмотреть на сайте
                </a>
            @endif

            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" 
                  onsubmit="return confirm('Вы уверены, что хотите удалить этот пост?')" class="ml-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    🗑️ Удалить
                </button>
            </form>
        </div>
    </div>

    <!-- Post Content -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">Содержание:</h3>
        <div class="prose max-w-none text-gray-700 whitespace-pre-wrap">{{ $post->content }}</div>
    </div>

    <!-- Comments Section -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-xl font-bold text-gray-900 mb-4">
            Комментарии ({{ $post->comments->count() }})
        </h3>

        @if($post->comments->isEmpty())
            <p class="text-gray-500 text-center py-8">Пока нет комментариев</p>
        @else
            <div class="space-y-4">
                @foreach($post->comments as $comment)
                    <div class="border-l-4 pl-4 py-2
                        @if($comment->status === 'approved') border-green-500
                        @elseif($comment->status === 'pending') border-yellow-500
                        @else border-red-500
                        @endif">
                        <div class="flex justify-between items-start mb-2">
                            <div>
                                <span class="font-semibold text-gray-900">{{ $comment->author_name }}</span>
                                <span class="text-sm text-gray-500 ml-2">{{ $comment->author_email }}</span>
                                @if($comment->status === 'pending')
                                    <span class="ml-2 px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">На модерации</span>
                                @elseif($comment->status === 'approved')
                                    <span class="ml-2 px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Одобрено</span>
                                @else
                                    <span class="ml-2 px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Отклонено</span>
                                @endif
                            </div>
                            <span class="text-sm text-gray-500">{{ $comment->created_at->format('d.m.Y H:i') }}</span>
                        </div>
                        <p class="text-gray-700 mb-2">{{ $comment->content }}</p>
                        
                        <div class="flex gap-2">
                            @if($comment->status !== 'approved')
                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-sm text-green-600 hover:text-green-900">✓ Одобрить</button>
                                </form>
                            @endif
                            @if($comment->status !== 'rejected')
                                <form action="{{ route('admin.comments.reject', $comment) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-sm text-yellow-600 hover:text-yellow-900">✗ Отклонить</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" 
                                  onsubmit="return confirm('Удалить комментарий?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-900">🗑️ Удалить</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
