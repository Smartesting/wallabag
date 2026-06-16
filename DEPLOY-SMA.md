# wallabag — tester-env deployment notes

## Quick Start

```bash
./tester-env deploy    # Build image, start containers, create admin user (wallabag/wallabag)
./tester-env seed      # Populate with deterministic seed data (12 entries, 7 unread, 5 archived, 3 starred, 3 annotations, 16 tags)
./tester-env verify    # Check seeded state via SQLite and HTTP
./tester-env reset     # Clean slate (docker compose down -v)
```

## Environment

| Variable | Default | Purpose |
|---|---|---|
| `PORT` | `8000` | Host port mapping |
| `IMAGE_TAG` | `tester-env-wallabag:dev` | Docker image tag (set by `scripts/rl-env` for content-addressed scenario runs) |
| `COMPOSE_PROJECT` | auto | Scoped via RUN_ID for parallel runs |

## Credentials

- **Username:** wallabag
- **Password:** wallabag
- **URL:** http://localhost:8000

## Architecture

- PHP 8.2-fpm app server (editable source via volume mount)
- Redis 6-alpine for sessions and cache
- SQLite at `data/db/wallabag.sqlite`
- Compose overlay at `docker-compose.tester-env.yml` for configurable port mapping

## Reset

`./tester-env reset` runs `docker compose down -v`, removing containers and named volumes. The image is preserved (content-addressed tags may be shared across runs).

## Seed Profile

Deterministic local fixtures replace upstream's network-fetched dev entries. Profile: product-research read-it-later installation with mixed entry states (unread, archived, starred), annotations, and tags.

## Browser Smoke

- Login at `/login` with wallabag/wallabag
- Sidebar shows Unread, Starred, Archive, With annotations, All entries, Tags
- Entry detail at `/view/{id}` shows title, article content, tags, reading time
- Annotations at `/annotation/list`
- Config at `/config`

## Mutation Notes

- PHP template changes are live via volume mount (no rebuild needed)
- JS/CSS changes require `docker compose run php yarn build:dev`
- Good mutation targets: login button label, entry list sort order, tag filter logic, star/archive toggle behavior

## Baseline

- Upstream: wallabag/wallabag master
- Commit: 9bc2ff26e6e82130d53b91d57545092fbf65daee (Merge pull request #8883)
- Branch: tester-env-baseline (fork at Smartesting/wallabag)
