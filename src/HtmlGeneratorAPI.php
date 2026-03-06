<?php

namespace Yebto\HtmlGeneratorAPI;

use Yebto\ApiClient\YebtoClient;

class HtmlGeneratorAPI extends YebtoClient
{
    protected function module(): string
    {
        return 'html-generator';
    }

    protected function defaults(): array
    {
        return [
            'base_url' => 'https://api.yeb.to/v1',
            'key'      => null,
            'curl'     => [
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERAGENT      => 'yebto-html-generator-api-php',
            ],
        ];
    }

    /**
     * Generate an HTML block from a prompt
     */
    public function block(string $prompt, array $extra = []): array
    {
        return $this->post('block', array_merge(compact('prompt'), $extra));
    }

    /**
     * Generate a full HTML document from a prompt
     */
    public function document(string $prompt, array $extra = []): array
    {
        return $this->post('document', array_merge(compact('prompt'), $extra));
    }
}
