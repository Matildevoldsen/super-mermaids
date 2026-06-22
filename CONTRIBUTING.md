# Contributing

## Standards

- Keep this package as the stable Mermaid API layer for NativePHP Markdown renderers.
- Do not add fake controls or mock rendering behavior.
- Keep files focused and under 300 lines.
- Treat Mermaid source as untrusted text.
- Prefer native renderers before web fallbacks.

## Local Setup

Use a Composer path repository from a NativePHP host app:

```json
{
  "repositories": [
    {
      "type": "path",
      "url": "packages/nativephp-mermaid",
      "options": { "symlink": true }
    }
  ]
}
```

```bash
composer require tilly/nativephp-mermaid:*
composer dump-autoload
```

## Validation

Before opening a PR:

```bash
vendor/bin/pint --dirty
php artisan test
php artisan native:plugin:validate packages/nativephp-mermaid
```

If Markdown integration changes, also validate Super Markdown and capture iOS and Android screenshots.

## Renderer Contributions

Renderer work must include:

- Clear platform support notes.
- A streaming fallback for incomplete diagrams.
- Zoom or fit-to-screen behavior for completed diagrams.
- Tests for option normalization and service provider registration.
- Native screenshots for iOS and Android.

## Web Fallback Rules

A WebView fallback is acceptable only for rendered diagram preview, not Markdown rendering. It must be isolated, non-navigable, and unable to execute arbitrary remote content.

## Releases

Update the README when options, defaults, or renderer behavior changes.
