<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Providers;

use Illuminate\Support\ServiceProvider;
use Molitor\CmsPostGroupBuilder\Console\Commands\UpdateAllPostsSimilarityCommand;
use Molitor\CmsPostGroupBuilder\Console\Commands\UpdatePostGroupCommand;
use Molitor\CmsPostGroupBuilder\Console\Commands\UpdatePostSimilarityCommand;
use Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService;

class CmsPostGroupBuilderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PostGroupBuilderService::class);
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                UpdatePostGroupCommand::class,
                UpdatePostSimilarityCommand::class,
                UpdateAllPostsSimilarityCommand::class,
            ]);
        }
    }
}
