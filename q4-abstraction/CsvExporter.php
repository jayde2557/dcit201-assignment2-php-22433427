<?php
// Jayden Baidoo, 22433427, Q4 (Abstraction)

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

final class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static function (mixed $value): string {
                $value = (string) $value;
                return str_contains($value, ',') || str_contains($value, '"')
                    ? '"' . str_replace('"', '""', $value) . '"'
                    : $value;
            },
            array_values($row)
        );

        return implode(',', $values);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
