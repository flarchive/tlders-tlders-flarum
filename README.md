# TLDers Domain Prices for Flarum

Adds a `[tlders]` BBCode that shows the cheapest registrars for any TLD, with live prices from [TLDers.com](https://www.tlders.com/widget).

```
[tlders]com[/tlders]
[tlders limit=5 theme=dark show=register,renew].co.uk[/tlders]
```

| Attribute | Values | Default |
|-----------|--------|---------|
| `limit`   | 1 to 10 registrars | 5 |
| `theme`   | `light`, `dark`, `auto` | `auto` |
| `show`    | comma list of `register`, `renew`, `transfer` | all |

The BBCode renders a placeholder; a small script loads `https://www.tlders.com/embed.js`, which turns it into a self-resizing iframe. No API key, settings or database changes. The script re-runs as you navigate, since Flarum is a single-page app.

## Install

```
composer require tlders/domain-prices
php flarum extension:enable tlders-domain-prices
php flarum cache:clear
```

(Until the package is on Packagist, add this repository with `composer config repositories.tlders vcs https://github.com/TLDers/tlders-flarum` first.)

Tested on Flarum 1.x (PHP 8.5): BBCode parsing, attribute limits, escaping of bad input, and the script bundle. The widget loading inside a live browser page was not exercised.

Prices are provided by TLDers.com; registrar links may be affiliate links. License: GPL-2.0-only.
