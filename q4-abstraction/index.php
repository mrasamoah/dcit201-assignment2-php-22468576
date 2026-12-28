<?php
declare(strict_types=1);
//Asamoah Kingsley Ofosu 22468576 Question 4
require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';


function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $folder = __DIR__ . '/output';

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $filePath = $folder . '/' . $basename . '.' . $e->getFileExtension();

    $result = file_put_contents($filePath, $e->export($rows));

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}


// Student scores
$rows = [
    [
        "Student" => "Kingsley",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student" => "Edwin",
        "Course" => "DCIT 201",
        "Score" => 78
    ],
    [
        "Student" => "Michael",
        "Course" => "DCIT 201",
        "Score" => 92
    ]
];


// Create exporters
$csv = new CsvExporter("Student Lab Scores", "2026-12-28");

$markdown = new MarkdownExporter(
    "Student Lab Scores",
    "2026-12-28"
);


// CSV export
echo "CSV REPORT\n\n";

echo $csv->export($rows);

echo "\n\n";


// Markdown export
echo "MARKDOWN REPORT\n\n";

echo $markdown->export($rows);

echo "\n\n";


// Save both reports
echo "SAVED FILES\n";

echo saveReport($csv, $rows, "student-scores");

echo "\n";

echo saveReport($markdown, $rows, "student-scores");

echo "\n\n";


// Abstract class test
echo "ABSTRACT CLASS TEST\n";

try {

    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );

} catch (Error $e) {

    echo "Cannot instantiate ReportExporter: "
        . $e->getMessage();

}

echo "\n";