<?php

namespace BobWez98\ProfanityCheckClient\Action;

use BobWez98\ProfanityCheckClient\Client\ProfanityCheck;
use BobWez98\ProfanityCheckClient\Tests\TestCase;
use Mockery\MockInterface;
use PHPUnit\Framework\Attributes\Test;

class ProfanityTest extends TestCase
{
    #[Test]
    public function it_can_check_a_string(): void
    {
        $this->mock(ProfanityCheck::class, function (MockInterface $mock) {
            $mock->shouldReceive('post')->once()->with('::string::');
        });

        $action = app(Profanity::class);

        $result = $action->check('::string::');
    }
}
