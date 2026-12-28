<?php
declare(strict_types=1);


require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . '/output';
    if (!is_dir($folder) && !mkdir($folder, 0755)) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = $folder . '/' . basename($basename) . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save the report.');
    }
    return $path;
}
