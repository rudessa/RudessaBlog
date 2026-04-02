<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class PublishScheduledPosts extends Command
{
    /**
     * Название и сигнатура консольной команды.
     *
     * @var string
     */
    protected $signature = 'posts:publish-scheduled
                            {--dry-run : Показать посты без их публикации}
                            {--limit= : Максимальное количество постов для публикации}';

    /**
     * Описание консольной команды.
     *
     * @var string
     */
    protected $description = 'Публикует посты, у которых наступило запланированное время публикации';

    /**
     * Выполнение консольной команды.
     */
    public function handle()
    {
        $this->info('🔍 Поиск постов для публикации...');
        $this->newLine();

        $query = Post::scheduled();

        if ($limit = $this->option('limit')) {
            $query->limit($limit);
        }

        $posts = $query->get();

        if ($posts->isEmpty()) {
            $this->info('✅ Нет постов для публикации');
            $this->newLine();
            
            $this->showUpcomingPosts();
            
            return Command::SUCCESS;
        }

        $this->line("Найдено постов для публикации: <fg=yellow>{$posts->count()}</>");
        $this->newLine();

        if ($this->option('dry-run')) {
            $this->warn('⚠️  РЕЖИМ ТЕСТИРОВАНИЯ (--dry-run)');
            $this->warn('Посты НЕ будут опубликованы');
            $this->newLine();
            
            $this->displayPostsTable($posts);
            
            return Command::SUCCESS;
        }

        $successCount = 0;
        $errorCount = 0;

        foreach ($posts as $post) {
            try {
                $post->publish();
                
                $successCount++;
                
                $this->line("✓ Опубликован: <fg=green>{$post->title}</>");
                $this->line("  URL: <fg=cyan>" . route('posts.show', $post->slug) . "</>");
                $this->line("  Запланировано на: <fg=yellow>{$post->scheduled_at->format('d.m.Y H:i')}</>");
                $this->newLine();
                
                Log::info("Автоматически опубликован пост: {$post->title} (ID: {$post->id})");
                
            } catch (\Exception $e) {
                $errorCount++;
                
                $this->error("✗ Ошибка при публикации: {$post->title}");
                $this->error("  Причина: {$e->getMessage()}");
                $this->newLine();
                
                Log::error("Ошибка при автопубликации поста {$post->id}: {$e->getMessage()}");
            }
        }

        $this->displaySummary($successCount, $errorCount);

        return $errorCount > 0 ? Command::FAILURE : Command::SUCCESS;
    }


    protected function displayPostsTable($posts)
    {
        $headers = ['ID', 'Название', 'Запланировано на', 'Статус'];
        $rows = [];

        foreach ($posts as $post) {
            $rows[] = [
                $post->id,
                \Illuminate\Support\Str::limit($post->title, 50),
                $post->scheduled_at->format('d.m.Y H:i'),
                $post->status,
            ];
        }

        $this->table($headers, $rows);
    }


    protected function showUpcomingPosts()
    {
        $upcomingPosts = Post::where('status', 'draft')
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '>', now())
            ->orderBy('scheduled_at')
            ->limit(5)
            ->get();

        if ($upcomingPosts->isNotEmpty()) {
            $this->info('📅 Предстоящие публикации:');
            $this->newLine();

            foreach ($upcomingPosts as $post) {
                $timeUntil = $post->scheduled_at->diffForHumans();
                $this->line("  • {$post->title}");
                $this->line("    Публикация: {$post->scheduled_at->format('d.m.Y H:i')} ({$timeUntil})");
            }
            
            $this->newLine();
        }
    }


    protected function displaySummary($successCount, $errorCount)
    {
        $this->newLine();
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->line('<fg=white;options=bold>ИТОГИ ПУБЛИКАЦИИ</>');
        $this->line('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();

        if ($successCount > 0) {
            $this->info("✓ Успешно опубликовано: {$successCount}");
        }

        if ($errorCount > 0) {
            $this->error("✗ Ошибок: {$errorCount}");
        }

        $this->newLine();
        $this->info('Время выполнения: ' . now()->format('d.m.Y H:i:s'));
        $this->newLine();
    }
}