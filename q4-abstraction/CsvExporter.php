<?php
declare(strict_types=1);

/*
Name: Basky Somaila
Student ID: 22484674
Question 4: Abstraction
*/

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row) . "\n";
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}