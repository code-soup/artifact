# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Catalog titles (ISBN, publication status). |
| `includes/acme_author/` | `acme_author` | People who write books (name, short bio). |
| `includes/acme_review/` | `acme_review` | Reader reviews tied to a book via `book_post_id` in the schema. |

Each `includes/<post_type>/` folder uses the same filenames (text domain everywhere is `acme-books`):

- **`Constants.php`** — post type slug, admin labels, which fields appear on list tables, which fields copy to meta for search
- **`Entity.php`** — one record: load/save JSON on the post, title and slug, your own validation rules
- **`Admin.php`** — where you register hooks and filters for this post type (edit screen, save flow, admin notices). With Metabox Schema, the base class handles the metabox UI and validation; you extend it and add any extra admin behavior here.
- **`Repository.php`** — get one post, get lists, save, delete
- **`metabox/schema.php`** — field definitions for the edit screen (Metabox Schema path)

Bootstrap sketch: `acme-books.php` and **`providers/Acme_Books_Service_Provider.php`** — on plugin setup: register post types and hook up each Admin class.