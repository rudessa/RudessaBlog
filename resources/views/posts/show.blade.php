@extends('layouts.app')

@section('title', $post->title . ' - Блог')

@section('content')
<article class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
    <div class="p-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-4">{{ $post->title }}</h1>
        
        <div class="text-sm text-gray-500 mb-6">
            Опубликовано: {{ $post->published_at->format('d.m.Y H:i') }}
        </div>
        
        <div class="prose max-w-none text-gray-700 mb-8">
            {!! nl2br(e($post->content)) !!}
        </div>
    </div>
</article>

<!-- Comments Section -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="p-8">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">
            Комментарии ({{ $comments->total() }})
        </h2>

        <!-- Comment Form -->
        <form action="{{ route('comments.store', $post) }}" method="POST" class="mb-8">
            @csrf
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Имя</label>
                    <input type="text" name="author_name" value="{{ old('author_name') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                           required>
                    @error('author_name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="author_email" value="{{ old('author_email') }}" 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                           required>
                    @error('author_email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Комментарий</label>
                    <textarea name="content" rows="4" 
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                              required>{{ old('content') }}</textarea>
                    @error('content')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Отправить комментарий
                </button>
            </div>
        </form>

        <!-- Comments List -->
        <div class="space-y-6">
            @if($comments->isEmpty() && $post->comments()->pending()->exists())
                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                    <p class="text-yellow-800">
                        ⏳ Есть комментарии на модерации. Они появятся после одобрения администратором.
                    </p>
                </div>
            @endif

            @forelse($comments as $comment)
                <div class="border-l-4 border-blue-500 pl-4 py-2">
                    <div class="flex justify-between items-start mb-2">
                        <div>
                            <span class="font-semibold text-gray-900">{{ $comment->author_name }}</span>
                            <span class="text-sm text-gray-500 ml-2">
                                {{ $comment->created_at->format('d.m.Y H:i') }}
                            </span>
                        </div>
                    </div>
                    <p class="text-gray-700">{{ $comment->content }}</p>
                </div>
            @empty
                <p class="text-gray-500">Пока нет одобренных комментариев. Будьте первым!</p>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($comments->hasPages())
            <div class="mt-6">
                {{ $comments->links() }}
            </div>
        @endif
    </div>
</div>
@endsection