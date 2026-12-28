<?php
// Jayden Baidoo, 22433427, Q4 (Abstraction)

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

final class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return '# ' . $this->title . PHP_EOL . PHP_EOL
            . $header . PHP_EOL . $separator;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn (mixed $value): string => str_replace(
                '|',
                '\\|',
                (string) $value
            ),
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
