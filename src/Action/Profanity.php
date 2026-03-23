<?php

namespace BobWez98\ProfanityCheckClient\Action;

use BobWez98\ProfanityCheckClient\Client\ProfanityCheck;

class Profanity
{
    public function __construct(
        protected ProfanityCheck $client
    ) {}

    public function check(string $text): mixed
    {
        return $this->client->post($text);
    }

    public static function bind(): void
    {
        app()->singleton(static::class);
    }
}
