<?php
// Jayden Baidoo, 22433427, Q4 (Abstraction)
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . DIRECTORY_SEPARATOR . 'output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $path = $outputDirectory . DIRECTORY_SEPARATOR
        . $basename . '.' . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}

$rows = [
    ['Name' => 'Ama', 'Score' => 82],
    ['Name' => 'Kojo', 'Score' => 75],
    ['Name' => 'Abena', 'Score' => 91],
];

$csv = new CsvExporter('Student Scores', '2026-12-28');
$markdown = new MarkdownExporter('Student Scores', '2026-12-28');

echo $csv->export($rows), PHP_EOL, PHP_EOL;
echo $markdown->export($rows), PHP_EOL, PHP_EOL;

echo 'Saved CSV: ', saveReport($csv, $rows, 'student-scores'), PHP_EOL;
echo 'Saved Markdown: ', saveReport($markdown, $rows, 'student-scores'), PHP_EOL;

try {
    new ReportExporter('Student Scores', '2026-12-28');
} catch (Error $error) {
    echo 'ReportExporter cannot be instantiated: ', $error->getMessage(), PHP_EOL;
}
