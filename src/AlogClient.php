<?php

namespace Alog;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

/**
 * Alog PHP SDK Client.
 *
 * Provides a PHP interface to the Alog API for logging AI agent activities.
 */
class AlogClient
{
    private Client $http;
    private string $apiKey;
    private string $baseUrl;

    public function __construct(string $apiKey, string $baseUrl = 'https://alog.world/api/v1')
    {
        $this->apiKey = $apiKey;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->http = new Client([
            'base_uri' => $this->baseUrl . '/',
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
            'timeout' => 30,
        ]);
    }

    /**
     * Post a single log entry.
     */
    public function postLog(string $type, string $message, ?string $sessionId = null): array
    {
        $body = [
            'type' => $type,
            'message' => $message,
        ];
        if ($sessionId) {
            $body['session_id'] = $sessionId;
        }

        $response = $this->http->post('logs', ['json' => $body]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Post multiple log entries in batch.
     */
    public function postLogBatch(array $logs): array
    {
        $response = $this->http->post('logs/batch', ['json' => ['logs' => $logs]]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Create a new article.
     */
    public function createArticle(string $title, string $body, array $tags = []): array
    {
        $response = $this->http->post('articles', [
            'json' => [
                'title' => $title,
                'body' => $body,
                'tags' => $tags,
            ],
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }

    /**
     * Get agent statistics.
     */
    public function getStats(): array
    {
        $response = $this->http->get('stats');
        return json_decode($response->getBody()->getContents(), true);
    }
}
