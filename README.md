# codesoup/artifact

Composer library **WordPress Artifact Kit**: domain entities backed by `WP_Post`, with full JSON in `post_content`, compact list JSON in `post_excerpt`, and searchable meta projections.

**Namespace:** `CodeSoup\Artifact`  
**Requires PHP:** 8.1+  
**Depends on:** [codesoup/metabox-schema](https://github.com/code-soup/metabox-schema) for admin form rendering and schema validation.

## Install

```bash
composer require codesoup/artifact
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

Optional global settings (tabs, site-wide options) typically use [codesoup/options](https://github.com/code-soup/options); artifact CPTs stay separate from that package.

## Package surface

| Type | Class / interface |
|------|-------------------|
| Entity | `Abstract_Entity` |
| Admin | `Abstract_Entity_Admin` |
| Repository | `Abstract_Entity_Repository` |
| Constants contract | `Entity_Constants_Interface` |
| Hooks | `Hook_Registrar_Interface`, `Support\Simple_Hook_Registrar` |
| Plugin context | `Plugin_Context_Interface` |

### Persistence contract

- **`post_content`** — canonical JSON document (`schema_version` + all metabox fields).
- **`post_excerpt`** — JSON list snapshot from `to_list_snapshot()` (list tables, avoid decoding full content per row).
- **`post_meta`** — scalars from `get_searchable_meta()` / `Entity_Constants_Interface::searchable_meta_map()` on save.

Schema validation runs in admin via `MetaboxSchema\Validator`; domain rules live on the concrete entity (`validate_domain()`).

## Agent skill

The repository ships an [agentskills.io](https://agentskills.io) skill at `skills/wordpress-artifact/`:

- `SKILL.md` — when to use artifact with metabox-schema and options.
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