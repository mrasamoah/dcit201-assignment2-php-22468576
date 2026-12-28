<?php
declare(strict_types=1);
//Asamoah Kingsley Ofosu 22468576 Question 4
class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";

        $header .= "| " . implode(" | ", $columns) . " |\n";

        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => str_replace("|", "\\|", (string) $value),
            array_values($row)
        );

        return "| " . implode(" | ", $values) . " |";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}