# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Books in the catalog — what you sell or list, including ISBN and publication status. |
| `includes/acme_author/` | `acme_author` | Authors — who wrote the books, with a display name and short bio. |
| `includes/acme_review/` | `acme_review` | Reader reviews — text and rating for one book, linked to that book in the schema. |

Each `includes/<post_type>/` folder uses the same filenames (text domain everywhere is `acme-books`):

| File | Responsibility |
|------|----------------|
| `Constants.php` | Everything that defines this custom post type as a WordPress type — the internal name, admin labels, and the few settings Artifact needs so list screens and search know which data to use. |
| `Entity.php` | Owns one item's data and rules when loading from a post and when saving back. |
| `Admin.php` | Everything that only runs in wp-admin for this type — save handling, metabox wiring, notices, and any other screen tweaks. With Metabox Schema, the base class covers the field UI and validation; your subclass adds the rest. |
| `Repository.php` | The single place for the plugin to find, list, save, or remove items — so other code does not parse posts by hand. |
| `metabox/schema.php` | Where you declare the edit-screen fields (Metabox Schema). |

`acme-books.php` is the plugin entry point — it loads Composer and boots the service provider.

| File | Responsibility |
|------|----------------|
| `providers/Acme_Books_Service_Provider.php` | Wires the plugin together at startup — registers post types when WordPress initializes, connects each Admin, and runs the hook registrar when you use one. |