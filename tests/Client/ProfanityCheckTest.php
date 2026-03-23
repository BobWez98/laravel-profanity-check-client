<?php

namespace BobWez98\ProfanityCheckClient\Tests\Client;

use BobWez98\ProfanityCheckClient\Client\ProfanityCheck;
use BobWez98\ProfanityCheckClient\Tests\TestCase;
use Illuminate\Support\Facades\Http;
use PHPUnit\Framework\Attributes\Test;

class ProfanityCheckTest extends TestCase
{
    #[Test]
    public function it_can_make_a_request(): void
    {
        Http::fake([
            'https://profanitycheck.dev/api/v1/check' => Http::response([
                'flagged' => true,
                'max_severity' => 1,
                'matches' => [
                    [
                        'term' => 'fuck',
                        'category' => 'other',
                        'severity' => 1,
                        'score' => 1,
                    ],
                ],
            ]),
        ])->preventStrayRequests();

        $client = app(ProfanityCheck::class);

        $result = $client->post('fuck');

        $this->assertSame($result, [
            'flagged' => true,
            'max_severity' => 1,
            'matches' => [
                [
                    'term' => 'fuck',
                    'category' => 'other',
                    'severity' => 1,
                    'score' => 1,
                ],
            ],
        ]);
    }
}
