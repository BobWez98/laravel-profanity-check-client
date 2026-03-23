<?php

namespace BobWez98\ProfanityCheckClient;

use BobWez98\ProfanityCheckClient\Action\Profanity;
use Illuminate\Support\ServiceProvider as BaseServiceProvider;

class ServiceProvider extends BaseServiceProvider
{
    public function boot(): void
    {
        $this
            ->bootActions();
    }

    protected function bootActions(): static
    {
        Profanity::bind();

        return $this;
    }
}
