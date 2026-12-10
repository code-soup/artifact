---
name: wordpress-artifact
description: |
  Wire codesoup/artifact for custom post types: JSON document persistence, list-row summaries, optional meta projections. Prefer metabox-schema for edit UI + save-time field checks; entity/repository bases for load/save everywhere else. Use codesoup/options only for site-wide settings. Use when adding or refactoring a CPT-heavy plugin.
metadata:
  author: code-soup
  version: "1.0"
  repository: https://github.com/code-soup/artifact
---

# Artifact

Composer library `codesoup/artifact`: one JSON document per CPT post, a compact excerpt for list tables, and optional meta keys for queries — exposed through `Abstract_Entity` and `Abstract_Entity_Repository` so controllers and jobs share one model.

**Recommended:** `composer require codesoup/metabox-schema`, define fields in `metabox/schema.php`, extend `Abstract_Entity_Admin` so Renderer + Validator handle the edit screen and save-time field rules. **Solo:** artifact only; subclass entity/repository and supply your own save entry points (metabox, REST, etc.).

## When to use

- Adding or refactoring a **custom post type** with many fields and a stable JSON document model.
- You want **entity + repository** boundaries (see mad-skills `wordpress-oop-patterns`) instead of ad hoc `get_post` + `json_decode` in REST or processors.
- **Typical Code Soup setup:** **metabox-schema** for admin forms, field sanitization, and save-time validation; **Artifact** for persistence.
- **Site-wide settings** (tabs, API keys, defaults) should stay in **codesoup/options**, not in artifact CPT JSON.

## Dependencies

```bash
composer require codesoup/artifact
# recommended — schema-driven admin (Abstract_Entity_Admin):
composer require codesoup/metabox-schema
# optional — global settings only:
composer require codesoup/options
```

## Core classes

| Piece | Base class / interface |
|-------|-------------------------|
| Domain model | `CodeSoup\Artifact\Abstract_Entity` |
| Admin save cycle | `CodeSoup\Artifact\Abstract_Entity_Admin` (requires metabox-schema) |
| Persistence | `CodeSoup\Artifact\Abstract_Entity_Repository` |
| Per-type config | `CodeSoup\Artifact\Contracts\Entity_Constants_Interface` |

## How to use

Read the numbered workflow: [references/agent-wrap-recipe.md](references/agent-wrap-recipe.md).

For end-to-end stubs (fictional **book** CPT, `ExamplePlugin` / **Acme Books**), see [references/minimal-plugin-example.md](references/minimal-plugin-example.md).

## Persistence rules

1. **Full document** → `post_content` via `Abstract_Entity::to_json()`.
2. **List columns / badges** → `post_excerpt` via `to_list_snapshot()` (decode with `Abstract_Entity::decode_list_snapshot()` or hydrate with `from_post_for_list()`).
3. **Queryable meta** → `get_searchable_meta()` written on save; keys declared in `searchable_meta_map()` on your constants class.

## Validation split

- **Form/schema** (metabox path) — `MetaboxSchema\Validator` inside `Abstract_Entity_Admin::validate_before_save()`.
- **Domain** — concrete entity `validate_domain()` after `set_data()` (title/slug rules, cross-field logic).

## Related skills

- [code-soup/mad-skills](https://github.com/code-soup/mad-skills) — `wordpress-oop-patterns` (entity/repository), `creating-skills` (this layout).

## Best practices

- **With metabox-schema:** keep **one** `metabox/schema.php` (or equivalent) as the custom fields definition schema for that post type; pass the same array to Renderer and Validator.
- Use the **repository** in REST controllers and background processors; never duplicate persistence field mapping.
- Register hooks through `Hook_Registrar_Interface` and call `register()` once during plugin bootstrap.