<?php

namespace Yebto\HtmlGeneratorAPI;

use Illuminate\Support\ServiceProvider;

class HtmlGeneratorAPIServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/yebto-html-generator.php', 'yebto-html-generator');

        $this->app->singleton('yebto-html-generator', function () {
            return new HtmlGeneratorAPI(config('yebto-html-generator'));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/yebto-html-generator.php' => config_path('yebto-html-generator.php'),
        ], 'yebto-html-generator-config');
    }
}
