# Usage API / Integration

| Endpoint / Flow | Popis | Spotřebitel |
| --- | --- | --- |
| `UsageService::ingest()` | přijme raw payload (component_id, tenant_id, event, metadata) a vrátí normalizovanou událost | `blackcat-marketplace`, `blackcat-frontend` |
| `UsageAggregator::revenueSnapshot()` | spočítá tenants/events pro jednotlivé komponenty | `blackcat-payout`, `blackcat-commerce` |
| `UsageExporter::exportEvents('ndjson')` | generuje feed pro dlouhodobý storage / analytics | `blackcat-analytics` |
| `UsageExporter::exportRevenueSnapshot()` | JSON pro payout pipeline | `blackcat-payout` |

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
- NDJSON soubor (`data/usage.ndjson`) slouží jako staging. Lze snadno připojit na S3/GCS (stačí přemapovat `USAGE_STORAGE` na FIFO nebo mounted path).
- Batch export `usage export revenue` se spouští CRONem (např. `blackcat-scheduler`) a posílá snapshot do `blackcat-payout`.
