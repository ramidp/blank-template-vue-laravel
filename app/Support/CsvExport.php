<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Streams a query as a CSV file (UTF-8 with BOM, so Excel shows accents correctly).
 */
class CsvExport
{
    /**
     * @param  array<string, string>  $columns  column => header label
     */
    public static function download(Builder $query, array $columns, string $filename): StreamedResponse
    {
        return response()->streamDownload(function () use ($query, $columns): void {
            $out = fopen('php://output', 'w');

            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, array_values($columns));

            $query->lazyById(500)->each(function ($row) use ($out, $columns): void {
                fputcsv($out, collect(array_keys($columns))->map(function (string $column) use ($row) {
                    $value = $row->{$column};

                    return $value instanceof \DateTimeInterface ? $value->format('Y-m-d H:i') : $value;
                })->all());
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Lead source columns shared by every lead export.
     *
     * @return array<string, string>
     */
    public static function leadSourceColumns(): array
    {
        return [
            'utm_source' => 'Source',
            'utm_medium' => 'Medium',
            'utm_campaign' => 'Campaign',
            'utm_term' => 'Term',
            'utm_content' => 'Content',
            'gclid' => 'Google click ID',
            'fbclid' => 'Meta click ID',
            'referrer' => 'Referrer',
            'landing_path' => 'Landing page',
        ];
    }
}
