<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Providers;

use Illuminate\Support\ServiceProvider;
use Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService;

class CmsPostGroupBuilderServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(PostGroupBuilderService::class);
    }
}
