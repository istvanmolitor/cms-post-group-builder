<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Console\Commands;

use Illuminate\Console\Command;
use Molitor\Cms\Models\Post;
use Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService;

class UpdateAllPostsSimilarityCommand extends Command
{
    protected $signature = 'cms-post-group-builder:update-all-posts-similarity';

    protected $description = 'Update the post similarity of all posts';

    public function handle(PostGroupBuilderService $postGroupBuilderService): int
    {
        $bar = $this->output->createProgressBar(Post::count());
        $bar->start();

        Post::query()->lazyById()->each(function (Post $post) use ($postGroupBuilderService, $bar) {
            $postGroupBuilderService->updatePostSimilarity($post);

            $bar->advance();
        });

        $bar->finish();
        $this->newLine();

        return self::SUCCESS;
    }
}
