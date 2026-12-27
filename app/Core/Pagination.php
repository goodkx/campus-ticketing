<?php
declare(strict_types=1);

namespace App\Core;

class Pagination
{
    public static function make(int $total, int $perPage, int $current): array
    {
        $perPage = max(1, $perPage);
        $pages = max(1, (int) ceil($total / $perPage));
        $current = min(max(1, $current), $pages);
        $offset = ($current - 1) * $perPage;
        $start = max(1, $current - 2);
        $end = min($pages, $current + 2);
        $numbers = range($start, $end);
        return [
            'total' => $total,
            'per_page' => $perPage,
            'current' => $current,
            'pages' => $pages,
            'offset' => $offset,
            'has_prev' => $current > 1,
            'has_next' => $current < $pages,
            'numbers' => $numbers,
        ];
    }
}
