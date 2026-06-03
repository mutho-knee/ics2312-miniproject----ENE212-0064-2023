<?php

declare(strict_types=1);

namespace App;

use BadMethodCallException;

class FileHandler
{
    /**
     * Write a complete CSV file using the supplied associative record as the first row.
     *
     * The implementation should create or overwrite the target file, write a header row
     * based on the keys of the provided associative array, and then write the record values
     * in the same order as the header. Students should validate that the record is not empty
     * and handle file-open or file-write failures safely.
     *
     * @param string $filePath Absolute or relative path to the CSV file to create.
     * @param array<string, scalar|null> $record Associative student record to write.
     *
     * @return bool True when the write succeeds, otherwise false or an exception depending on the chosen design.
     */
    public function writeRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            return false;
        }

        $dir = dirname($filePath);
        if ($dir !== '' && !is_dir($dir)) {
            if (!@mkdir($dir, 0777, true) && !is_dir($dir)) {
                return false;
            }
        }

        $handle = @fopen($filePath, 'w');
        if ($handle === false) {
            return false;
        }

        $headers = array_keys($record);
        if (fputcsv($handle, $headers) === false) {
            fclose($handle);
            return false;
        }

        $values = array_map(static function ($v) {
            if ($v === null) {
                return '';
            }

            return (string)$v;
        }, array_values($record));

        if (fputcsv($handle, $values) === false) {
            fclose($handle);
            return false;
        }

        fclose($handle);
        return true;
    }

    /**
     * Read every row from a CSV file and return an array of associative arrays.
     *
     * The implementation should open the file, read the first row as column headers,
     * then map every subsequent row into an associative array using those headers.
     * If the file does not exist, the method should handle the case gracefully in the
     * way defined by the project requirements and tests.
     *
     * @param string $filePath Absolute or relative path to the CSV file to read.
     *
     * @return array<int, array<string, string>> All records as associative arrays.
     */
    public function readAllRecords(string $filePath): array
    {
        if (!is_file($filePath) || filesize($filePath) === 0) {
            return [];
        }

        $handle = @fopen($filePath, 'r');
        if ($handle === false) {
            return [];
        }

        $headers = fgetcsv($handle);
        if ($headers === false) {
            fclose($handle);
            return [];
        }

        $records = [];
        while (($row = fgetcsv($handle)) !== false) {
            // Ensure row has same number of columns as headers
            if (count($row) < count($headers)) {
                $row = array_pad($row, count($headers), '');
            }

            $records[] = array_combine($headers, $row) ?: [];
        }

        fclose($handle);
        return $records;
    }

    /**
     * Append one associative record to an existing CSV file, creating headers if needed.
     *
     * The implementation should append a new row without destroying existing data.
     * If the file is empty or missing, it should create the file and write the header
     * row before appending the data row. The header order must match the array key order.
     *
     * @param string $filePath Absolute or relative path to the CSV file to append to.
     * @param array<string, scalar|null> $record Associative student record to append.
     *
     * @return bool True when the append succeeds, otherwise false or an exception depending on the chosen design.
     */
    public function appendRecord(string $filePath, array $record): bool
    {
        if (empty($record)) {
            return false;
        }

        $exists = is_file($filePath);
        $isEmpty = !$exists || filesize($filePath) === 0;

        $dir = dirname($filePath);
        if ($dir !== '' && !is_dir($dir)) {
            if (!@mkdir($dir, 0777, true) && !is_dir($dir)) {
                return false;
            }
        }

        $handle = @fopen($filePath, 'a');
        if ($handle === false) {
            return false;
        }

        $headers = array_keys($record);
        if ($isEmpty) {
            if (fputcsv($handle, $headers) === false) {
                fclose($handle);
                return false;
            }
        } else {
            // If file exists and not empty, we should ensure header alignment.
            // Read the first line to get existing headers.
            $existingHandle = @fopen($filePath, 'r');
            if ($existingHandle !== false) {
                $existingHeaders = fgetcsv($existingHandle);
                fclose($existingHandle);
                if (is_array($existingHeaders) && $existingHeaders !== $headers) {
                    // Preserve existing header order by using existing headers to order values
                    $ordered = [];
                    foreach ($existingHeaders as $h) {
                        $ordered[] = array_key_exists($h, $record) ? (string)$record[$h] : '';
                    }
                    if (fputcsv($handle, $ordered) === false) {
                        fclose($handle);
                        return false;
                    }
                    fclose($handle);
                    return true;
                }
            }
        }

        $values = array_map(static function ($v) {
            if ($v === null) {
                return '';
            }

            return (string)$v;
        }, array_values($record));

        $result = fputcsv($handle, $values) !== false;
        fclose($handle);
        return $result;
    }
}
