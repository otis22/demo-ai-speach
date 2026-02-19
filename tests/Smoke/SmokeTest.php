<?php

declare(strict_types=1);

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use PHPUnit\Framework\TestCase;

final class SmokeTest extends TestCase
{
    private string $baseUrl;
    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();
        $this->baseUrl = rtrim(getenv('BASE_URL') ?: 'http://localhost:8080', '/');
        $this->client = new Client([
            'base_uri' => $this->baseUrl . '/',
            'http_errors' => false,
            'allow_redirects' => false,
            'connect_timeout' => 5,
            'timeout' => 10,
        ]);
    }

    /**
     * @dataProvider pageUrlProvider
     */
    public function testPageReturnsExpectedStatus(string $path, array $allowedStatuses): void
    {
        try {
            $response = $this->client->request('GET', $path);
        } catch (GuzzleException $e) {
            $this->fail('Request failed: ' . $e->getMessage());
        }
        $status = $response->getStatusCode();
        $this->assertContains(
            $status,
            $allowedStatuses,
            sprintf('Page %s returned status %d, expected one of: %s', $path, $status, implode(', ', $allowedStatuses))
        );
    }

    /** @return array<int, array{0: string, 1: array<int>}> */
    public static function pageUrlProvider(): array
    {
        return [
            'index' => ['index.php', [200]],
            'register' => ['register.php', [200]],
            'login' => ['login.php', [200]],
            'post_1' => ['post.php?id=1', [200]],
            'search' => ['search.php', [200]],
            'create_post' => ['create_post.php', [200, 302]],
            'logout' => ['logout.php', [302]],
        ];
    }
}
