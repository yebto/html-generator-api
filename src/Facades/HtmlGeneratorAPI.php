<?php

namespace Yebto\HtmlGeneratorAPI\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array block(string $prompt, array $extra = [])
 * @method static array document(string $prompt, array $extra = [])
 */
class HtmlGeneratorAPI extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return 'yebto-html-generator';
    }
}
