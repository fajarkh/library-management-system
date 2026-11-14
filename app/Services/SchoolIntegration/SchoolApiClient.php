<?php

namespace App\Services\SchoolIntegration;

use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SchoolApiClient
{
    public function fetchMembers(array $query): Response
    {
        $baseUrl = rtrim((string) config('services.school.base_url'), '/');
        $token = (string) config('services.school.token');
        $timeout = (int) config('services.school.timeout', 10);
        $url = parse_url($baseUrl);

        if ($baseUrl === '' || $token === '') {
            throw new RuntimeException('School API base URL and token must be configured.');
        }

        if (
            $url === false
            || ! isset($url['scheme'], $url['host'])
            || isset($url['user'])
            || isset($url['pass'])
            || isset($url['query'])
            || isset($url['fragment'])
            || ! in_array($url['scheme'], ['http', 'https'], true)
        ) {
            throw new RuntimeException('School API base URL is invalid.');
        }

        if (
            $url['scheme'] !== 'https'
            && ! in_array($url['host'], ['localhost', '127.0.0.1', '::1'], true)
        ) {
            throw new RuntimeException('School API connections must use HTTPS except on localhost.');
        }

        if ($timeout < 1 || $timeout > 60) {
            throw new RuntimeException('School API timeout must be between 1 and 60 seconds.');
        }

        return Http::acceptJson()
            ->withToken($token)
            ->withOptions(['allow_redirects' => false])
            ->retry([200, 500, 1000])
            ->timeout($timeout)
            ->get($baseUrl.'/api/v1/integrations/library/members', $query)
            ->throw();
    }
}
