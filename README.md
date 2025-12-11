## Project Structure Rationale

I intentionally kept the out-of-the-box Laravel structure. Here’s why:

- Shared mental model
    - The conventional layout is familiar to Laravel/PHP developers. Faster onboarding, predictable file locations, fewer surprises.

- Convention over configuration
    - `artisan make:*` scaffolds code into the right places; community packages and docs assume this structure. This minimizes integration friction and upgrade risks.

- Clear separation of concerns
    - `app/` — domain and application logic
    - `database/` — migrations, factories, seeders
    - `routes/` — application entry points (API/web)
    - `resources/` — views, translations, assets
    - `config/` — declarative configuration (cacheable)
    - `storage/` — files, cache, logs
    - `public/` — single web root (security by default)

- Operational reliability
    - Secure default (public web root), fast boot via route/config/view caches, straightforward logging and container volume mapping.

- Testing first
    - Built-in `tests/` (Unit/Feature) and isolated `.env.testing` provide fast, reliable feedback loops.

- Evolution without premature complexity
    - Start simple; as the domain grows, introduce `app/Services`, modules, or bounded contexts without breaking the fundamentals.

**Summary:** Sticking to Laravel’s default layout maximizes clarity and delivery speed today, reduces integration risk, and preserves a clean path to scale tomorrow.

## Setup Instructions:

Start the project by running:
```bash
./init.sh
```
To access the container environment, use: 
```bash
docker compose exec app bash
```

