<?php
declare(strict_types=1);

function icon(string $name, int $size = 18): string
{
    static $paths = [
        'ticket' => 'M4 5h16q1 0 1 1v4a2 2 0 0 0 0 4v4q0 1-1 1H4q-1 0-1-1v-4a2 2 0 0 0 0-4V6q0-1 1-1Zm11 1v2m0 3v2m0 3v2',
        'check' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-13 0 3 3 5-6',
        'search' => 'M20.8 20.8l-5.2-5.2M18 10.5a7.5 7.5 0 1 1-15 0 7.5 7.5 0 1 1 15 0Z',
        'arrow' => 'M4 12h16m-6-6 6 6-6 6',
        'next' => 'm9 5 7 7-7 7', 'prev' => 'm15 5-7 7 7 7',
        'date' => 'M5 5h14q2 0 2 2v12q0 2-2 2H5q-2 0-2-2V7q0-2 2-2ZM7 3v4m10-4v4M3 10h18M7 14h1m3 0h1m3 0h1m-9 3.5h1m3 0h1',
        'pin' => 'M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Zm-5 0a3 3 0 1 1-6 0 3 3 0 1 1 6 0Z',
        'clock' => 'M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0ZM12 7v5l3 2',
        'people' => 'M14 8a4 4 0 1 1-8 0 4 4 0 1 1 8 0ZM3 20v-1a5 5 0 0 1 5-5h4a5 5 0 0 1 5 5v1M17 5a3.5 3.5 0 0 1 0 6m1 3a5 5 0 0 1 3 5v1',
        'grid' => 'M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z',
        'study' => 'm2 9 10-5 10 5-10 5L2 9Zm4 3v5q6 4 12 0v-5m4-3v7',
        'music' => 'M9 18V5l12-2v13M9 18a3.5 3 0 1 1-7 0 3.5 3 0 1 1 7 0Zm12-2a3.5 3 0 1 1-7 0 3.5 3 0 1 1 7 0ZM9 9l12-2',
        'heart' => 'M12 21 3.6 12.5C-1 6.5 6 0 12 6c6-6 13 0.5 8.4 6.5Z',
        'bulb' => 'M9 18c0-4-4-4-4-9a7 7 0 1 1 14 0c0 5-4 5-4 9Zm1 3h4M12 18v-6l-2-2m2 2 2-2',
        'wave' => 'M2 10v4m4-8v12m4-16v20m4-15v10m4-13v16m4-11v6',
        'notice' => 'M3 9h4l12-5v15L7 14H3ZM7 9v5m-2 0 2 6h4l-2-5m13-6v5',
    ];
    return '<svg aria-hidden="true" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round"><path d="' . ($paths[$name] ?? $paths['grid']) . '"/></svg>';
}

function event_art(array $event): string
{
    if (!empty($event['poster'])) {
        return 'upload';
    }
    if (mb_strpos($event['title'], '跑') !== false) {
        return 'run';
    }
    $themes = ['学术讲座' => 'science', '志愿服务' => 'service', '创新创业' => 'workshop', '社团招新' => 'workshop'];
    return $themes[$event['category_name'] ?? ''] ?? 'live';
}

function pass_state(array $registration): string
{
    if ($registration['status'] !== 'registered') {
        return status_text($registration['status'], 'registration');
    }
    if ($registration['event_status'] !== 'published') {
        return '暂停入场';
    }
    return strtotime($registration['end_time']) > time() ? '待入场' : '已过期';
}

function event_state(array $event): string
{
    if (strtotime($event['end_time']) <= time()) {
        return '已结束';
    }
    if (strtotime($event['start_time']) <= time()) {
        return '进行中';
    }
    if (strtotime($event['registration_deadline']) < time()) {
        return '报名截止';
    }
    return (int) $event['registered_count'] >= (int) $event['capacity'] ? '名额已满' : '报名中';
}
