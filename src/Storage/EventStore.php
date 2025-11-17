<?php
declare(strict_types=1);

namespace BlackCat\Usage\Storage;

/**
 * Simple append-only NDJSON store for normalized events.
 */
final class EventStore
{
    public function __construct(
        private readonly string $filePath
    ) {}

    /**
     * @param array<string,mixed> $event
     */
    public function append(array $event): void
    {
        $line = json_encode($event, JSON_UNESCAPED_SLASHES) . PHP_EOL;
        $result = @file_put_contents($this->filePath, $line, FILE_APPEND | LOCK_EX);
        if ($result === false) {
            throw new \RuntimeException("Unable to write usage event to {$this->filePath}");
        }
    }

    /**
     * @return \Generator<int, array<string,mixed>>
     */
    public function stream(): \Generator
    {
        if (!is_file($this->filePath)) {
            return;
        }

        $handle = fopen($this->filePath, 'rb');
        if ($handle === false) {
            throw new \RuntimeException("Unable to open {$this->filePath}");
        }

        try {
            while (($line = fgets($handle)) !== false) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $decoded = json_decode($line, true);
                if (is_array($decoded)) {
                    yield $decoded;
                }
            }
        } finally {
            fclose($handle);
        }
    }

    public function path(): string
    {
        return $this->filePath;
    }
}
