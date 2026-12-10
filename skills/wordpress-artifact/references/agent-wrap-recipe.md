# Agent workflow: wire one artifact post type

Use this checklist per custom post type in a host plugin (e.g. **Acme Books** / `acme_book`). All class names are examples; keep neutral fiction in user-facing copy.

## 1. Composer packages

```bash
composer require codesoup/artifact
```

**Recommended (typical Code Soup admin UI):**

```bash
composer require codesoup/metabox-schema
```

Declare a VCS repository for metabox-schema if needed (see artifact README).

**Optional:** `composer require codesoup/options` when the plugin has global settings tabs (not per-record CPT data).

**Without metabox-schema:** stop before steps 4–5; use entity + repository from step 3 onward and implement your own save/UI that sets `post_content` / `post_excerpt` via the entity or `Repository::save()`.

## 2. Register CPT + constants class

Create a constants class implementing `CodeSoup\Artifact\Contracts\Entity_Constants_Interface`:

- `POST_TYPE` — registered slug.
- `SCHEMA_VERSION` — integer stored in JSON.
- `searchable_meta_map()` — meta key → document field key.
- `list_snapshot_keys()` — fields encoded to `post_excerpt`.
- `get_labels()` — `post_type_singular`, `post_type_plural`.
- `CAPABILITY_EDIT` on the interface (override in class if needed).

Register the post type on `init` from a service provider.

## 3. Concrete entity

Extend `Abstract_Entity`:

- `from_array()` / `set_data()` — map validated schema input to `$this->data`.
- `generate_title()` / `generate_slug()` — presentation for `wp_posts`.
- `to_list_snapshot()` — usually `pick_data_keys( Constants::list_snapshot_keys() )`.
- `get_searchable_meta()` — map document fields to meta keys from `searchable_meta_map()`.
- `validate_domain()` — invariants not expressible in schema alone.

## 4. Single schema source (recommended metabox path)

When using **codesoup/metabox-schema**, add `includes/book/metabox/schema.php` (or your entity path) as the **custom fields definition schema** — the single source of field definitions for that post type. Return the metabox-schema field array from that file; require it from admin; do not duplicate field definitions elsewhere. Metabox Schema consumes this array on the recommended integration path (Renderer for the edit screen, Validator on save).

## 5. Concrete admin (recommended metabox path)

Requires **codesoup/metabox-schema**. Extend `Abstract_Entity_Admin`:

- Inject `Hook_Registrar_Interface` + `Plugin_Context_Interface`.
- `get_metabox_schema()` — return the schema array from step 4.
- `build_entity_from_validated()` — `Book::from_array( $validated, [ 'post_id' => (int) ( $postarr['ID'] ?? 0 ) ] )`.
- Call `register_hooks()` during admin bootstrap; call `$hooks->register()` globally.

Edit-screen rendering uses `MetaboxSchema\Renderer`; field sanitization and validation on save use `MetaboxSchema\Validator` (already wired in the abstract admin).

## 6. Repository

Extend `Abstract_Entity_Repository`:

- `get_entity_class()` / `get_constants_class()`.
- Use `find_for_list()` for admin tables (excerpt-first hydration by default).
- Use `save( $entity )` when REST or CLI creates/updates outside the classic post editor filter (admin save still sets content/excerpt in `wp_insert_post_data`).

## 7. Service provider

Implement `Hook_Registrar_Interface` registration in a provider:

- Register CPT, admin hooks, REST routes.
- REST controllers and queue processors depend on **repository + entity**, not raw JSON in `post_content`.

## 8. options vs artifact CPT

| Concern | Package |
|---------|---------|
| Global plugin settings, multi-tab options pages | `codesoup/options` |
| Repeatable domain records (books, licenses, deployments) | `codesoup/artifact` CPT + entity |

Do not store site-wide configuration inside artifact JSON documents unless it is truly per-record data.