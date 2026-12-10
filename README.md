# Artifact

Composer package `codesoup/artifact`.

Conventions for custom post types: one entity per post, one repository for queries, optional admin for wp-admin.

## The three pieces

**Entity** — `WP_Post` wrapper. Use `get_title()` and your field accessors. Reads and writes custom fields as JSON on the post.

**Repository** — `WP_Query` wrapper for this CPT. Load by ID, paginated lists, save, delete.

**Admin** — Optional edit-screen wiring. With Metabox Schema, hooks your `metabox/schema.php` into save and validation.

## How fields are stored

- **Post content** — JSON for all custom fields on this post.
- **Post excerpt** — JSON with only fields shown in list tables.
- **Post meta** — Optional copies of specific keys for search or `meta_query`.

## With Metabox Schema (recommended)

Add [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema). Put custom fields in `metabox/schema.php`. Metabox Schema renders the form and validates on save; Artifact persists JSON on the post (content, excerpt, meta).

## Without Metabox Schema

`composer require codesoup/artifact` is enough. Entity and Repository still handle JSON storage. Provide your own metabox or REST handler and pass values through the entity.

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
| [`Constants.php`](example/acme-books/includes/acme_book/Constants.php) | `register_post_type` arguments and Artifact settings: list columns, meta keys, searchable fields. |
| [`Entity.php`](example/acme-books/includes/acme_book/Entity.php) | `WP_Post` wrapper: `get_title()`, custom fields as JSON, validation on save. |
| [`Admin.php`](example/acme-books/includes/acme_book/Admin.php) | Edit screen for this CPT: saves, metabox registration, admin notices. Metabox Schema renders fields when present. |
| [`Repository.php`](example/acme-books/includes/acme_book/Repository.php) | `WP_Query` wrapper: load one, paginated lists, save, delete. |
| [`metabox/schema.php`](example/acme-books/includes/acme_book/metabox/schema.php) | Custom field definitions for the edit screen; Metabox Schema renders and validates on save. |

Same filenames under [`includes/acme_author/`](example/acme-books/includes/acme_author/) and [`includes/acme_review/`](example/acme-books/includes/acme_review/).

| File | Responsibility |
|------|----------------|
| [`providers/Acme_Books_Service_Provider.php`](example/acme-books/providers/Acme_Books_Service_Provider.php) | Plugin bootstrap: register CPTs on `init`, register Admin classes, run the hook registrar. |

### Hooks

| Piece | Responsibility |
|-------|----------------|
| [Service provider register](example/acme-books/providers/Acme_Books_Service_Provider.php) | At load: hook registrar collects callbacks, then `register()` attaches them. |
| [init/CPT registration](example/acme-books/providers/Acme_Books_Service_Provider.php) | Register each CPT on `init`. |
| [Admin hook registration](example/acme-books/includes/acme_book/Admin.php) | Admin registers wp-admin hooks for its post type. |
| [REST/cron via Repository](example/acme-books/includes/acme_book/Repository.php) | REST, WP-CLI, and cron use Repository for reads and writes. |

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