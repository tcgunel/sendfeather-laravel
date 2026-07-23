<?php

namespace Sendfeather\Laravel\Facades;

use Illuminate\Support\Facades\Facade;
use Sendfeather\Laravel\SendfeatherClient;

class Sendfeather extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return SendfeatherClient::class;
    }
}
