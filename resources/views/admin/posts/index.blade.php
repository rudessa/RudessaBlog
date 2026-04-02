@extends('layouts.app')

@section('title', 'Управление постами')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-3xl font-bold text-gray-900">Управление постами</h2>
        <a href="{{ route('admin.posts.create') }}" 
           class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            + Создать пост
        </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Всего</div>
            <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Опубликовано</div>
            <div class="text-2xl font-bold text-green-600">{{ $stats['published'] }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Черновики</div>
            <div class="text-2xl font-bold text-gray-600">{{ $stats['draft'] }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Запланировано</div>
            <div class="text-2xl font-bold text-blue-600">{{ $stats['scheduled'] }}</div>
        </div>
    </div>

    <!-- Posts Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Название</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Действия</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($posts as $post)
                    <tr>
                        <td class="px-6 py-4">
                            <div class="text-sm font-medium text-gray-900">{{ $post->title }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($post->status === 'published')
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Опубликовано</span>
                            @elseif($post->status === 'draft')
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Черновик</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Снято</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $post->created_at->format('d.m.Y H:i') }}
                        </td>
                        <td class="px-6 py-4 text-right text-sm space-x-2">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-600 hover:text-blue-900">Редактировать</a>
                            
                            @if($post->status !== 'published')
                                <form action="{{ route('admin.posts.publish', $post) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-900">Опубликовать</button>
                                </form>
                            @else
                                <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900">Снять</button>
                                </form>
                            @endif
                            
                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline" 
                                  onsubmit="return confirm('Удалить этот пост?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            Нет постов
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $posts->links() }}
    </div>
</div>
@endsection
