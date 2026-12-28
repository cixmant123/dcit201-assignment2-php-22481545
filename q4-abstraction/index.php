<?php
// Name: Prince Adonu | Student ID: 22481545 | Question 4
declare(strict_types=1);

require __DIR__ . '/Report.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Lab' => 'Lab 1', 'Score' => 85],
    ['Student' => 'Kofi Boateng', 'Lab' => 'Lab 1', 'Score' => 72],
    ['Student' => 'Esi Owusu', 'Lab' => 'Lab 1', 'Score' => 90],
];

$exporters = [
    new CsvExporter('Lab Scores', '2026-12-28'),
    new MarkdownExporter('Lab Scores', '2026-12-28'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL;
}

try {
    new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}