<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\HttpException;

class ExternalBookService
{
    private string $baseUrl = 'https://www.mann-ivanov-ferber.ru/book/search.ajax';

    public function search(string $query): array
    {
        $items = $this->fetchItems($query);
        $result = [];
        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $result[] = $this->normalizeItem($item);
        }

        return $result;
    }

    public function findByExternalId(string $externalId, ?string $query = null): ?array
    {
        $queryValue = $query ?? $externalId;
        $items = $this->fetchItems($queryValue);

        foreach ($items as $item) {
            if (!is_array($item)) {
                continue;
            }

            $id = isset($item['id']) ? (string) $item['id'] : '';
            $url = (string) ($item['url'] ?? ($item['link'] ?? ($item['href'] ?? '')));
            if ($externalId !== '' && ($id === $externalId || $url === $externalId)) {
                return $this->normalizeItem($item);
            }
        }

        return null;
    }

    private function fetchItems(string $query): array
    {
        $url = $this->baseUrl . '?q=' . urlencode($query);
        $data = $this->fetchJson($url);

        return $this->normalizeItems($data);
    }

    private function normalizeItem(array $item): array
    {
        $title = $item['title'] ?? ($item['name'] ?? null);
        $urlValue = $item['url'] ?? ($item['link'] ?? ($item['href'] ?? null));
        $externalId = $item['id'] ?? $urlValue;

        return [
            'title' => $title,
            'url' => $urlValue,
            'external_id' => $externalId,
            'uuid' => $externalId,
        ];
    }

    private function normalizeItems(array $data): array
    {
        if (isset($data['items']) && is_array($data['items'])) {
            return $data['items'];
        }

        if (isset($data['data']) && is_array($data['data'])) {
            return $data['data'];
        }

        if (isset($data['books']) && is_array($data['books'])) {
            return $data['books'];
        }

        if (array_is_list($data)) {
            foreach ($data as $section) {
                if (!is_array($section)) {
                    continue;
                }

                $sectionType = $section['sectionType'] ?? null;
                if ($sectionType === 'books' && isset($section['items']) && is_array($section['items'])) {
                    return $section['items'];
                }
            }

            return $data;
        }

        return [];
    }

    private function fetchJson(string $url): array
    {
        $response = null;

        if (function_exists('curl_init')) {
            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 10);
            $response = curl_exec($ch);
            curl_close($ch);
        } else {
            $response = @file_get_contents($url);
        }

        if ($response === false || $response === null) {
            throw new HttpException(502, 'External API request failed');
        }

        $decoded = json_decode($response, true);
        if (!is_array($decoded)) {
            throw new HttpException(502, 'External API response invalid');
        }

        return $decoded;
    }
}
