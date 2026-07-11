<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Molitor\Cms\Models\Content;
use Molitor\Cms\Models\Post;
use Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService;
use Tests\TestCase;

class PostGroupBuilderServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_new_group_named_after_the_first_post_when_neither_post_has_a_group(): void
    {
        $postA = $this->createPost('Első poszt');
        $postB = $this->createPost('Második poszt');

        $group = $this->service()->join($postA, $postB);

        $this->assertSame('Első poszt', $group->name);
        $this->assertTrue($group->posts()->whereKey($postA->id)->exists());
        $this->assertTrue($group->posts()->whereKey($postB->id)->exists());
    }

    public function test_it_adds_the_other_post_to_the_existing_group_of_the_first_post(): void
    {
        $postA = $this->createPost('Első poszt');
        $postB = $this->createPost('Második poszt');

        $existingGroup = $this->service()->join($postA, $this->createPost('Harmadik poszt'));

        $group = $this->service()->join($postA, $postB);

        $this->assertTrue($group->is($existingGroup));
        $this->assertTrue($group->posts()->whereKey($postB->id)->exists());
    }

    public function test_it_adds_the_first_post_to_the_existing_group_of_the_second_post(): void
    {
        $postA = $this->createPost('Első poszt');
        $postB = $this->createPost('Második poszt');

        $existingGroup = $this->service()->join($postB, $this->createPost('Harmadik poszt'));

        $group = $this->service()->join($postA, $postB);

        $this->assertTrue($group->is($existingGroup));
        $this->assertTrue($group->posts()->whereKey($postA->id)->exists());
    }

    private function service(): PostGroupBuilderService
    {
        return $this->app->make(PostGroupBuilderService::class);
    }

    private function createPost(string $title = 'Teszt poszt'): Post
    {
        $content = Content::query()->create();

        return Post::query()->create([
            'title' => $title,
            'slug' => 'teszt-poszt-'.uniqid(),
            'is_published' => true,
            'lead' => 'Rovid leiras',
            'layout' => 'default',
            'main_image_url' => null,
            'content_id' => $content->id,
            'language_id' => null,
        ]);
    }
}
