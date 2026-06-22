# Super Mermaids

NativePHP mobile support package for Mermaid diagram options used by streamed Markdown renderers.

This package currently provides the shared PHP configuration and service provider used by Super Markdown. The Markdown renderer can display Mermaid fences as native-safe code with a preview toggle and room for platform renderers.

## Current Scope

- `MermaidOptions` normalization for Markdown renderers.
- NativePHP plugin registration.
- Renderer/theme props shared by Markdown and future Mermaid renderers.
- No fake diagram API and no remote service calls.

The first shipped preview path is intentionally conservative: Mermaid source can be typed and shown safely. Full native diagram rendering should land behind this package API without changing Markdown Blade usage.

## Requirements

- PHP 8.4 or newer.
- Laravel with `nativephp/mobile`.
- A NativePHP app using Super Markdown for Markdown fence rendering.

## Installation

```bash
composer require tilly/nativephp-mermaid
```

For local development:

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

Then:

```bash
composer require tilly/nativephp-mermaid:*
```

## NativePHP Registration

Register the plugin in `app/Providers/NativeServiceProvider.php`:

```php
use Tilly\NativephpMermaid\MermaidServiceProvider;

public function plugins(): array
{
    return [
        MermaidServiceProvider::class,
    ];
}
```

When used with Super Markdown, register both packages:

```php
use Tilly\NativephpCmarkMarkdown\CmarkMarkdownServiceProvider;
use Tilly\NativephpMermaid\MermaidServiceProvider;

public function plugins(): array
{
    return [
        MermaidServiceProvider::class,
        CmarkMarkdownServiceProvider::class,
    ];
}
```

## Markdown Usage

```blade
<native:cmark-markdown
    :source="$markdown"
    mermaid-renderer="beautiful"
    mermaid-light-theme="neutral"
    mermaid-dark-theme="dark"
    mermaid-beautiful-light-theme="github-light"
    mermaid-beautiful-dark-theme="github-dark" />
```

Then stream normal Mermaid fences:

````markdown
```mermaid
flowchart TD
    A[User opens app] --> B{Authenticated?}
    B -->|Yes| C[Load dashboard]
    B -->|No| D[Show login screen]
```
````

## Options

| Option | Default | Description |
| --- | --- | --- |
| `mermaid-renderer` | `beautiful` | Preferred renderer mode. |
| `mermaid-light-theme` | `neutral` | Generic light theme. |
| `mermaid-dark-theme` | `dark` | Generic dark theme. |
| `mermaid-beautiful-light-theme` | `github-light` | Beautiful renderer light theme. |
| `mermaid-beautiful-dark-theme` | `github-dark` | Beautiful renderer dark theme. |

## Renderer Roadmap

Future renderer work should keep this package as the stable API layer:

- iOS: evaluate native Mermaid Swift renderers such as Beautiful Mermaid Swift.
- Android: evaluate native parsers first; use a tightly scoped WebView fallback only if needed for diagram rendering.
- Keep code view available during streaming because incomplete Mermaid source often cannot render.
- Provide tap-to-preview and zoom behavior for completed diagrams.

## Development

```bash
composer dump-autoload
php artisan native:plugin:list
php artisan native:plugin:validate packages/nativephp-mermaid
php artisan test
```

## Security

Mermaid source should be treated as untrusted text. Do not execute arbitrary scripts from diagram definitions. If a WebView fallback is introduced later, it must be sandboxed and limited to diagram rendering only.

## License

MIT
