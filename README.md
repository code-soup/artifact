# Artifact

Composer package `codesoup/artifact` — a systematic workflow for custom post types in WordPress plugins.

**Entity** wraps `WP_Post`. Methods like `get_title()`, custom field data as JSON, your rules on save.

**Repository** wraps `WP_Query` for listing and loading posts for this type — load one post, paged lists, save, delete.

**Admin** holds wp-admin hooks for the type (save, metaboxes, notices). Metabox Schema is optional for field UI.

All custom fields live in `post_content` as JSON. The excerpt holds compact JSON for list tables. Selected fields also go to `post_meta` when you need search or `meta_query`.

## With Metabox Schema (recommended)

Add [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema). Put field definitions in `metabox/schema.php` per post type. Metabox Schema renders, sanitizes, and validates on the edit screen; Artifact writes the JSON to the post.

## Without Metabox Schema

`composer require codesoup/artifact` is enough. Entity and Repository still handle JSON storage. Wire your own metabox or REST handler and pass values through the entity.

## Example layout (host plugin)

Fictional **Acme Books** plugin with three artifact post types: `acme_book`, `acme_author`, and `acme_review`. Runnable tree: [`example/acme-books/`](example/acme-books/) ([`example/acme-books/README.md`](example/acme-books/README.md)). Walkthrough: [`skills/wordpress-artifact/references/minimal-plugin-example.md`](skills/wordpress-artifact/references/minimal-plugin-example.md).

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

| File | What it does |
|------|----------------|
| [`Constants.php`](example/acme-books/includes/acme_book/Constants.php) | Registers the post type and sets Artifact options (list columns, meta for search). |
| [`Entity.php`](example/acme-books/includes/acme_book/Entity.php) | `WP_Post` wrapper — methods like `get_title()`, custom field data as JSON, your rules on save. |
| [`Admin.php`](example/acme-books/includes/acme_book/Admin.php) | WordPress admin hooks for this CPT (save, metaboxes, notices). Metabox Schema optional for field UI. |
| [`Repository.php`](example/acme-books/includes/acme_book/Repository.php) | `WP_Query` wrapper — load one post, paged lists, save, delete. |
| [`metabox/schema.php`](example/acme-books/includes/acme_book/metabox/schema.php) | Custom fields for this post type on the edit screen; Metabox Schema renders, sanitizes, and validates. |

Same filenames under [`includes/acme_author/`](example/acme-books/includes/acme_author/) and [`includes/acme_review/`](example/acme-books/includes/acme_review/).

[`providers/Acme_Books_Service_Provider.php`](example/acme-books/providers/Acme_Books_Service_Provider.php) registers CPTs on `init` and registers Admin hooks.

### Hooks

At load, the service provider collects hook callbacks and attaches them on `register()` — see [service provider](example/acme-books/providers/Acme_Books_Service_Provider.php). Each CPT registers on `init`. Each Admin class registers wp-admin hooks for its post type — see [Admin](example/acme-books/includes/acme_book/Admin.php). REST, WP-CLI, and cron use [Repository](example/acme-books/includes/acme_book/Repository.php) for reads and writes.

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