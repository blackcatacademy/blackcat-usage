<?php
declare(strict_types=1);

namespace BlackCat\Usage\Exporter;

use BlackCat\Usage\Aggregation\UsageAggregator;
use BlackCat\Usage\Storage\EventStore;

final class UsageExporter
{
    public function __construct(
        private readonly EventStore $store,
        private readonly UsageAggregator $aggregator
    ) {}

    public function exportEvents(string $format = 'ndjson'): string
    {
        return match ($format) {
            'json' => $this->exportJson(),
            'ndjson' => $this->exportNdjson(),
            default => throw new \InvalidArgumentException("Unsupported format {$format}")
        };
    }

    public function exportRevenueSnapshot(): string
    {
        $snapshot = $this->aggregator->revenueSnapshot();
        return json_encode($snapshot, JSON_PRETTY_PRINT) ?: '[]';
    }

    private function exportJson(): string
    {
        $events = iterator_to_array($this->store->stream());
        return json_encode($events, JSON_PRETTY_PRINT) ?: '[]';
    }

    private function exportNdjson(): string
    {
        $lines = [];
        foreach ($this->store->stream() as $event) {
            $lines[] = json_encode($event, JSON_UNESCAPED_SLASHES);
        }
        return implode(PHP_EOL, $lines);
    }
}
