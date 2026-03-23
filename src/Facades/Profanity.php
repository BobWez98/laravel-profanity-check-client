<?php

namespace BobWez98\ProfanityCheckClient\Facades;

use BobWez98\ProfanityCheckClient\Action\Profanity as ProfanityAction;
use Illuminate\Support\Facades\Facade;

class Profanity extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return ProfanityAction::class;
    }
}
