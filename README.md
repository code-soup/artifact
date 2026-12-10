# Artifact

Composer package `codesoup/artifact`.

Artifact is a small wrapper and workflow for working with custom post types in a consistent way. Instead of repeating field lists in the admin, REST, and cron code, you use the same shapes everywhere.

## The three pieces

**Entity** — wraps a `WP_Post`. Your post type's data and rules live here. Loading reads JSON from the post; saving writes it back.

**Repository** — wrapper around `WP_Query` for this post type: load one post, run paged lists for admin screens, save and delete without hand-rolling queries everywhere.

**Admin** — where you wire the WordPress edit screen (optional). With Metabox Schema this connects your field schema to save and validation; without it you skip this class and use your own UI.

## How fields are stored

- **Post content** — all fields saved together as JSON. One place to load and save the full record.
- **Post excerpt** — a smaller JSON copy of only what list tables need, so rows stay fast.
- **Post meta** — you can mirror specific fields into meta when WordPress search or filters need them.

## With Metabox Schema (recommended)

Add [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema). Define fields in `metabox/schema.php` for that post type. Metabox Schema renders the edit screen and sanitizes and validates on save; Artifact handles storage on the post (content, excerpt, and searchable meta).

## Without Metabox Schema

`composer require codesoup/artifact` is enough. Use Entity and Repository for JSON on the post, excerpt summaries, and optional meta. Build your own metabox or REST save and pass data through the entity.

## Example layout (host plugin)

Fictional **Acme Books** plugin with three artifact post types: `acme_book`, `acme_author`, and `acme_review`. Runnable file tree: [`example/acme-books/`](example/acme-books/) ([`example/acme-books/README.md`](example/acme-books/README.md)). Snippet walkthrough: [`skills/wordpress-artifact/references/minimal-plugin-example.md`](skills/wordpress-artifact/references/minimal-plugin-example.md).

```
example/acme-books/
├── acme-books.php
├── includes/
│   ├── acme_book/    … book catalog
│   ├── acme_author/  … authors
│   └── acme_review/  … reviews (book_post_id in schema)
└── providers/Acme_Books_Service_Provider.php
```

Plugin entry: [`example/acme-books/acme-books.php`](example/acme-books/acme-books.php).

Each `includes/<post_type>/` folder uses the same filenames (`acme_book` shown):

| File | Responsibility |
|------|----------------|
| [`Constants.php`](example/acme-books/includes/acme_book/Constants.php) | CPT slug, admin labels, and which field keys Artifact uses for list tables and search. |
| [`Entity.php`](example/acme-books/includes/acme_book/Entity.php) | Wraps the WordPress post: getters like `get_title()`, your custom fields as JSON, and validation when saving. |
| [`Admin.php`](example/acme-books/includes/acme_book/Admin.php) | wp-admin-only behavior for this type: save handling, metabox wiring, notices. Metabox Schema supplies the field UI when you use it. |
| [`Repository.php`](example/acme-books/includes/acme_book/Repository.php) | Wrapper around `WP_Query` for this type: load one post, run paged lists, save and delete without hand-rolling queries everywhere. |
| [`metabox/schema.php`](example/acme-books/includes/acme_book/metabox/schema.php) | Custom fields for this type's edit screen; Metabox Schema renders, sanitizes, and validates them on save. |

Same filenames under [`includes/acme_author/`](example/acme-books/includes/acme_author/) and [`includes/acme_review/`](example/acme-books/includes/acme_review/).

| File | Responsibility |
|------|----------------|
| [`providers/Acme_Books_Service_Provider.php`](example/acme-books/providers/Acme_Books_Service_Provider.php) | Boots the plugin: register CPTs on `init`, wire each Admin, then run the hook registrar. |

### Hooks

| Piece | Responsibility |
|-------|----------------|
| [Service provider register](example/acme-books/providers/Acme_Books_Service_Provider.php) | Once at load: providers queue hooks, then the registrar runs `register()`. |
| [init/CPT registration](example/acme-books/providers/Acme_Books_Service_Provider.php) | Register each CPT when WordPress fires `init`. |
| [Admin hook registration](example/acme-books/includes/acme_book/Admin.php) | Each Admin registers its wp-admin hooks for its post type. |
| [REST/cron via Repository](example/acme-books/includes/acme_book/Repository.php) | REST, WP-CLI, and cron read and write through Repository, not entity hooks. |

## Install

Core library:

```bash
composer require codesoup/artifact
```

With admin forms (typical Code Soup plugin):

```bash
composer require codesoup/artifact codesoup/metabox-schema
```

If Composer cannot resolve metabox-schema, add its VCS repository:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/code-soup/metabox-schema.git"
    }
  ]
}
```

Site-wide settings tabs belong in [codesoup/options](https://github.com/code-soup/options), not in artifact post JSON.

## Development

```bash
composer install
composer lint
composer lint:phpcs
composer test
```

GitHub Actions runs the same checks on push and pull requests.

## License

MIT — see [LICENSE](LICENSE).

## Reference

PHP namespace `CodeSoup\Artifact`: `Abstract_Entity`, `Abstract_Entity_Repository`, `Abstract_Entity_Admin` (requires metabox-schema), `Contracts\Entity_Constants_Interface`, `Contracts\Hook_Registrar_Interface`, `Contracts\Plugin_Context_Interface`, `Support\Simple_Hook_Registrar`.