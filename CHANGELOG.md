# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Added

- `MarkdownEditorField` for EasyAdmin, powered by EasyMDE.
- `MarkdownEditorType` form type forwarding the EasyMDE configuration and the
  number of rows as `data-*` attributes.
- Server-side, sanitized Markdown-to-HTML rendering on the *detail* page via
  `league/commonmark` (optional), with a graceful plain-text fallback.
- `ea_markdown_to_html` Twig filter.
- Self-initializing JavaScript editor delivered through AssetMapper.
- Support for PHP 8.2+, Symfony 7.x/8.x and EasyAdmin 4.x/5.x.

[Unreleased]: https://github.com/clementtalleu/easyadmin-markdown-bundle/commits/main
