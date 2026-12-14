# XC_VM Organizer integration

OrangeXCVM is a destination adapter, not the playlist preparation engine. The Organizer owns import, normalization, validation, EPG matching, deduplication and publication manifests.

## Existing API findings

Inspected `src/Public/Controllers/Api/AdminApiController.php` and `AdminAPIWrapper.php`. Existing actions include `get_streams`, `get_categories`, `create_category`, `edit_category`, `create_stream`, `edit_stream` and `delete_stream`. The API authenticates an `api_key`, checks token action scope and user-group permissions, and audits non-read actions. `createStream` delegates to `StreamService::process`; `editStream` preserves selected engine-specific fields.

## Why a dedicated integration API is required

Calling `create_stream` for every imported row is not safe for repeated publication: the existing API does not expose a stable Organizer source identity mapping. Matching only by name or URL is ambiguous, and deleting streams absent from a later source list could remove intentionally retained channels.

## Required implementation

1. Add integration token scope limited to catalog read/write. Do not grant customer, line, server, SQL, or engine-control actions.
2. Add mapping storage with unique key (integration_id, source_id), mapping to local stream ID.
3. Add category mapping keyed by stable Organizer category identity.
4. Add read-only catalog and preview operations.
5. Add idempotent batch upsert with manifest hash, idempotency key, bounded batch size, and per-item outcomes.
6. Reuse existing category/stream domain services; do not write directly to SQL tables from the HTTP controller.
7. Keep deletion/replace as a separate future operation with explicit confirmation and audit event. Never delete by omission from a playlist.
8. Add migration, rollback, integration tests against disposable MariaDB, and API documentation.

## Operational safety

- HTTPS only; reject invalid TLS.
- Store integration secrets using existing secure token conventions.
- Never log tokens or playlist URLs containing embedded credentials.
- Do not run migrations against production as part of an Organizer publish.
- Existing administrative API stays backward compatible.
