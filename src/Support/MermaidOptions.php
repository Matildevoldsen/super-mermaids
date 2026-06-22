<?php

declare(strict_types=1);

namespace Tilly\NativephpMermaid\Support;

final readonly class MermaidOptions
{
    public function __construct(
        public string $renderer,
        public string $lightTheme,
        public string $darkTheme,
        public string $beautifulLightTheme,
        public string $beautifulDarkTheme,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     */
    public static function fromAttributes(array $attributes): self
    {
        return new self(
            renderer: self::renderer($attributes['mermaid-renderer'] ?? $attributes['mermaidRenderer'] ?? 'beautiful'),
            lightTheme: self::string($attributes['mermaid-light-theme'] ?? $attributes['mermaidLightTheme'] ?? 'neutral'),
            darkTheme: self::string($attributes['mermaid-dark-theme'] ?? $attributes['mermaidDarkTheme'] ?? 'dark'),
            beautifulLightTheme: self::string($attributes['mermaid-beautiful-light-theme'] ?? $attributes['mermaidBeautifulLightTheme'] ?? 'github-light'),
            beautifulDarkTheme: self::string($attributes['mermaid-beautiful-dark-theme'] ?? $attributes['mermaidBeautifulDarkTheme'] ?? 'github-dark'),
        );
    }

    /**
     * @return array<string, string>
     */
    public function toProps(): array
    {
        return [
            'mermaid_renderer' => $this->renderer,
            'mermaid_light_theme' => $this->lightTheme,
            'mermaid_dark_theme' => $this->darkTheme,
            'mermaid_beautiful_light_theme' => $this->beautifulLightTheme,
            'mermaid_beautiful_dark_theme' => $this->beautifulDarkTheme,
        ];
    }

    private static function renderer(mixed $value): string
    {
        $renderer = strtolower(self::string($value));

        return in_array($renderer, ['beautiful', 'vanilla', 'code'], true) ? $renderer : 'beautiful';
    }

    private static function string(mixed $value): string
    {
        $string = trim((string) $value);

        return $string === '' ? 'default' : $string;
    }
}
