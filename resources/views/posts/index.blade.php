@extends('layouts.app')

@section('title', 'Главная - Блог')

@section('content')
<div class="space-y-8">
    <h2 class="text-4xl font-bold text-gray-900">Последние посты</h2>

    @forelse($posts as $post)
        <article class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="p-6">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">
                    <a href="{{ route('posts.show', $post->slug) }}" class="hover:text-blue-600">
                        {{ $post->title }}
                    </a>
                </h3>
                
                <div class="text-sm text-gray-500 mb-4">
                    Опубликовано: {{ $post->published_at->format('d.m.Y H:i') }}
                </div>
                
                <div class="text-gray-700 mb-4">
                    {{ Str::limit(strip_tags($post->content), 300) }}
                </div>
                
                <a href="{{ route('posts.show', $post->slug) }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                    Читать далее →
                </a>
            </div>
        </article>
    @empty
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <p class="text-gray-500 text-lg">Пока нет опубликованных постов</p>
        </div>
    @endforelse

    <!-- Pagination -->
    <div class="mt-8">
        {{ $posts->links() }}
    </div>
</div>
@endsection