<?php
declare(strict_types=1);


require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        // fputcsv quotes fields that contain spaces, commas or double quotes.
        $stream = fopen('php://temp', 'w+');
        fputcsv($stream, $row, ',', '"', '');
        rewind($stream);
        $line = stream_get_contents($stream);
        fclose($stream);
        return rtrim($line, "\r\n");
    }
}
