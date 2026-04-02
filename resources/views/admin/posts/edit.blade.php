@extends('layouts.app')

@section('title', 'Редактировать пост')

@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-3xl font-bold text-gray-900 mb-8">Редактировать пост</h2>

    <form action="{{ route('admin.posts.update', $post) }}" method="POST" class="bg-white rounded-lg shadow p-8">
        @csrf
        @method('PUT')

        <div class="space-y-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Название</label>
                <input type="text" name="title" value="{{ old('title', $post->title) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                       required>
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Содержание</label>
                <textarea name="content" rows="15" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" 
                          required>{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Запланировать публикацию</label>
                <input type="datetime-local" name="scheduled_at" 
                       value="{{ old('scheduled_at', $post->scheduled_at?->format('Y-m-d\TH:i')) }}" 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                @error('scheduled_at')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <button type="submit" 
                        class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                    Сохранить изменения
                </button>
                <a href="{{ route('admin.posts.index') }}" 
                   class="bg-white text-gray-700 px-6 py-2 rounded-lg border border-gray-300 hover:bg-gray-50">
                    Отмена
                </a>
            </div>
        </div>
    </form>
</div>
@endsection
