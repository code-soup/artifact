# Artifact

**Package:** `codesoup/artifact`

WordPress plugins often define a custom post type with many fields: metaboxes, validation, list-table columns, and REST or background jobs that need the same shape. Doing that with ad hoc get_post, repeated json_decode, and copy-pasted field lists in every layer gets brittle quickly.

Artifact loads and saves a single JSON document on the post, keeps admin list tables responsive with a small excerpt summary instead of decoding the full document on every row, and can project selected fields into post meta when WP_Query or search need them. You extend abstract entity and repository classes so REST controllers and services never parse posts by hand.

**Works great with:** [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema) — the recommended Code Soup path. One schema drives edit-screen rendering, field sanitization, and validation on save (MetaboxSchema Validator); Abstract_Entity_Admin wires Renderer, Validator, and the WordPress save cycle for you.

**Without metabox-schema:** composer require codesoup/artifact is enough. Use `Abstract_Entity` and `Abstract_Entity_Repository` for JSON persistence, list snapshots, and searchable meta; implement your own metaboxes or REST save path and write post_content / post_excerpt through the entity API (or `Repository::save()`).

## Example layout (host plugin)

Fictional **Acme Books** plugin (`acme_book` CPT); see `skills/wordpress-artifact/references/minimal-plugin-example.md` for class stubs.

```
acme-books/
├── includes/book/
│   ├── Constants.php
│   ├── Book.php
│   ├── Book_Admin.php          # omit when not using metabox-schema
│   ├── Book_Repository.php
│   └── metabox/schema.php      # custom fields definition schema (single source per post type; metabox-schema consumes on recommended path)
└── providers/Book_Service_Provider.php
```

## Install

Core library only:

```bash
composer require codesoup/artifact
```

Recommended admin integration (typical Code Soup plugin):

```bash
composer require codesoup/artifact codesoup/metabox-schema
```

Add the metabox-schema VCS repository if Composer cannot resolve it:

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

Optional global settings (tabs, site-wide options) use [codesoup/options](https://github.com/code-soup/options); artifact CPTs stay separate from that package.

## Package surface

| Type | Class / interface |
|------|-------------------|
| Entity | `Abstract_Entity` |
| Admin | `Abstract_Entity_Admin` (needs `codesoup/metabox-schema`) |
| Repository | `Abstract_Entity_Repository` |
| Constants contract | `Entity_Constants_Interface` |
| Hooks | `Hook_Registrar_Interface`, `Support\Simple_Hook_Registrar` |
| Plugin context | `Plugin_Context_Interface` |

### Persistence contract

- **`post_content`** — canonical JSON document (`schema_version` + all metabox fields).
- **`post_excerpt`** — JSON list snapshot from `to_list_snapshot()` (list tables, avoid decoding full content per row).
- **`post_meta`** — scalars from `get_searchable_meta()` / `Entity_Constants_Interface::searchable_meta_map()` on save.

When you use `Abstract_Entity_Admin` with metabox-schema, form validation runs via `MetaboxSchema\Validator`; domain rules always live on the concrete entity (`validate_domain()`).

## Agent skill

The repository ships an [agentskills.io](https://agentskills.io) skill at `skills/wordpress-artifact/`:

- `SKILL.md` — when to use Artifact with metabox-schema and options.
- `references/agent-wrap-recipe.md` — numbered workflow for wiring a custom post type.
- `references/minimal-plugin-example.md` — fictional **book** CPT with copy-paste class stubs.

Install from this repo path (until the skill also appears on [code-soup/mad-skills](https://github.com/code-soup/mad-skills)):

```bash
skillshare install github.com/code-soup/artifact/skills/wordpress-artifact
skillshare sync
```

Pair with the `wordpress-oop-patterns` skill from mad-skills for entity/repository theory.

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