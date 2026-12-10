# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Catalog titles (ISBN, publication status). |
| `includes/acme_author/` | `acme_author` | People who write books (name, short bio). |
| `includes/acme_review/` | `acme_review` | Reader reviews tied to a book via `book_post_id` in the schema. |

Each `includes/<post_type>/` folder uses the same filenames (text domain everywhere is `acme-books`):

- **`Constants.php`** — post type slug, labels, which fields show on list screens, and which fields copy to meta for search and filters.
- **`Entity.php`** — the record for one post: load and save field data as JSON on the post, title and slug, plus rules that belong to your plugin logic.
- **`Admin.php`** — hooks and filters for this post type in wp-admin (save flow, metaboxes, notices, tweaks). On the Metabox Schema path, the base class handles field UI and validation; you extend it and add any extra admin behavior.
- **`Repository.php`** — how the rest of the plugin talks to storage: load one, load paged lists, save, and delete — without hand-parsing posts everywhere.
- **`metabox/schema.php`** — your custom field definitions for the edit screen (Metabox Schema).

Bootstrap sketch: `acme-books.php` loads the app; **`providers/Acme_Books_Service_Provider.php`** registers custom post types on `init`, calls each Admin to register hooks, and flushes the hook registrar when you use one.