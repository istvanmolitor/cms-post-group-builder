<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Console\Commands;

use Illuminate\Console\Command;
use Molitor\Cms\Models\Post;
use Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService;

class UpdatePostGroupCommand extends Command
{
    protected $signature = 'cms-post-group-builder:update-post-group {postId}';

    protected $description = 'Update the post group of the given post';

    public function handle(PostGroupBuilderService $postGroupBuilderService): int
    {
        $post = Post::findOrFail($this->argument('postId'));

        $postGroupBuilderService->updatePostGroup($post);

        return self::SUCCESS;
    }
}
