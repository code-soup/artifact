# Acme Books example (documentation)

Fictional WordPress plugin showing how **codesoup/artifact** can back three related custom post types in one package. These files are stubs for reading and copying — wire Composer autoloading and `codesoup/metabox-schema` in a real host plugin.

| Folder | Post type | Role |
|--------|-----------|------|
| `includes/acme_book/` | `acme_book` | Catalog titles (ISBN, publication status). |
| `includes/acme_author/` | `acme_author` | People who write books (name, short bio). |
| `includes/acme_review/` | `acme_review` | Reader reviews tied to a book via `book_post_id` in the schema. |

Each `includes/<post_type>/` folder uses the same filenames (text domain everywhere is `acme-books`):

| File | Responsibility |
|------|----------------|
| `Constants.php` | Post type slug, labels, which fields show on list screens, and which fields copy to meta for search and filters. |
| `Entity.php` | The record for one post: load and save field data as JSON on the post, title and slug, plus rules that belong to your plugin logic. |
| `Admin.php` | Hooks and filters for this post type in wp-admin (save flow, metaboxes, notices, tweaks). On the Metabox Schema path, the base class handles field UI and validation; you extend it and add any extra admin behavior. |
| `Repository.php` | How the rest of the plugin talks to storage: load one, load paged lists, save, and delete — without hand-parsing posts everywhere. |
| `metabox/schema.php` | Custom field definitions for the edit screen (Metabox Schema). |

`acme-books.php` loads the app.

| File | Responsibility |
|------|----------------|
| `providers/Acme_Books_Service_Provider.php` | Register custom post types on `init`, call each Admin to register hooks, and flush the hook registrar when you use one. |