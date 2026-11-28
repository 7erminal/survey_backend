# Survey — Laravel application

This directory contains the Laravel replacement for the legacy flat-PHP survey app in the repository root. The original PHP files are left untouched; this app provides modern authentication, normalized persistence, poll voting, and a branching story engine with a versioned, read-only API for a separate frontend.

## Highlights

- Laravel 13 with Breeze Blade scaffolding (Blade, Tailwind CSS, Alpine.js).
- Hashed passwords, email verification, password reset, login throttling, CSRF protection, and role-based authorization (`reader`, `author`, `admin`). Public registration can only create `reader` or `author` accounts.
- Polls with one vote per user, hidden results until the visitor votes, and immutable answer text once voting starts.
- Stories stored as a graph: `stories → story_pages → story_choices → story_links`. Choices resolve to destination pages on the server; cycles and dangling targets are rejected.
- Versioned public JSON API plus legacy-compatible story endpoints.
- Teal/cyan palette inherited from the legacy UI, with a parallax welcome hero and responsive layouts.

## Requirements

- PHP 8.4+
- Composer 2
- Node.js and npm
- SQLite (default), MySQL, or PostgreSQL

## Local setup

```bash
cd laravel
composer install
npm install
cp .env.example .env
php artisan key:generate

# Create the SQLite file if you use the default DB_CONNECTION=sqlite.
touch database/database.sqlite

php artisan migrate --seed
npm run build
php artisan storage:link
php artisan serve
```

The app is then available at `http://127.0.0.1:8000`.

To reset local data and reload the demo content:

```bash
php artisan migrate:fresh --seed --force
```

## Demo accounts

All demo accounts use the password `password`.

| Role | Username | Email |
| --- | --- | --- |
| Reader | `reader` | `reader@survey.test` |
| Author | `author` | `author@survey.test` |
| Admin | `admin` | `admin@survey.test` |

The seeder creates one active poll and one published branching story, `The Crossroads`.

## Quality checks

```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
npm run build
```

## Database and migrations

All application tables are created by ordered migrations in `database/migrations`. Key constraints include:

- Unique vote per `(user, question)` and per selected option.
- Unique story rating per `(user, story)`.
- Unique follow, dismissal, and page-view records.
- Unique page numbers, choice positions, and graph keys within a story.
- Foreign keys for every ownership and graph edge.

Legacy table mapping:

| Legacy table / concept | Laravel table(s) |
| --- | --- |
| `users`, `profiles` | `users` |
| `categories` | `categories` |
| `questions`, `options_table` | `questions`, `question_options` |
| `answers_table`, `poll_stats` | `votes` (counts derived from rows) |
| `viewed`, `dislike_table` | `question_views`, `question_dismissals` |
| `comments`, `commentReplies` | `comments` (`parent_question_id` / reply support), `comment_likes` |
| `follower_table` | `follows` |
| `suggestions` | `suggestions` |
| `story_table`, `story_authors`, `story_ratings` / `story_votes` | `stories`, `story_votes`, plus cached `rating` / `rating_votes_count` |
| `pages`, `story_options`, `page_link` | `story_pages`, `story_choices`, `story_links` |
| `story_answers` | `story_plays` |
| `auditTable` | `audit_logs` |

The root-level flat-PHP scripts read the old schema directly. The compatibility endpoints below reshape the new schema into those old response contracts.

## Story graph editor

Authors and admins edit a story graph from `/stories/{story}/edit`. The editor submits a `pages` array:

```json
[
  {
    "key": "start",
    "id": 1,
    "page_number": 1,
    "body": "You reach a crossroads.",
    "is_start": true,
    "choices": [
      {
        "key": "left",
        "id": 5,
        "label": "Follow the city lights",
        "position": 1,
        "target_key": "rooftop"
      }
    ]
  }
]
```

- `key` values must be unique within a story and may be referenced before they are defined.
- `target_key` is a page key; an omitted/null target creates an ending.
- `id` values preserve existing rows across edits; omitted IDs create new rows.
- Page numbers and choice positions must be positive and unique. Graph loops are rejected.

## Public API (v1)

Both API groups are throttled at 60 requests per minute and are read-only.

### Modern API

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/v1/stories` | Paginated published stories. |
| `GET` | `/api/v1/stories/{story}` | Full published story graph. `{story}` is the slug. |

Responses use Laravel's standard `data` wrapper. A story detail response includes `title`, `slug`, `summary`, `cover_url`, `rating`, `author`, `published_at`, and `pages[].choices[].next_page_number`.

### Legacy-compatible API

| Method | Endpoint | Description |
| --- | --- | --- |
| `GET` | `/api/v1/legacy/stories` | Old story-list envelope. |
| `GET` | `/api/v1/legacy/stories/{story}/pages/{page}` | Old page payload. `{story}` is the slug and `{page}` is the page ID. |

Story list response:

```json
{
  "status": "successful",
  "stories": [
    {
      "storyid": 1,
      "title": "The Crossroads",
      "summary": "...",
      "storyCoverPic": "http://127.0.0.1:8000/images/default-story-cover.svg",
      "rating": "0.00",
      "totalratevotes": 0,
      "username": "author",
      "datecreated": "2026-11-28T14:53:07.000000Z"
    }
  ]
}
```

Page response:

```json
{
  "story": { "content": "You reach a crossroads.", "page_id": 1 },
  "options": [[5, "Follow the city lights", 2]],
  "optionLength": 1
}
```

`story.page_id` and the third value of each `options` row are database page IDs, matching the old `nextPageID` contract. Choice IDs remain the first value of each row.

When `LEGACY_API_KEY` is set, clients must send `X-API-Key: <key>` or `?key=<key>`. When it is empty, these endpoints are public like the original scripts.

## Environment variables

| Variable | Default | Purpose |
| --- | --- | --- |
| `CORS_ALLOWED_ORIGINS` | `http://localhost:3000,http://localhost:5173` | Comma-separated origins allowed to call `/api/*`. |
| `LEGACY_API_KEY` | empty | Optional shared secret for the legacy endpoints. |

Both variables are documented in `.env.example`. Only `GET`, `HEAD`, and `OPTIONS` are allowed on API paths; `X-API-Key` is an accepted request header.
