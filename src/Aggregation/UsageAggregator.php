<?php
declare(strict_types=1);

namespace BlackCat\Usage\Aggregation;

use BlackCat\Usage\Storage\EventStore;

final class UsageAggregator
{
    public function __construct(
        private readonly EventStore $store
    ) {}

    /**
     * Summaries per component (total events & tenants).
     *
     * @return array<string, array{events:int, tenants:int}>
     */
    public function summarizeByComponent(): array
    {
        $summary = [];
        $tenantTracker = [];

        foreach ($this->store->stream() as $event) {
            $component = (string)($event['component_id'] ?? 'unknown');
            $count = (int)($event['count'] ?? 1);
            $tenant = (string)($event['tenant_hash'] ?? '');

            if (!isset($summary[$component])) {
                $summary[$component] = ['events' => 0, 'tenants' => 0];
                $tenantTracker[$component] = [];
            }

            $summary[$component]['events'] += $count;
            if ($tenant !== '' && !isset($tenantTracker[$component][$tenant])) {
                $tenantTracker[$component][$tenant] = true;
                $summary[$component]['tenants']++;
            }
        }

        return $summary;
    }

    /**
     * Revenue snapshot groups components and average events per tenant.
     *
     * @return array<int, array<string,mixed>>
     */
    public function revenueSnapshot(): array
    {
        $summary = $this->summarizeByComponent();
        $snapshot = [];

        foreach ($summary as $component => $data) {
            $events = $data['events'];
            $tenants = max(1, $data['tenants']);
            $snapshot[] = [
                'component_id' => $component,
                'events' => $events,
                'tenants' => $data['tenants'],
                'avg_per_tenant' => round($events / $tenants, 2),
            ];
        }

        usort(
            $snapshot,
            static fn (array $a, array $b): int => $b['events'] <=> $a['events']
        );

        return $snapshot;
    }
}
