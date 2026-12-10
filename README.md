# Artifact

Composer package `codesoup/artifact`.

Custom post types are a natural place to keep plugin content, but field handling tends to sprawl: different code paths re-read the post, duplicate field names, and slow down the “All posts” screen. Artifact stores each record as one JSON document on the post, keeps admin list screens fast with a short summary per row, and can mirror chosen values into post meta when you need filters or search. The same load and save flow works in the admin, REST, and background jobs.

## With Metabox Schema (recommended)

Add [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema). Put **your custom field definitions** in `metabox/schema.php` for that post type. Metabox Schema builds the edit screen and cleans and checks submitted values on save; Artifact stores the full record, the list summary, and any extra meta you need for search.

Metabox Schema validates fields on save; your plugin’s own business rules stay in your entity class.

## Without Metabox Schema

Install Artifact alone (`composer require codesoup/artifact`). Subclass the provided bases for save, load, and list behavior; build your own edit UI or REST save path and pass data through your record class.

## What’s included

- Extendable bases for your record type, for finding and saving posts, and optionally for the WordPress edit screen when Metabox Schema is installed.
- Thin contracts for post-type labels and settings, plugin bootstrap context, and registering hooks — see **Reference** below if you need exact class names.

## Where your data lives

- The **full record** is stored with the post (one JSON document).
- A **short summary** is stored for list screens so WordPress does not reload every field on each row.
- **Optional copies** of selected values go into post meta when you need search or filters in WordPress.

## Example layout (host plugin)

Fictional **Acme Books** plugin (`acme_book` CPT). Stubs: `skills/wordpress-artifact/references/minimal-plugin-example.md`.

```
acme-books/
├── includes/book/
│   ├── Constants.php
│   ├── Book.php
│   ├── Book_Admin.php          # edit screen wiring; only with Metabox Schema
│   ├── Book_Repository.php
│   └── metabox/schema.php      # field definitions for this post type
└── providers/Book_Service_Provider.php
```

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

## Agent skill

[agentskills.io](https://agentskills.io) skill at `skills/wordpress-artifact/`:

- `SKILL.md` — when to use Artifact with metabox-schema and options
- `references/agent-wrap-recipe.md` — step-by-step CPT wiring
- `references/minimal-plugin-example.md` — fictional book CPT stubs

```bash
skillshare install github.com/code-soup/artifact/skills/wordpress-artifact
skillshare sync
```

Pair with `wordpress-oop-patterns` from [code-soup/mad-skills](https://github.com/code-soup/mad-skills).

## Development

```bash
composer install
composer lint
composer lint:phpcs
composer test
```

GitHub Actions runs the same checks on push and pull requests.

## Reference

PHP namespace `CodeSoup\Artifact`: `Abstract_Entity`, `Abstract_Entity_Repository`, `Abstract_Entity_Admin` (requires metabox-schema), `Contracts\Entity_Constants_Interface`, `Contracts\Hook_Registrar_Interface`, `Contracts\Plugin_Context_Interface`, `Support\Simple_Hook_Registrar`.

## License

MIT — see [LICENSE](LICENSE).