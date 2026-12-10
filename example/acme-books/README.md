# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Catalog titles (ISBN, publication status). |
| `includes/acme_author/` | `acme_author` | People who write books (name, short bio). |
| `includes/acme_review/` | `acme_review` | Reader reviews tied to a book via `book_post_id` in the schema. |

Each folder uses the same filenames: `Constants.php`, `Entity.php`, `Admin.php`, `Repository.php`, and `metabox/schema.php`. Text domain everywhere is `acme-books`. Bootstrap sketch: `acme-books.php` and `providers/Acme_Books_Service_Provider.php`, which registers all three types on `init` and calls each `Admin::register_hooks()` for the Metabox Schema edit screen.