<?php
declare(strict_types=1);


require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['Student' => 'Ama', 'Lab1' => 82, 'Lab2' => 91],
    ['Student' => 'Kojo', 'Lab1' => 74, 'Lab2' => 79],
    ['Student' => 'Esi', 'Lab1' => 93, 'Lab2' => 88],
];
$title = 'DCIT 201 Lab Scores';
$date = '2026-12-27';
$exporters = [new CsvExporter($title, $date), new MarkdownExporter($title, $date)];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    $path = saveReport($exporter, $rows, 'lab_scores');
    echo 'Saved to output/', basename($path), PHP_EOL, PHP_EOL;
}
