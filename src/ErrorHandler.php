<?php

declare(strict_types=1);

namespace App;

class ErrorHandler
{
    /**
     * Read and return the contents of a file while handling missing or unreadable files safely.
     *
     * The implementation should check whether the file exists and is readable, then return
     * its contents as a string. If the file is missing or cannot be read, the method should
     * throw an appropriate exception with a clear message.
     *
     * @param string $filePath Absolute or relative path to the file to read.
     *
     * @return string File contents.
     */
    public function safeReadFile(string $filePath): string
    {
        if (!is_file($filePath)) {
            throw new \RuntimeException(sprintf('File not found: %s', $filePath));
        }

        if (!is_readable($filePath)) {
            throw new \RuntimeException(sprintf('File not readable: %s', $filePath));
        }

        $contents = @file_get_contents($filePath);
        if ($contents === false) {
            throw new \RuntimeException(sprintf('Failed to read file: %s', $filePath));
        }

        return $contents;
    }

    /**
     * Write text content to a file while reporting unwritable destinations safely.
     *
     * The implementation should create or overwrite the target file and return the number
     * of bytes written. If the destination path cannot be written, the method should throw
     * an appropriate exception with a clear message.
     *
     * @param string $filePath Absolute or relative path to the file to write.
     * @param string $content Content to be written to the file.
     *
     * @return int Number of bytes written.
     */
    public function safeWriteFile(string $filePath, string $content): int
    {
        $dir = dirname($filePath);
        if (!is_dir($dir)) {
            if (!@mkdir($dir, 0777, true) && !is_dir($dir)) {
                throw new \RuntimeException(sprintf('Failed to create directory: %s', $dir));
            }
        }

        $bytes = @file_put_contents($filePath, $content, LOCK_EX);
        if ($bytes === false) {
            throw new \RuntimeException(sprintf('Failed to write to file: %s', $filePath));
        }

        return (int) $bytes;
    }

    /**
     * Divide two numbers safely and reject division by zero.
     *
     * The implementation should return the division result as a float. If the divisor is
     * zero, the method should throw an appropriate exception rather than allowing unsafe
     * behavior to continue.
     *
     * @param int|float $dividend Number being divided.
     * @param int|float $divisor Number to divide by.
     *
     * @return float Result of the division.
     */
    public function safeDivide(int|float $dividend, int|float $divisor): float
    {
        if ($divisor == 0) {
            throw new \RuntimeException('Division by zero');
        }

        return (float) ($dividend / $divisor);
    }
}
