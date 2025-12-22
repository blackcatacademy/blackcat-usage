# Usage API / Integration

| Flow | Description | Consumer |
| --- | --- | --- |
| `UsageService::ingest()` | Accepts a raw payload (`component_id`, `tenant_id`, event/meta) and returns a normalized event (tenant hashed). | `blackcat-marketplace`, `blackcat-frontend` |
| `UsageAggregator::revenueSnapshot()` | Computes tenants/events rollups per component. | `blackcat-payout`, `blackcat-commerce` |
| `UsageExporter::exportEvents('ndjson')` | Generates a raw feed for long-term storage / analytics. | `blackcat-analytics` |
| `UsageExporter::exportRevenueSnapshot()` | JSON snapshot for payout pipeline. | `blackcat-payout` |

### Event payload (normalized)
```json
{
  "component_id": "identity-consent-card",
  "tenant_hash": "sha256:...",
  "event": "render",
  "count": 3,
  "timestamp": 1700000000,
  "metadata": {
    "runtime": "nextjs",
    "version": "1.2.0"
  }
}
```

### Storage
- NDJSON file (`data/usage.ndjson`) is a staging/log-structured store. You can mount it to persistent storage or replace the backend later.
- Batch export (`blackcat usage export revenue`) can be run from cron (e.g. `blackcat-scheduler`) and delivered to `blackcat-payout`.
