<?php
// Name: Kojo Adofo Boateng | Student ID: 22456069| Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

$rows = [
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['Student ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '10000003', 'Name' => 'Esi Owusu', 'Score' => 64],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    $path = saveReport($exporter, $rows, 'lab-scores');
    echo 'Saved: output/' . basename($path) . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', '2026-12-28');
} catch (Error $e) {
    echo 'Blocked: ' . $e->getMessage() . PHP_EOL;
}
