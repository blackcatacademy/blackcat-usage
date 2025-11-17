<?php

declare(strict_types=1);

return [
    'config_profile' => [
        'file' => dirname(__DIR__) . '/../blackcat-config/config/profiles.php',
        'environment' => 'development',
    ],
    'storage_path' => __DIR__ . '/../data/usage.ndjson',
    'tenant_secret' => '${env:USAGE_TENANT_SECRET}',
    'telemetry' => [
        'prometheus_file' => __DIR__ . '/../var/metrics.prom',
    ],
];
