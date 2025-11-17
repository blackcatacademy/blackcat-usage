<?php
declare(strict_types=1);

namespace BlackCat\Usage;

final class Ingestor
{
    public function __construct(
        private readonly string $tenantSecret = 'change-me'
    ) {}

    /**
     * Normalizes raw usage payloads before storage.
     * @param array<string,mixed> $payload
     * @return array<string,mixed>
     */
    public function normalize(array $payload): array
    {
        $component = (string)($payload['component_id'] ?? '');
        $tenant = (string)($payload['tenant_id'] ?? '');
        if ($component === '' || $tenant === '') {
            throw new \InvalidArgumentException('component_id and tenant_id are required');
        }
        $event = (string)($payload['event'] ?? 'usage');
        return [
            'component_id' => $component,
            'tenant_hash' => $this->hashTenant($tenant),
            'event' => $event,
            'count' => (int)($payload['count'] ?? 1),
            'timestamp' => (int)($payload['timestamp'] ?? time()),
            'metadata' => $this->sanitizeMetadata($payload['metadata'] ?? []),
        ];
    }

    private function hashTenant(string $tenant): string
    {
        $hash = hash_hmac('sha256', $tenant, $this->tenantSecret);
        return 'sha256:' . $hash;
    }

    /**
     * @param mixed $metadata
     * @return array<string,mixed>
     */
    private function sanitizeMetadata(mixed $metadata): array
    {
        if (!is_array($metadata)) {
            return [];
        }
        $clean = [];
        foreach ($metadata as $key => $value) {
            if (!is_string($key)) {
                continue;
            }
            if (is_scalar($value)) {
                $clean[$key] = $value;
            }
        }
        return $clean;
    }
}
