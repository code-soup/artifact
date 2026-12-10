# Artifact

Composer package `codesoup/artifact`.

Artifact is a small wrapper and workflow for working with custom post types in a consistent way. Instead of repeating field lists in the admin, REST, and cron code, you use the same shapes everywhere.

## The three pieces

**Entity** — wraps a `WP_Post`. Your post type's data and rules live here. Loading reads JSON from the post; saving writes it back.

**Repository** — where you keep listing and persistence: find by ID, paged lists for admin screens, create/update/delete. Other code talks to the repository, not raw posts.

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

Each `includes/<post_type>/` folder uses the same filenames:

- **`Constants.php`** — post type slug, admin labels, which fields appear on list tables, which fields copy to meta for search
- **`Entity.php`** — one record: load/save JSON on the post, title and slug, your own validation rules
- **`Admin.php`** — where you register hooks and filters for this post type (edit screen, save flow, admin notices). With Metabox Schema, the base class handles the metabox UI and validation; you extend it and add any extra admin behavior here.
- **`Repository.php`** — get one post, get lists, save, delete
- **`metabox/schema.php`** — field definitions for the edit screen (Metabox Schema path)

**`Acme_Books_Service_Provider.php`** — on plugin setup: register post types and hook up each Admin class (see below).

### Hooks

- The plugin boots a service provider; `register()` runs once during plugin setup.
- The provider hooks `init` to `register_post_type()` for each CPT.
- With Metabox Schema, `Admin::register_hooks()` wires the edit screen (metabox render, save, validation) — the shared logic lives in `Abstract_Entity_Admin`.
- If you use a `Hook_Registrar_Interface`, queue hooks through it and call `$hooks->register()` after every provider has registered (see the minimal example).
- REST, WP-CLI, and cron do not need extra WordPress hooks on the entity; inject `Repository` and call `find_by_id()`, `find_for_list()`, `save()`, or `remove()` as needed.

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