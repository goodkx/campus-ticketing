<?php
declare(strict_types=1);

namespace App\Core;

interface ExporterInterface
{
    public function export(string $filename, array $headers, array $rows): void;
}
