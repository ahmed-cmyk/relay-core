RelayCore — Event-Driven Webhook & Payment Relay Engine



A fault-tolerant, multi-tenant webhook ingestion and outbound delivery engine built in Laravel. Designed to ingest high-throughput payment events, guarantee idempotent processing under concurrent load, and reliably relay payloads to tenant endpoints with exponential backoff and dead-letter recovery.

Why This Exists

In distributed payment systems, networks drop, webhooks arrive out of order, and third-party providers retry requests aggressively. Blindly processing incoming HTTP requests leads to duplicate charges, race conditions, and lost events.
RelayCore acts as a resilient buffer between payment providers (e.g., Stripe, LemonSqueezy) and downstream tenant services, enforcing strict delivery and consistency guarantees.

System Architecture

Show Code
Download diagram SVG

Core Architectural Invariants

1. Strict Idempotency: An incoming event with a given (tenant_id, idempotency_key) pair is never processed more than once—enforced via Redis atomic locks (Cache::lock) at the edge and a composite UNIQUE constraint at the database layer.
2. Fast Acknowledgment (< 50ms): The ingestion endpoint validates cryptographic signatures, persists the raw immutable payload, dispatches a queued job, and returns 202 Accepted without blocking on downstream network I/O.
3. At-Least-Once Outbound Delivery: Transient 5xx or timeout responses from tenant URLs trigger automated retries with jittered exponential backoff (1m → 5m → 30m → 2h) before moving payloads to a Dead-Letter Queue (DLQ) for manual replay.

Tech Stack & Design Patterns

• Framework: Laravel 11+ (PHP 8.3+)
• Queue & Concurrency: Redis + Laravel Horizon
• Architecture: Domain-oriented structure using single-responsibility Actions, immutable DTOs, and Domain Events (zero business logic in controllers).
• Static Analysis & Testing: Pest PHP (Feature, Unit, and Architecture tests) + Larastan (Level 8).

Quick Start (60-Second Setup)


Prerequisites

• Docker & Docker Compose (or PHP 8.3+, Composer, and Redis locally)

Local Installation

bash
# 1. Clone the repository
git clone https://github.com/ahmed-cmyk/relay-core.git
cd relay-core

# 2. Run the one-command setup (copies .env, installs dependencies, runs migrations)
composer setup

# 3. Start the application, queue workers, and scheduler
php artisan serve
php artisan horizon
Use code with caution.

Simulating a Payment Webhook

You can test idempotent ingestion and retry behavior locally using the built-in artisan simulator:
bash
# Simulates 5 concurrent duplicate webhook deliveries for the same payment event
php artisan relay:simulate-webhook --tenant=acme --event=payment.succeeded --duplicates=5
Use code with caution.

Testing & Quality Gates

Every pull request is gated by GitHub Actions running Pest and Larastan:
bash
# Run Pest feature, unit, and architectural boundary tests
./vendor/bin/pest

# Run Larastan static analysis (Level 8)
./vendor/bin/phpstan analyse
Use code with caution.

Enforced Architecture Rules

Pest architecture tests automatically fail the build if:
• Controllers directly query Eloquent models instead of delegating to Actions.
• DTOs are mutable or lack strict property typing.
• dd(), dump(), or ray() debug calls remain in the codebase.

