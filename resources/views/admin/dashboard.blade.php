{{-- ============================================
resources/views/admin/dashboard.blade.php
Главная страница админки с дашбордом
============================================ --}}
@extends('layouts.app')

@section('title', 'Панель администратора')

@section('content')
<div class="space-y-8">
    <!-- Header -->
    <div>
        <h1 class="text-4xl font-bold text-gray-900">Панель администратора</h1>
        <p class="text-gray-600 mt-2">Управление содержимым блога</p>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Posts Total -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase">Всего постов</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['posts_total'] }}</p>
                </div>
                <div class="bg-blue-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.posts.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium mt-4 inline-block">
                Управление постами →
            </a>
        </div>

        <!-- Posts Published -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase">Опубликовано</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['posts_published'] }}</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.posts.index') }}?status=published" class="text-green-600 hover:text-green-800 text-sm font-medium mt-4 inline-block">
                Смотреть опубликованные →
            </a>
        </div>

        <!-- Posts Draft -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-gray-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase">Черновики</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['posts_draft'] }}</p>
                </div>
                <div class="bg-gray-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.posts.index') }}?status=draft" class="text-gray-600 hover:text-gray-800 text-sm font-medium mt-4 inline-block">
                Смотреть черновики →
            </a>
        </div>

        <!-- Comments Pending -->
        <div class="bg-white rounded-lg shadow-lg p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600 uppercase">На модерации</p>
                    <p class="text-3xl font-bold text-gray-900 mt-2">{{ $stats['comments_pending'] }}</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <a href="{{ route('admin.comments.index') }}?status=pending" class="text-yellow-600 hover:text-yellow-800 text-sm font-medium mt-4 inline-block">
                Модерировать комментарии →
            </a>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Posts Management -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">📝 Управление постами</h2>
                <a href="{{ route('admin.posts.create') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 text-sm font-medium">
                    + Создать пост
                </a>
            </div>
            
            <div class="space-y-3">
                <a href="{{ route('admin.posts.index') }}" 
                   class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">📋</span>
                        <div>
                            <p class="font-medium text-gray-900">Все посты</p>
                            <p class="text-sm text-gray-500">Просмотр и управление всеми постами</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('admin.posts.index') }}?status=published" 
                   class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <p class="font-medium text-gray-900">Опубликованные</p>
                            <p class="text-sm text-gray-500">{{ $stats['posts_published'] }} постов в публикации</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('admin.posts.index') }}?status=draft" 
                   class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">📄</span>
                        <div>
                            <p class="font-medium text-gray-900">Черновики</p>
                            <p class="text-sm text-gray-500">{{ $stats['posts_draft'] }} неопубликованных постов</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Comments Management -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl font-bold text-gray-900">💬 Управление комментариями</h2>
                <span class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $stats['comments_pending'] }} новых
                </span>
            </div>
            
            <div class="space-y-3">
                <a href="{{ route('admin.comments.index') }}" 
                   class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">💬</span>
                        <div>
                            <p class="font-medium text-gray-900">Все комментарии</p>
                            <p class="text-sm text-gray-500">Просмотр всех комментариев ({{ $stats['comments_total'] }})</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('admin.comments.index') }}?status=pending" 
                   class="flex items-center justify-between p-4 bg-yellow-50 hover:bg-yellow-100 rounded-lg transition border-l-4 border-yellow-500">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">⏳</span>
                        <div>
                            <p class="font-medium text-gray-900">На модерации</p>
                            <p class="text-sm text-gray-500">{{ $stats['comments_pending'] }} ожидают одобрения</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('admin.comments.index') }}?status=approved" 
                   class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <p class="font-medium text-gray-900">Одобренные</p>
                            <p class="text-sm text-gray-500">Опубликованные комментарии</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <a href="{{ route('admin.comments.index') }}?status=rejected" 
                   class="flex items-center justify-between p-4 bg-gray-50 hover:bg-gray-100 rounded-lg transition">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">❌</span>
                        <div>
                            <p class="font-medium text-gray-900">Отклоненные</p>
                            <p class="text-sm text-gray-500">Отклоненные комментарии</p>
                        </div>
                    </div>
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Posts -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">📰 Последние посты</h2>
            <div class="space-y-3">
                @php
                    $recentPosts = \App\Models\Post::latest()->take(5)->get();
                @endphp
                @forelse($recentPosts as $post)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <a href="{{ route('admin.posts.show', $post) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                {{ Str::limit($post->title, 40) }}
                            </a>
                            <p class="text-xs text-gray-500 mt-1">
                                {{ $post->created_at->diffForHumans() }}
                            </p>
                        </div>
                        @if($post->status === 'published')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Опубликован</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Черновик</span>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Нет постов</p>
                @endforelse
            </div>
        </div>

        <!-- Recent Comments -->
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">💬 Последние комментарии</h2>
            <div class="space-y-3">
                @php
                    $recentComments = \App\Models\Comment::with('post')->latest()->take(5)->get();
                @endphp
                @forelse($recentComments as $comment)
                    <div class="flex items-start justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="font-medium text-gray-900 text-sm">{{ $comment->author_name }}</span>
                                @if($comment->status === 'pending')
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">На модерации</span>
                                @elseif($comment->status === 'approved')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Одобрен</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Отклонен</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-600">{{ Str::limit($comment->content, 60) }}</p>
                            <p class="text-xs text-gray-400 mt-1">
                                К посту: <a href="{{ route('admin.posts.show', $comment->post) }}" class="hover:text-blue-600">{{ Str::limit($comment->post->title, 30) }}</a>
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 text-sm">Нет комментариев</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- System Info -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold mb-2">🚀 Система работает нормально</h3>
                <p class="text-blue-100 text-sm">
                    Версия Laravel: {{ app()->version() }} | 
                    PHP: {{ phpversion() }} | 
                    Время: {{ now()->format('d.m.Y H:i:s') }}
                </p>
            </div>
            <a href="{{ route('home') }}" target="_blank" 
               class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 font-medium text-sm">
                Открыть сайт →
            </a>
        </div>
    </div>
</div>
@endsection