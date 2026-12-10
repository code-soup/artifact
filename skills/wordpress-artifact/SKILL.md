---
name: wordpress-artifact
description: |
  Wire Code Soup Artifact (structured CPT JSON, list summaries, searchable meta) with metabox-schema admin forms and codesoup/options for global settings. Use when building or refactoring a WordPress plugin custom post type that needs schema-driven metaboxes, repository persistence, and clear separation from site-wide options tabs.
metadata:
  author: code-soup
  version: "1.0"
  repository: https://github.com/code-soup/artifact
---

# Artifact

Structured custom-post data for WordPress plugins: schema-driven admin (metabox-schema), one JSON document per post, light list summaries in the excerpt, optional searchable meta — with entity and repository bases so REST and background jobs do not parse posts by hand.

## When to use

- Adding or refactoring a **custom post type** whose fields are edited through **metabox-schema** (Renderer + Validator).
- You want **entity + repository** boundaries (see mad-skills `wordpress-oop-patterns`) instead of ad hoc `get_post` + `json_decode` in REST or processors.
- **Site-wide settings** (tabs, API keys, defaults) should stay in **codesoup/options**, not in artifact CPT JSON.

## Dependencies

```bash
composer require codesoup/artifact codesoup/metabox-schema
# optional, for global settings only:
composer require codesoup/options
```

## Core classes

| Piece | Base class / interface |
|-------|-------------------------|
| Domain model | `CodeSoup\Artifact\Abstract_Entity` |
| Admin save cycle | `CodeSoup\Artifact\Abstract_Entity_Admin` |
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

- **Form/schema** — `MetaboxSchema\Validator` inside `Abstract_Entity_Admin::validate_before_save()`.
- **Domain** — concrete entity `validate_domain()` after `set_data()` (title/slug rules, cross-field logic).

## Related skills

- [code-soup/mad-skills](https://github.com/code-soup/mad-skills) — `wordpress-oop-patterns` (entity/repository), `creating-skills` (this layout).

## Best practices

- Keep **one** `metabox/schema.php` (or equivalent) as the single source of admin field definitions; pass the same array to Renderer and Validator.
- Use the **repository** in REST controllers and background processors; never duplicate persistence field mapping.
- Register hooks through `Hook_Registrar_Interface` and call `register()` once during plugin bootstrap.