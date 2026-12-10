# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Catalog books — ISBN, status, and other book fields. |
| `includes/acme_author/` | `acme_author` | Author records — display name and bio. |
| `includes/acme_review/` | `acme_review` | Reviews for a book — rating, text, and the linked book in schema. |

Each `includes/<post_type>/` folder uses the same filenames (text domain everywhere is `acme-books`):

| File | Responsibility |
|------|----------------|
| `Constants.php` | CPT slug, admin labels, and which field keys Artifact uses for list tables and search. |
| `Entity.php` | One saved item — read its fields from the post and enforce your rules on save. |
| `Admin.php` | wp-admin-only behavior for this type: save handling, metabox wiring, notices. Metabox Schema supplies the field UI when you use it. |
| `Repository.php` | How the rest of the plugin finds, lists, saves, and deletes items. |
| `metabox/schema.php` | Custom fields for this type's edit screen; Metabox Schema renders, sanitizes, and validates them on save. |

`acme-books.php` is the plugin entry point — it loads Composer and boots the service provider.

| File | Responsibility |
|------|----------------|
| `providers/Acme_Books_Service_Provider.php` | Boots the plugin: register CPTs on `init`, wire each Admin, then run the hook registrar. |