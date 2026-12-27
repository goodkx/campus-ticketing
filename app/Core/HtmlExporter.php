<?php
declare(strict_types=1);

namespace App\Core;

class HtmlExporter implements ExporterInterface
{
    public function export(string $filename, array $headers, array $rows): void
    {
        header('Content-Type: text/html; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '.html"');
        echo '<!doctype html><html lang="zh-CN"><head><meta charset="utf-8"><title>' . e($filename) . '</title>';
        echo '<style>body{font-family:"Microsoft YaHei",Arial,sans-serif;padding:32px;color:#1f2937}h1{font-size:22px}table{width:100%;border-collapse:collapse;margin-top:18px}th,td{border:1px solid #dbe2ea;padding:10px;text-align:left;font-size:13px}th{background:#f1f5f9}</style>';
        echo '</head><body><h1>' . e($filename) . '</h1><p>导出时间：' . date('Y-m-d H:i:s') . '</p><table><thead><tr>';
        foreach ($headers as $header) {
            echo '<th>' . e($header) . '</th>';
        }
        echo '</tr></thead><tbody>';
        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($row as $value) {
                echo '<td>' . e($value) . '</td>';
            }
            echo '</tr>';
        }
        echo '</tbody></table></body></html>';
        exit;
    }
}
