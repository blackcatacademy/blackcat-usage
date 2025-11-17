# Usage Telemetry – Roadmap

## Stage 1 – Event schema
- Define anonymized payload (component_id, tenant_hash, frequency).

## Stage 2 – Aggregation pipeline
- Batch jobs storing stats in analytics store. ✅ `UsageService` + `UsageAggregator` + CLI feed pro snapshot.

## Stage 3 – Revenue API
- Provide usage metrics to marketplace payout engine.

## Stage 4 – Cross-Ecosystem Automation
- Wire blackcat-usage services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed in ECOSYSTEM.md.
- Publish metrics/controls so observability, security, and governance repos can reason about blackcat-usage automatically.

## Stage 5 – Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-usage stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.

