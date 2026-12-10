# Artifact

A small kit to model plugin data as WP_Post records without stuffing business logic into templates or REST callbacks.

A structured way to use custom post types: Entity wraps `WP_Post`, Repository wraps `WP_Query`.

## Concept

**Entity** — WP_Post wrapper. Use get_title() and your field accessors. Reads and writes custom fields as JSON on the post.

**Repository** — WP_Query wrapper for this CPT. Load by ID, paginated lists, save, delete.

**Admin** — Optional edit-screen wiring. With Metabox Schema, hooks your metabox/schema.php into save and validation.

`Repository::save()` writes the document to `post_content` as JSON, the list snapshot to `post_excerpt` as JSON, and searchable fields to `post_meta` for `meta_query`.

## With Metabox Schema (recommended)

Add [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema). `metabox/schema.php` is the custom fields. Metabox Schema renders, sanitizes, and validates them; `Repository::save()` writes `post_content` JSON.

## Without Metabox Schema

`composer require codesoup/artifact`. Entity and Repository still write `post_content` JSON, excerpt list JSON, and `post_meta`. Call `Repository::save()` from your own metabox or REST handler.

## Example layout (host plugin)

[`example/acme-books/`](example/acme-books/) ([`example/acme-books/README.md`](example/acme-books/README.md)) calls `register_post_type()` for `acme_book`, `acme_author`, and `acme_review`. Walkthrough: [`skills/wordpress-artifact/references/minimal-plugin-example.md`](skills/wordpress-artifact/references/minimal-plugin-example.md).

```
example/acme-books/
├── acme-books.php
├── includes/
│   ├── acme_book/
│   ├── acme_author/
│   └── acme_review/
└── providers/Acme_Books_Service_Provider.php
```

Plugin entry: [`example/acme-books/acme-books.php`](example/acme-books/acme-books.php).

Each `includes/<post_type>/` folder uses the same filenames (`acme_book` shown):

| File | What it does |
|------|----------------|
| [`Constants.php`](example/acme-books/includes/acme_book/Constants.php) | `POST_TYPE` and labels for `register_post_type()`. Excerpt list keys. `post_meta` keys for `meta_query`. |
| [`Entity.php`](example/acme-books/includes/acme_book/Entity.php) | `WP_Post` wrapper. Reads and writes `post_content` JSON; `to_list_snapshot()` is the excerpt list JSON. |
| [`Admin.php`](example/acme-books/includes/acme_book/Admin.php) | `add_meta_boxes_{post_type}`, `wp_insert_post_data`, and `save_post_{post_type}`. `metabox/schema.php` is the custom fields. |
| [`Repository.php`](example/acme-books/includes/acme_book/Repository.php) | `WP_Query` wrapper. `get_post()` by ID, paginated lists, `wp_insert_post()` / `wp_update_post()`, `wp_delete_post()`. |
| [`metabox/schema.php`](example/acme-books/includes/acme_book/metabox/schema.php) | Custom fields for this post type. |

Same filenames under [`includes/acme_author/`](example/acme-books/includes/acme_author/) and [`includes/acme_review/`](example/acme-books/includes/acme_review/).

[`providers/Acme_Books_Service_Provider.php`](example/acme-books/providers/Acme_Books_Service_Provider.php) calls `register_post_type()` on `init` and `Admin::register_hooks()`. REST, WP-CLI, and cron call [`Repository`](example/acme-books/includes/acme_book/Repository.php) (`WP_Query`, `save()`, `wp_delete_post()`).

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
