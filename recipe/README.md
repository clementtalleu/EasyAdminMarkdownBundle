# Symfony Flex recipe

This directory contains the [Symfony Flex][flex] recipe for the bundle. It is
**not** part of the Composer package; it is meant to be submitted to the
[`symfony/recipes-contrib`][recipes-contrib] repository so that the bundle is
configured automatically on installation.

## What the recipe does

- Registers the bundle in `config/bundles.php`.
- Declares the `easyadmin-markdown` / `markdown-editor` Composer aliases.
- Prints post-install instructions (installing the EasyMDE importmap entries and
  the optional `league/commonmark` package).

The EasyMDE importmap entries declared in [`assets/package.json`](../assets/package.json)
(`symfony.importmap`) are picked up automatically by Symfony Flex when the
package is installed in an AssetMapper-based application.

## How to submit it

Copy `manifest.json` into the recipes-contrib repository under:

```
clementtalleu/easyadmin-markdown-bundle/1.0/manifest.json
```

Then open a pull request, following the
[recipes-contrib contribution guidelines][recipes-contrib].

[flex]: https://symfony.com/doc/current/setup/flex.html
[recipes-contrib]: https://github.com/symfony/recipes-contrib
