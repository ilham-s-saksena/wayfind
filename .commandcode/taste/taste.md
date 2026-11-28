# Taste

## Workflow & communication

- Wants implementation done directly: no implementation plans, no clarifying questions, no test/build/review runs unless asked — keep output efficient and token-light. Confidence: 0.8

## Coding style

- Requires Tailwind CSS for all styling and rejects hand-written component CSS and inline styles; wants page content kept in centralized data modules rather than hardcoded in Vue templates. Confidence: 0.7
- Prefers UUID primary keys over auto-incrementing integers for all application-owned tables/models (with matching `foreignUuid` relations), and is comfortable with a destructive `migrate:fresh` rebuild instead of preserving data via incremental migrations. Confidence: 0.7
- Rejects static/placeholder data in pages: everything displayable must be fed from the backend (controllers querying the database), with empty states instead of fallback mock content. Confidence: 0.75

## Product behavior

- Prefers not blocking user-facing flows on capacity/quota limits: submission stays possible even when a division is full, with enforcement moved to the admin approval step and availability (plus expected next opening) surfaced up front in the UI. Wants decisions left flexible for administrators rather than hard-gated at entry. Confidence: 0.65
