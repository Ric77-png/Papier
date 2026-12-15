<?php

declare(strict_types=1);

namespace App\Utils;

/** Helpers for safe, shareable GET-based list controls. */
final class ListQuery
{
    /** @param array<string, mixed> $query */
    public static function text(array $query, string $key, int $maxLength = 100): string
    {
        $value = $query[$key] ?? '';
        if (!is_string($value) && !is_numeric($value)) {
            return '';
        }

        return substr(trim((string) $value), 0, $maxLength);
    }

    public static function date(string $value): string
    {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return '';
        }

        [$year, $month, $day] = array_map('intval', explode('-', $value));

        return checkdate($month, $day, $year) ? $value : '';
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, string> $allowedColumns Maps public sort keys to fixed SQL expressions.
     * @return array{0: string, 1: string, 2: string}
     */
    public static function sort(
        array $query,
        array $allowedColumns,
        string $default,
        string $defaultDirection = 'asc'
    ): array
    {
        $key = self::text($query, 'sort', 40);
        if (!isset($allowedColumns[$key])) {
            $key = $default;
        }

        $requestedDirection = strtolower(self::text($query, 'direction', 5));
        $direction = in_array($requestedDirection, ['asc', 'desc'], true)
            ? $requestedDirection
            : $defaultDirection;
        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'asc';
        }

        return [$key, $direction, $allowedColumns[$key] . ' ' . strtoupper($direction)];
    }

    /** @param array<string, mixed> $params */
    public static function url(string $path, array $params): string
    {
        $params = array_filter(
            $params,
            static fn ($value): bool => $value !== null && $value !== ''
        );
        $query = http_build_query($params);

        return $path . ($query === '' ? '' : '?' . $query);
    }

    /**
     * @param array<string, mixed> $queryParams
     * @param array<string, string> $columns
     * @return array<string, string>
     */
    public static function sortLinks(
        string $path,
        array $queryParams,
        array $columns,
        string $currentSort,
        string $direction
    ): array {
        $links = [];
        foreach ($columns as $key => $_label) {
            $nextDirection = $currentSort === $key && $direction === 'asc' ? 'desc' : 'asc';
            $links[$key] = self::url($path, array_merge($queryParams, [
                'sort' => $key,
                'direction' => $nextDirection,
                'page' => null,
            ]));
        }

        return $links;
    }
}
