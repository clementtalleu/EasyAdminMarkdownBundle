# Demo application

A minimal EasyAdmin application used to develop and showcase the
`MarkdownEditorField`. It is excluded from the Composer package (see
[`.gitattributes`](../.gitattributes)).

## Running it

From the repository root:

```console
# 1. Install dependencies (including dev/demo dependencies)
composer install

# 2. Download the EasyMDE assets declared in demo/importmap.php
php demo/bin/console importmap:install

# 3. Create the SQLite database and its schema
php demo/bin/console doctrine:schema:create

# 4. Publish the bundled (EasyAdmin) assets
php demo/bin/console assets:install demo/public

# 5. Start the built-in web server
php -S 127.0.0.1:8000 -t demo/public demo/public/router.php
```

Then open <http://127.0.0.1:8000/admin> and head to the **Articles** section.
Click **Add Article** (or edit an existing one) to use the Markdown editor.

> The EasyMDE importmap entries are already declared in `demo/importmap.php`.
> If you start from scratch, add them with:
> `php demo/bin/console importmap:require easymde/dist/easymde.min.js easymde/dist/easymde.min.css`

## What it contains

- `src/Kernel.php` — a micro-kernel wiring FrameworkBundle, TwigBundle, Doctrine,
  Security, EasyAdmin and this bundle.
- `src/Entity/Article.php` — a single demo entity with a `content` text field.
- `src/Controller/DashboardController.php` and `ArticleCrudController.php` — the
  EasyAdmin dashboard and CRUD controller using `MarkdownEditorField`.
