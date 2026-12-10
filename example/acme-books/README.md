# Acme Books example (documentation)

Fictional WordPress plugin: three related CPTs backed by **codesoup/artifact**. Stubs for reading and copying — add Composer autoload and `codesoup/metabox-schema` in a real plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Books — ISBN, status, catalog fields. |
| `includes/acme_author/` | `acme_author` | Authors — name, bio. |
| `includes/acme_review/` | `acme_review` | Reviews — rating, body, linked book in schema. |

Each `includes/<post_type>/` folder uses the same filenames (`acme_book` shown; text domain everywhere is `acme-books`):

| File | Responsibility |
|------|----------------|
| [`Constants.php`](includes/acme_book/Constants.php) | `register_post_type` arguments and Artifact settings: list columns, meta keys, searchable fields. |
| [`Entity.php`](includes/acme_book/Entity.php) | `WP_Post` wrapper: `get_title()`, custom fields as JSON, validation on save. |
| [`Admin.php`](includes/acme_book/Admin.php) | Edit screen for this CPT: saves, metabox registration, admin notices. Metabox Schema renders fields when present. |
| [`Repository.php`](includes/acme_book/Repository.php) | `WP_Query` wrapper: load one, paginated lists, save, delete. |
| [`metabox/schema.php`](includes/acme_book/metabox/schema.php) | Custom field definitions for the edit screen; Metabox Schema renders and validates on save. |

Same filenames under [`includes/acme_author/`](includes/acme_author/) and [`includes/acme_review/`](includes/acme_review/).

[`acme-books.php`](acme-books.php) is the plugin entry point — it loads Composer and registers the service provider.

| File | Responsibility |
|------|----------------|
| [`providers/Acme_Books_Service_Provider.php`](providers/Acme_Books_Service_Provider.php) | Plugin bootstrap: register CPTs on `init`, register Admin classes, run the hook registrar. |