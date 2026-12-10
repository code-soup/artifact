# Artifact

Composer package `codesoup/artifact`.

Artifact is a small wrapper and workflow for working with custom post types in a consistent way. Instead of repeating field lists in the admin, REST, and cron code, you use the same shapes everywhere.

## The three pieces

**Entity** — wraps a `WP_Post`. Your post type's data and rules live here. Loading reads JSON from the post; saving writes it back.

**Repository** — the single place to find, list, save, or remove items: by ID, paged lists for admin screens, create/update/delete. Other code talks to the repository, not raw posts.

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

| File | Responsibility |
|------|----------------|
| `Constants.php` | Everything that defines this custom post type as a WordPress type — the internal name, admin labels, and the few settings Artifact needs so list screens and search know which data to use. |
| `Entity.php` | Owns one item's data and rules when loading from a post and when saving back. |
| `Admin.php` | Everything that only runs in wp-admin for this type — save handling, metabox wiring, notices, and any other screen tweaks. With Metabox Schema, the base class covers the field UI and validation; your subclass adds the rest. |
| `Repository.php` | The single place for the plugin to find, list, save, or remove items — so other code does not parse posts by hand. |
| `metabox/schema.php` | Where you declare the edit-screen fields (Metabox Schema). |

| File | Responsibility |
|------|----------------|
| `providers/Acme_Books_Service_Provider.php` | Wires the plugin together at startup — registers post types when WordPress initializes, connects each Admin, and runs the hook registrar when you use one. |

### Hooks

| Piece | Responsibility |
|-------|----------------|
| Service provider register | Runs once while the plugin boots. If you use a hook registrar, queue hooks as providers load, then call its `register()` after they have all finished (see the minimal example). |
| init/CPT registration | When WordPress fires `init`, each custom post type is registered. |
| Admin hook registration | Each Admin hooks into wp-admin for its type — mostly field UI and validation in the shared base when you use Metabox Schema, plus anything you add in the subclass. |
| REST/cron via Repository | REST, WP-CLI, and cron read and write through Repository; the entity does not register WordPress hooks. |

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