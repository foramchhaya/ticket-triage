# Smart Ticket Triage & Dashboard

## Quick Start (<= 10 steps)

1. Clone repo
2. `cp .env.example .env` and fill DB + OpenAI keys (or leave OPENAI_CLASSIFY_ENABLED=false)
3. `composer install`
4. Create DB `ticket_triage` (MySQL)
5. `php artisan migrate --seed`
6. `php artisan key:generate`
7. `php artisan queue:table && php artisan migrate` (if not done)
8. `npm install && npm run build` (or `npm run dev` for HMR)
9. `php artisan serve` (and in another terminal `php artisan queue:work`)
10. Visit `http://127.0.0.1:8000`

### Commands

-   Run bulk classify: `php artisan tickets:bulk-classify --status=open --limit=50`

### Assumptions & Trade-offs

-   Kept FE simple (Options API, no UI framework). BEM CSS.
-   AI calls rate-limited; classification queued.
-   With more time: auth, role-based notes, more charts, server-side filtering.
