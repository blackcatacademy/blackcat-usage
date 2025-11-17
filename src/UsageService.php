<?php
declare(strict_types=1);

namespace BlackCat\Usage;

use BlackCat\Usage\Aggregation\UsageAggregator;
use BlackCat\Usage\Config\UsageConfig;
use BlackCat\Usage\Exporter\UsageExporter;
use BlackCat\Usage\Storage\EventStore;
use BlackCat\Usage\Telemetry\UsageMetrics;

final class UsageService
{
    private Ingestor $ingestor;
    private EventStore $store;
    private UsageAggregator $aggregator;
    private UsageExporter $exporter;

    public function __construct(
        private readonly UsageConfig $config,
        private readonly UsageMetrics $metrics
    ) {
        $this->ingestor = new Ingestor($config->tenantSecret());
        $this->store = new EventStore($config->storagePath());
        $this->aggregator = new UsageAggregator($this->store);
        $this->exporter = new UsageExporter($this->store, $this->aggregator);
    }

    public static function boot(UsageConfig $config): self
    {
        return new self($config, new UsageMetrics($config->telemetryFile()));
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,mixed> normalized event
     */
    public function ingest(array $payload): array
    {
        $event = $this->ingestor->normalize($payload);
        $this->store->append($event);
        $this->metrics->increment('usage_events_total');
        $component = $event['component_id'] ?? 'unknown';
        $this->metrics->increment('usage_component_' . $component . '_total');
        return $event;
    }

    public function aggregator(): UsageAggregator
    {
        return $this->aggregator;
    }

    public function exporter(): UsageExporter
    {
        return $this->exporter;
    }
}
