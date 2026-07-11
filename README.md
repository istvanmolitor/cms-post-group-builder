# CMS Post Group Builder

Laravel package for grouping CMS posts together via `Molitor\CmsPostGroupBuilder\Services\PostGroupBuilderService`.

## `join(Post $postA, Post $postB): PostGroup`

- Ha `$postA` vagy `$postB` már tagja egy post csoportnak, a másik posztot is abba a csoportba teszi.
- Ha egyik poszt sincs még csoportban, létrehoz egy új `PostGroup`-ot `$postA` címe alapján, és mindkét posztot abba teszi.
