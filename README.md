# BlackCat Usage & Telemetry

Anonymized usage telemetry for BlackCat modules (frontend addons, marketplace items) with aggregation for revenue sharing. Designed to integrate with `blackcat-observability`, `blackcat-analytics`, and `blackcat-marketplace`.

## Stage 1 – Foundation ✅

- **Config** – `config/example.usage.php` supports `${env:}` / `${file:}` and profiles via `blackcat-config` (storage path, tenant hashing secret, Prometheus output).
- **Storage** – append-only NDJSON event store (`data/usage.ndjson` by default).
- **Aggregation** – `UsageAggregator` computes per-component totals (tenants/events/avg) for payout/revenue engines.
- **Export** – `UsageExporter` exports raw events (`json`, `ndjson`) or revenue snapshot (`revenue`).
- **Telemetry** – `UsageMetrics` writes counters to `var/metrics.prom`.
- **Testing** – `tests/SmokeTest.php` validates ingest + aggregation.

## How it works
1. `UsageService::ingest()` normalizes payload (hashes tenant id, sanitizes metadata).
2. The normalized event is appended to NDJSON (`data/usage.ndjson`) via `Storage\EventStore`.
3. `UsageAggregator` computes rollups (tenants, events, avg per tenant) per component.
4. `UsageExporter` can export raw events (`json`, `ndjson`) or the revenue snapshot.

```bash
# Optional: point at a specific config file
export BLACKCAT_USAGE_CONFIG=blackcat-usage/config/example.usage.php

# CLI lives in blackcat-cli (this repo ships only the manifest blackcat-cli.json)
php blackcat-cli/bin/blackcat usage ingest '{"component_id":"identity-consent-card","tenant_id":"acme","count":5}'

# revenue snapshot (for payout engine)
php blackcat-cli/bin/blackcat usage aggregate

# export snapshot for blackcat-payout
php blackcat-cli/bin/blackcat usage export revenue > snapshot.json

# coverage summary (contexts/events)
php blackcat-cli/bin/blackcat usage coverage --table --top=20
```
