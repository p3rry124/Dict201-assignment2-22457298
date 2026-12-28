<?php
declare(strict_types=1);
require_once 'Exporters.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = __DIR__ . "/output";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }
    $path = $folder . "/" . $basename . "." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return "output/" . $basename . "." . $e->getFileExtension();
}

$rows = [
    ["student" => "Kwame Mensah", "course" => "DCIT 201", "score" => 78.5],
    ["student" => "Ama Owusu", "course" => "DCIT 201", "score" => 91],
    ["student" => "Kofi Boateng", "course" => "DCIT 201", "score" => 64],
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-28");
$md = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-28");

echo "--- CSV ---\n" . $csv->export($rows) . "\n";
echo "--- Markdown ---\n" . $md->export($rows) . "\n";

echo "\nSaved: " . saveReport($csv, $rows, "lab_scores") . "\n";
echo "Saved: " . saveReport($md, $rows, "lab_scores") . "\n";

echo "\n--- ReportExporter cannot be instantiated ---\n";
try {
    $r = new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}
