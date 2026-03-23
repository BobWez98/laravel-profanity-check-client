<?php

namespace BobWez98\ProfanityCheckClient\Client;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;

class ProfanityCheck
{
    public function post(string $text): mixed
    {
        return $this->request()->post('check', [
            'text' => $text,
        ])->json();
    }

    protected function request(): PendingRequest
    {
        return Http::baseUrl('https://profanitycheck.dev/api/v1/');
    }
}
