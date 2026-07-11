<?php

declare(strict_types=1);

namespace Molitor\CmsPostGroupBuilder\Services;

use Illuminate\Support\Str;
use Molitor\Cms\Models\Post;
use Molitor\Cms\Models\PostGroup;
use Molitor\CmsPostRelations\Models\PostRelationType;
use Molitor\CmsPostRelations\Repositories\PostRelationRepositoryInterface;
use Molitor\CmsPostRelations\Repositories\PostRelationTypeRepositoryInterface;
use Molitor\CmsSearch\Services\PostIndexService;

class PostGroupBuilderService
{
    private ?PostRelationType $postRelationType = null;

    public function __construct(
        private readonly PostIndexService $postIndexService,
        private readonly PostRelationTypeRepositoryInterface $postRelationTypeRepository,
        private readonly PostRelationRepositoryInterface $postRelationRepository,
    ) {}

    public function updatePostGroup(Post $post): void
    {

    }

    public function updatePostSimilarity(Post $post): void
    {
        $postRelationType = $this->getPostRalationType();

        $this->postRelationRepository->deleteByPostAndType($post->id, $postRelationType->id);

        $similarPosts = $this->getSimilarPosts($post, 5);

        foreach ($similarPosts as $similarPost) {
            $this->postRelationRepository->create(
                $post->id,
                $similarPost['id'],
                (int) ($similarPost['score'] * 1000),
                $postRelationType->id,
            );
        }
    }

    /**
     * Elasticben rákeres a post címére, és visszaadja a hasonló postok
     * azonosítóit a hasonlóság (relevancia score) szerint csökkenő sorrendben.
     *
     * @return array<int, array{id: int, score: float}>
     */
    public function getSimilarPosts(Post $post, int $limit = 10): array
    {
        $result = $this->postIndexService->search($post->title, ['per_page' => $limit + 1]);

        return collect($result['hits'])
            ->map(fn (array $hit) => ['id' => (int) $hit['_id'], 'score' => (float) $hit['_score']])
            ->reject(fn (array $hit) => $hit['id'] === $post->id)
            ->take($limit)
            ->values()
            ->all();
    }

    public function getPostGroupByGroup(Post $post): PostGroup
    {
        return $post->postGroups()->first();
    }

    public function join(Post $postA, Post $postB): PostGroup
    {
        $group = $this->getPostGroupByGroup($postA) ?? $this->getPostGroupByGroup($postB);

        if ($group === null) {
            $group = PostGroup::create([
                'name' => $postA->title,
                'slug' => $this->generateUniqueSlug($postA->title),
            ]);
        }

        $group->posts()->syncWithoutDetaching([$postA->id, $postB->id]);

        return $group;
    }

    public function getPostRalationType(): PostRelationType
    {
        if($this->postRelationType === null) {
            $this->postRelationType = $this->postRelationTypeRepository->firstOrCreateBySlug('hasonlosag');
        }
        return $this->postRelationType;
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
