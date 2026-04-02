@extends('layouts.app')

@section('title', 'Управление комментариями')

@section('content')
<div class="space-y-6">
    <h2 class="text-3xl font-bold text-gray-900">Управление комментариями</h2>

    <!-- Statistics -->
    <div class="grid grid-cols-4 gap-4">
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Всего</div>
            <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">На модерации</div>
            <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Одобрено</div>
            <div class="text-2xl font-bold text-green-600">{{ $stats['approved'] }}</div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow">
            <div class="text-sm text-gray-500">Отклонено</div>
            <div class="text-2xl font-bold text-red-600">{{ $stats['rejected'] }}</div>
        </div>
    </div>

    <!-- Comments List -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="divide-y divide-gray-200">
            @forelse($comments as $comment)
                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="font-semibold text-gray-900">{{ $comment->author_name }}</span>
                                <span class="text-sm text-gray-500">{{ $comment->author_email }}</span>
                                @if($comment->status === 'pending')
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">На модерации</span>
                                @elseif($comment->status === 'approved')
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Одобрено</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Отклонено</span>
                                @endif
                            </div>
                            <p class="text-sm text-gray-500 mb-2">К посту: {{ $comment->post->title }}</p>
                            <p class="text-gray-700">{{ $comment->content }}</p>
                            <p class="text-xs text-gray-400 mt-2">{{ $comment->created_at->format('d.m.Y H:i') }}</p>
                        </div>
                        <div class="flex gap-2 ml-4">
                            @if($comment->status !== 'approved')
                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-green-600 hover:text-green-900 text-sm">Одобрить</button>
                                </form>
                            @endif
                            @if($comment->status !== 'rejected')
                                <form action="{{ route('admin.comments.reject', $comment) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="text-yellow-600 hover:text-yellow-900 text-sm">Отклонить</button>
                                </form>
                            @endif
                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" 
                                  onsubmit="return confirm('Удалить комментарий?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Удалить</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-gray-500">
                    Нет комментариев
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $comments->links() }}
    </div>
</div>
@endsection