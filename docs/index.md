# EasyAdminMarkdownBundle

This bundle adds a `MarkdownEditorField` to [EasyAdmin][easyadmin]. It turns a
plain textarea into a [EasyMDE][easymde] Markdown editor on the *new* and *edit*
pages, and renders the stored Markdown as sanitized HTML on the *detail* page.

## Documentation

* [Installation](#installation)
* [Basic usage](#basic-usage)
* [Field options](#field-options)
* [How the field integrates with EasyAdmin](#integration)
* [Customizing the appearance](#appearance)

<a name="installation"></a>

## Installation

See the [README](../README.md) for the full, step-by-step installation
instructions. In short:

```console
composer require clementtalleu/easyadmin-markdown-bundle
php bin/console importmap:require easymde/dist/easymde.min.js
php bin/console importmap:require easymde/dist/easymde.min.css
```

The field loads its own JavaScript and stylesheet from the bundle automatically,
so no `importmap.php` editing is required.

Optionally, install `league/commonmark` to render Markdown as HTML on the
*detail* page:

```console
composer require league/commonmark
```

<a name="basic-usage"></a>

## Basic usage

```php
use ClementTalleu\EasyAdminMarkdownBundle\Field\MarkdownEditorField;

public function configureFields(string $pageName): iterable
{
    yield MarkdownEditorField::new('content', 'Article body')
        ->setNumOfRows(20);
}
```

<a name="field-options"></a>

## Field options

| Method | Description |
|---|---|
| `setNumOfRows(int $rows)` | Initial editor height, in rows, when empty. Throws `\InvalidArgumentException` for values below 1. |
| `setEasyMdeConfig(array $config)` | Any [EasyMDE option][easymde-config]; JSON-encoded and passed to the editor. |
| `renderAsHtml(bool $render = true)` | Force or disable HTML rendering on the *detail* page. |

### Default EasyMDE configuration

The bundle applies these defaults (all overridable via `setEasyMdeConfig()`):

| Option | Default | Why |
|---|---|---|
| `spellChecker` | `false` | EasyMDE's built-in checker is English-only and often noisy. |
| `status` | `false` | Hides the bottom status bar for a cleaner look. |
| `autoDownloadFontAwesome` | `false` | EasyAdmin already bundles an icon set. |

<a name="integration"></a>

## How the field integrates with EasyAdmin

The field follows the exact pattern used by EasyAdmin's own `TextEditorField`:

* The Symfony form type (`MarkdownEditorType`, extending `TextareaType`) exposes
  the configuration as `data-*` attributes on the textarea.
* The bundle ships a self-initializing JavaScript module
  (`assets/markdown-editor.js`), loaded through AssetMapper only on form pages.
  It does not depend on a Stimulus application running on the admin.
* The module mirrors EasyAdmin's Trix integration: it keeps the textarea in
  sync, reproduces the HTML5 `required` validation for the hidden textarea, and
  applies the configured number of rows through a CSP-safe `<style>` element.

<a name="appearance"></a>

## Customizing the appearance

On the *detail* page, rendered Markdown is wrapped in a
`<div class="ea-markdown-content">` element. Raw Markdown (when HTML rendering
is disabled) is wrapped in `<pre class="ea-markdown-source">`. Target these
classes from your admin stylesheet to fine-tune the rendering.

[easyadmin]: https://github.com/EasyCorp/EasyAdminBundle
[easymde]: https://github.com/Ionaru/easy-markdown-editor
[easymde-config]: https://github.com/Ionaru/easy-markdown-editor#configuration
