<?php
declare(strict_types=1);


require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');
        return "# $this->title\n\n" . $this->formatRow($columns) . "\n" . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];
        foreach ($row as $value) {
            $cells[] = str_replace(['|', "\r\n", "\n", "\r"], ['\|', '<br>', '<br>', '<br>'], (string) $value);
        }
        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        // A blank line ends the Markdown table.
        return "\n" . parent::formatFooter($count);
    }
}
