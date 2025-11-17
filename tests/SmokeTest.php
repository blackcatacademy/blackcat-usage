<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use BlackCat\Usage\Config\UsageConfig;
use BlackCat\Usage\UsageService;

$config = UsageConfig::fromArray([
    'storage_path' => sys_get_temp_dir() . '/usage-' . bin2hex(random_bytes(4)) . '.ndjson',
    'tenant_secret' => 'test-secret',
]);
$service = UsageService::boot($config);

$event = $service->ingest([
    'component_id' => 'identity-consent-card',
    'tenant_id' => 'acme',
    'count' => 3,
]);
assert(isset($event['tenant_hash']));

$history = iterator_to_array($service->aggregator()->revenueSnapshot());
assert(count($history) >= 1);

echo "Usage smoke test ok\n";
