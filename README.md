# CMS Post Group Builder

Laravel package for grouping CMS posts together via `Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService`.

## `join(Post $postA, Post $postB): PostGroup`

- Ha `$postA` vagy `$postB` már tagja egy post csoportnak, a másik posztot is abba a csoportba teszi.
- Ha egyik poszt sincs még csoportban, létrehoz egy új `PostGroup`-ot `$postA` címe alapján, és mindkét posztot abba teszi.

## `updatePostGroup(Post $post): void`

Frissíti a post csoportját. (Még nincs implementálva.)

## `updatePostSimilarity(Post $post): void`

Frissíti a post hasonlósági adatait. (Még nincs implementálva.)

## Commands

`php artisan cms-post-group-builder:update-post-group {postId}`

Frissíti a megadott post csoportját a `PostGroupBuilderService::updatePostGroup` meghívásával.

`php artisan cms-post-group-builder:update-post-similarity {postId}`

Frissíti a megadott post hasonlósági adatait a `PostGroupBuilderService::updatePostSimilarity` meghívásával.
