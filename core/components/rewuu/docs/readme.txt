# Rewuu Feedback Forms for MODX

![Rewuu Feedback Forms](assets/icon-512x512.png)

A MODX Revolution snippet that puts a [Rewuu](https://rewuu.com) feedback form link on any page, template, or chunk.

Rewuu is AI customer feedback software. Every Rewuu form has one link, for example `https://rewuu.com/f/delivery`.

## Requirements

- MODX Revolution 3.x (also structured for 2.8+)
- A published Rewuu feedback form (copy its link from the form page)

## Install

1. Download the latest `rewuu-1.0.0-pl.transport.zip` from [GitHub Releases](https://github.com/madashti23/rewuu-modx-extra/releases).
2. In the MODX Manager, open **Extras → Installer**.
3. Click **Download Extras**, upload the transport zip, and install **Rewuu Feedback Forms**.
4. Clear the cache.

The installer creates the `rewuu` namespace and the `Rewuu` category, and registers the `rewuuFeedback` snippet.

## Use

Place this tag in a template, chunk, or resource:

```html
[[rewuuFeedback? &form=`delivery`]]
```

`&form` accepts either the short code from a Rewuu form link (`delivery`) or the full link (`https://rewuu.com/f/delivery`). The output is a link that opens the form in a new tab.

### Snippet properties

| Property | Default | Description |
|---|---|---|
| `&form` | *(required)* | Rewuu form code, or the full `https://rewuu.com/f/<code>` link. |
| `&label` | `Share your feedback` | Text shown on the button or link. |
| `&style` | `button` | `button` or `link`. |
| `&class` | *(empty)* | Extra CSS class(es) to add to the output element. |

Example with a text link:

```html
[[rewuuFeedback? &form=`https://rewuu.com/f/delivery` &label=`Tell us what you think` &style=`link`]]
```

The default button is self-styled, so it works without a stylesheet. To style it yourself, target `.rewuu-feedback` and `.rewuu-feedback--button`.

### Why a link and not an iframe?

Rewuu forms are full pages that are designed to open in their own tab. Rewuu responds with `X-Frame-Options: SAMEORIGIN`, so a third-party page cannot display a form inside an iframe. This snippet therefore renders a call-to-action link — a reliable embed that works without a backend.

## Build

The repository contains two builders:

- `_build/build.transport.php` — the standard MODX `modPackageBuilder` script. Set `MODX_CORE_PATH` in `_build/build.config.php` and run it from the repo root.
- `_build/build-offline.php` — builds the same `.transport.zip` without a MODX installation. This is useful for CI and is what produced the release artifact.

```bash
php -l core/components/rewuu/snippets/rewuuFeedback.php
php _build/build-offline.php
```

The zip is written to `dist/rewuu-1.0.0-pl.transport.zip`.

## Tests

`tests/snippet-test.php` exercises the snippet with sample properties. It needs no MODX installation:

```bash
php tests/snippet-test.php
```

## License

MIT — see [LICENSE](LICENSE).
