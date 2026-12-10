# Acme Books example (documentation)

Fictional WordPress plugin with three related CPTs built on **codesoup/artifact**. Stubs for reading and copying — add Composer autoload and `codesoup/metabox-schema` in a real plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Books — ISBN, status, catalog fields. |
| `includes/acme_author/` | `acme_author` | Authors — name, bio. |
| `includes/acme_review/` | `acme_review` | Reviews — rating, body, linked book in schema. |

Each `includes/<post_type>/` folder uses the same filenames (`acme_book` shown; text domain `acme-books`):

| File | What it does |
|------|----------------|
| [`Constants.php`](includes/acme_book/Constants.php) | Registers the post type and sets Artifact options (list columns, meta for search). |
| [`Entity.php`](includes/acme_book/Entity.php) | `WP_Post` wrapper — methods like `get_title()`, custom field data as JSON, your rules on save. |
| [`Admin.php`](includes/acme_book/Admin.php) | WordPress admin hooks for this CPT (save, metaboxes, notices). Metabox Schema optional for field UI. |
| [`Repository.php`](includes/acme_book/Repository.php) | `WP_Query` wrapper — load one post, paged lists, save, delete. |
| [`metabox/schema.php`](includes/acme_book/metabox/schema.php) | Custom fields for this post type on the edit screen; Metabox Schema renders, sanitizes, and validates. |

Same filenames under [`includes/acme_author/`](includes/acme_author/) and [`includes/acme_review/`](includes/acme_review/).

[`acme-books.php`](acme-books.php) loads Composer and registers the service provider.

[`providers/Acme_Books_Service_Provider.php`](providers/Acme_Books_Service_Provider.php) registers CPTs on `init` and registers Admin hooks.