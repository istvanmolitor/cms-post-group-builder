<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Services;

use Illuminate\Support\Str;
use Molitor\Cms\Models\Post;
use Molitor\Cms\Models\PostGroup;

class PostGroupBuilderService
{
    public function updatePostGroup(Post $post): void
    {
        
    }

    public function updatePostSimilarity(Post $post): void
    {

    }

    public function join(Post $postA, Post $postB): PostGroup
    {
        $group = $postA->postGroups()->first() ?? $postB->postGroups()->first();

        if ($group === null) {
            $group = PostGroup::create([
                'name' => $postA->title,
                'slug' => $this->generateUniqueSlug($postA->title),
            ]);
        }

        $group->posts()->syncWithoutDetaching([$postA->id, $postB->id]);

        return $group;
    }

    private function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $uniqueSlug = $slug;
        $suffix = 2;

        while (PostGroup::where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = $slug.'-'.$suffix;
            $suffix++;
        }

        return $uniqueSlug;
    }
}
