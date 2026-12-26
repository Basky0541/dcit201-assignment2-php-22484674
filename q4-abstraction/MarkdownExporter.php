<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 4: Abstraction
*/

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(" | ", $columns) . " |\n";
        $header .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |\n";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}