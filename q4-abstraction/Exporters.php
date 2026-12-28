<?php
declare(strict_types=1);
require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row);
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}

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
        return "| " . implode(" | ", $row) . " |";
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . "*";
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}
