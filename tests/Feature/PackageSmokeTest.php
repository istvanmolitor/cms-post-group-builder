<?php

namespace Molitor\CmsPostGroupBuilder\Tests\Feature;

use Molitor\CmsPostGroupBuilder\Providers\CmsPostGroupBuilderServiceProvider;
use Tests\TestCase;

class PackageSmokeTest extends TestCase
{
    public function test_service_provider_is_loaded(): void
    {
        $this->assertTrue(class_exists(CmsPostGroupBuilderServiceProvider::class));
        $this->assertTrue($this->app->providerIsLoaded(CmsPostGroupBuilderServiceProvider::class));
    }
}
