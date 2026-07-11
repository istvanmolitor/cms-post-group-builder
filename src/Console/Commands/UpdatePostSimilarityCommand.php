<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Console\Commands;

use Illuminate\Console\Command;
use Molitor\Cms\Models\Post;
use Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService;

class UpdatePostSimilarityCommand extends Command
{
    protected $signature = 'cms-post-group-builder:update-post-similarity {postId}';

    protected $description = 'Update the post similarity of the given post';

    public function handle(PostGroupBuilderService $postGroupBuilderService): int
    {
        $post = Post::findOrFail($this->argument('postId'));

        $postGroupBuilderService->updatePostSimilarity($post);

        return self::SUCCESS;
    }
}
