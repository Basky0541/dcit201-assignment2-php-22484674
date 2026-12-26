<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 4: Abstraction
*/

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

$rows = [
    ["StudentID" => "22484674", "Course" => "DCIT 201", "Score" => 85],
    ["StudentID" => "22484675", "Course" => "DCIT 203", "Score" => 78],
    ["StudentID" => "22484676", "Course" => "DCIT 205", "Score" => 90]
];
function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . '/' . $basename . '.' . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return $path;
}
echo "=== REPORT EXPORT TEST ===\n";

$csv = new CsvExporter(
    "Student Lab Scores",
    "2026-12-26"
);

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    "2026-12-26"
);

echo "\n=== CSV REPORT ===\n";
echo $csv->export($rows) . "\n";

echo "\n=== MARKDOWN REPORT ===\n";
echo $markdown->export($rows) . "\n";

echo "\n=== SAVED FILES ===\n";

echo saveReport($csv, $rows, "student_scores") . "\n";
echo saveReport($markdown, $rows, "student_scores") . "\n";
echo "\n=== ABSTRACT CLASS TEST ===\n";

try {
    $report = new ReportExporter(
        "Student Lab Scores",
        "2026-12-26"
    );
} catch (Error $e) {
    echo "Abstract Class Rejected: " . $e->getMessage() . "\n";
}