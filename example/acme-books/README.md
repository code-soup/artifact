# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Catalog books — ISBN, status, and other book fields. |
| `includes/acme_author/` | `acme_author` | Author records — display name and bio. |
| `includes/acme_review/` | `acme_review` | Reviews for a book — rating, text, and the linked book in schema. |

Each `includes/<post_type>/` folder uses the same filenames (`acme_book` shown; text domain everywhere is `acme-books`):

| File | Responsibility |
|------|----------------|
| [`Constants.php`](includes/acme_book/Constants.php) | CPT slug, admin labels, and which field keys Artifact uses for list tables and search. |
| [`Entity.php`](includes/acme_book/Entity.php) | Wraps the WordPress post: getters like `get_title()`, your custom fields as JSON, and validation when saving. |
| [`Admin.php`](includes/acme_book/Admin.php) | wp-admin-only behavior for this type: save handling, metabox wiring, notices. Metabox Schema supplies the field UI when you use it. |
| [`Repository.php`](includes/acme_book/Repository.php) | Wrapper around `WP_Query` for this type: load one post, run paged lists, save and delete without hand-rolling queries everywhere. |
| [`metabox/schema.php`](includes/acme_book/metabox/schema.php) | Custom fields for this type's edit screen; Metabox Schema renders, sanitizes, and validates them on save. |

Same filenames under [`includes/acme_author/`](includes/acme_author/) and [`includes/acme_review/`](includes/acme_review/).

[`acme-books.php`](acme-books.php) is the plugin entry point — it loads Composer and boots the service provider.

| File | Responsibility |
|------|----------------|
| [`providers/Acme_Books_Service_Provider.php`](providers/Acme_Books_Service_Provider.php) | Boots the plugin: register CPTs on `init`, wire each Admin, then run the hook registrar. |