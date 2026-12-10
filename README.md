# Artifact

Composer package `codesoup/artifact`.

Custom post types are a natural place to keep plugin content, but field handling tends to sprawl: different code paths re-read the post, duplicate field names, and slow down the “All posts” screen. Artifact stores your type’s data as one JSON blob on the post, writes a small per-row summary so list tables stay quick, and can copy selected values into post meta when you need filters or search. Use the same load/save model from the admin, REST, or background jobs.

## With Metabox Schema (recommended)

Add [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema). Put **your custom field definitions** in `metabox/schema.php` for that post type. Metabox Schema builds the edit screen and sanitizes and validates input on save; Artifact persists the document, list summaries, and any searchable meta you configure.

## Without Metabox Schema

Install Artifact alone (`composer require codesoup/artifact`). Extend the provided entity and repository bases for save, load, and list behavior; wire your own metabox, block editor fields, or REST endpoint and hand values to the entity API.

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

## License

MIT — see [LICENSE](LICENSE).