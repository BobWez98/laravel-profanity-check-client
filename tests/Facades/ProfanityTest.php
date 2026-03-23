<?php

namespace BobWez98\ProfanityCheckClient\Tests\Facades;

use BobWez98\ProfanityCheckClient\Action\Profanity;
use BobWez98\ProfanityCheckClient\Facades\Profanity as ProfanityFacade;
use BobWez98\ProfanityCheckClient\Tests\TestCase;
use PHPUnit\Framework\Attributes\Test;

class ProfanityTest extends TestCase
{
    #[Test]
    public function it_can_resolve_the_facade(): void
    {
        $resolved = ProfanityFacade::getFacadeRoot();

        expect($resolved)->toBeInstanceOf(Profanity::class);
    }
}
