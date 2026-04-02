@extends('layouts.app')

@section('title', $post->title . ' - Блог')

@section('content')
<style>
    /* Дополнительные кастомные стили поверх Tailwind */
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(2px);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .glass-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 25px -12px rgba(0, 0, 0, 0.15);
    }
    .comment-item {
        transition: background 0.2s;
    }
    .comment-item:hover {
        background: rgba(249, 250, 251, 0.8);
    }
    .gradient-btn {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        transition: all 0.2s;
    }
    .gradient-btn:hover {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
    }
    .input-focus {
        transition: all 0.2s;
    }
    .input-focus:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
        outline: none;
    }
    .prose-custom {
        font-size: 1.05rem;
        line-height: 1.7;
    }
</style>

<!-- Hero section с постом -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Пост - главная карточка -->
    <article class="glass-card rounded-2xl shadow-xl overflow-hidden mb-10 border border-white/20">
        <div class="p-6 sm:p-8 md:p-10">
            <!-- Заголовок с декоративной линией -->
            <div class="relative mb-6">
                <div class="absolute -left-3 top-0 w-1.5 h-12 bg-gradient-to-b from-blue-500 to-indigo-600 rounded-full"></div>
                <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-gray-800 tracking-tight pl-4">
                    {{ $post->title }}
                </h1>
            </div>
            
            <!-- Мета-информация с иконкой -->
            <div class="flex items-center text-sm text-gray-500 mb-8 pl-4">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <time datetime="{{ $post->published_at->toIso8601String() }}">
                    {{ $post->published_at->format('d.m.Y H:i') }}
                </time>
            </div>
            
            <!-- Контент поста -->
            <div class="prose prose-custom prose-blue max-w-none text-gray-700 mb-6">
                {!! nl2br(e($post->content)) !!}
            </div>
            
            <!-- Декоративный разделитель -->
            <div class="border-t border-gray-100 pt-6 mt-6 flex justify-end">
                <span class="inline-flex items-center text-sm text-gray-400">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"></path>
                    </svg>
                    Блог
                </span>
            </div>
        </div>
    </article>

    <!-- Блок комментариев -->
    <div class="glass-card rounded-2xl shadow-xl overflow-hidden border border-white/20">
        <div class="p-6 sm:p-8">
            <!-- Заголовок с кастомным счётчиком -->
            <div class="flex items-center justify-between flex-wrap gap-2 mb-8">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-7 h-7 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    Комментарии <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-2.5 py-0.5 rounded-full ml-1">{{ $comments->total() }}</span>
                </h2>
            </div>

            <!-- Форма добавления комментария -->
            <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-10 bg-gray-50/70 rounded-xl p-5 border border-gray-100">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Ваше имя</label>
                        <input type="text" name="author_name" value="{{ old('author_name') }}" 
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white input-focus" 
                               required placeholder="Алексей">
                        @error('author_name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">Email</label>
                        <input type="email" name="author_email" value="{{ old('author_email') }}" 
                               class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white input-focus" 
                               required placeholder="alex@example.com">
                        @error('author_email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <div class="mt-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Комментарий</label>
                    <textarea name="content" rows="4" 
                              class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-white input-focus resize-none" 
                              required placeholder="Поделитесь своим мнением...">{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mt-6 text-right">
                    <button type="submit" class="gradient-btn text-white font-medium px-6 py-2.5 rounded-xl shadow-md inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                        Отправить
                    </button>
                </div>
            </form>

            <!-- Сообщение о модерации -->
            @if($comments->isEmpty() && $post->comments()->pending()->exists())
                <div class="bg-amber-50 border-l-4 border-amber-400 rounded-xl p-4 mb-6 flex items-start gap-3">
                    <svg class="w-5 h-5 text-amber-500 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <p class="text-amber-700 text-sm">⏳ Есть комментарии на модерации. Они появятся после одобрения администратором.</p>
                </div>
            @endif

            <!-- Список комментариев -->
            <div class="space-y-5">
                @forelse($comments as $comment)
                    <div class="comment-item rounded-xl p-4 transition-all duration-150 border border-gray-100 hover:border-gray-200 hover:shadow-sm">
                        <div class="flex items-start gap-3">
                            <!-- Аватар (цветной инициал) -->
                            <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gradient-to-br from-blue-400 to-indigo-500 flex items-center justify-center text-white font-semibold text-sm shadow-sm">
                                {{ strtoupper(substr($comment->author_name, 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <div class="flex flex-wrap items-baseline justify-between gap-1 mb-1.5">
                                    <div>
                                        <span class="font-semibold text-gray-800">{{ $comment->author_name }}</span>
                                        <span class="text-xs text-gray-400 ml-2">
                                            {{ $comment->created_at->diffForHumans() }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-gray-400">
                                        {{ $comment->created_at->format('d.m.Y H:i') }}
                                    </span>
                                </div>
                                <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                                <!-- маленькая "ответить" (декоративно) -->
                                <div class="mt-2">
                                    <button class="text-xs text-blue-500 hover:text-blue-700 inline-flex items-center gap-1 transition">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                                        </svg>
                                        Ответить
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-10 text-gray-400 border-2 border-dashed border-gray-200 rounded-xl">
                        <svg class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <p class="text-lg font-medium">Пока нет одобренных комментариев</p>
                        <p class="text-sm">Будьте первым, кто поделится мыслями!</p>
                    </div>
                @endforelse
            </div>

            <!-- Пагинация -->
            @if($comments->hasPages())
                <div class="mt-8 pt-4 border-t border-gray-100">
                    {{ $comments->onEachSide(1)->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection