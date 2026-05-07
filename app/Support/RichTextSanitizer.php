<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use Illuminate\Support\Str;

class RichTextSanitizer
{
    private array $allowedTags = [
        'a', 'blockquote', 'br', 'code', 'div', 'em', 'figcaption', 'figure', 'h1', 'h2', 'h3', 'h4',
        'h5', 'h6', 'hr', 'iframe', 'img', 'li', 'mark', 'ol', 'p', 'pre', 's', 'span', 'strong', 'sub',
        'sup', 'table', 'tbody', 'td', 'th', 'thead', 'tr', 'u', 'ul',
    ];

    private array $allowedAttributes = [
        'a' => ['href', 'target', 'rel', 'title', 'class'],
        'blockquote' => ['class'],
        'code' => ['class'],
        'div' => ['class', 'data-align', 'data-float'],
        'figure' => ['class', 'data-align', 'data-float', 'data-width'],
        'figcaption' => ['class'],
        'h1' => ['class'],
        'h2' => ['class'],
        'h3' => ['class'],
        'h4' => ['class'],
        'h5' => ['class'],
        'h6' => ['class'],
        'iframe' => ['src', 'allowfullscreen', 'title', 'class'],
        'img' => ['src', 'alt', 'title', 'width', 'height', 'class', 'data-align', 'data-float', 'data-width', 'style'],
        'li' => ['class', 'data-checked'],
        'ol' => ['class'],
        'p' => ['class'],
        'pre' => ['class'],
        'span' => ['class', 'data-mention-id', 'data-mention-label'],
        'table' => ['class'],
        'tbody' => ['class'],
        'td' => ['colspan', 'rowspan', 'class'],
        'th' => ['colspan', 'rowspan', 'class'],
        'thead' => ['class'],
        'tr' => ['class'],
        'ul' => ['class'],
    ];

    public function sanitize(?string $html): string
    {
        if (blank($html)) {
            return '';
        }

        $document = new DOMDocument();
        @$document->loadHTML('<?xml encoding="utf-8" ?>'.$html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $this->sanitizeNode($document);

        return trim($document->saveHTML() ?: '');
    }

    private function sanitizeNode(DOMNode $node): void
    {
        if (! $node->hasChildNodes()) {
            return;
        }

        foreach (iterator_to_array($node->childNodes) as $child) {
            if (! $child instanceof DOMElement) {
                continue;
            }

            if (! in_array($child->tagName, $this->allowedTags, true)) {
                $child->parentNode?->removeChild($child);
                continue;
            }

            $this->sanitizeAttributes($child);
            $this->sanitizeNode($child);
        }
    }

    private function sanitizeAttributes(DOMElement $element): void
    {
        $allowed = $this->allowedAttributes[$element->tagName] ?? [];

        foreach (iterator_to_array($element->attributes) as $attribute) {
            $name = $attribute->name;
            $value = trim($attribute->value);

            if (! in_array($name, $allowed, true)) {
                $element->removeAttribute($name);
                continue;
            }

            if (in_array($name, ['href', 'src'], true) && ! $this->isSafeUrl($value, $element->tagName)) {
                $element->removeAttribute($name);
                continue;
            }

            if ($name === 'class') {
                $element->setAttribute('class', Str::of($value)->replaceMatches('/[^A-Za-z0-9\-\_\s:]/', '')->trim()->toString());
                continue;
            }

            if ($name === 'style') {
                $style = $this->sanitizeStyle($value, $element->tagName);

                if ($style === '') {
                    $element->removeAttribute('style');
                    continue;
                }

                $element->setAttribute('style', $style);
            }
        }
    }

    private function sanitizeStyle(string $value, string $tagName): string
    {
        if ($tagName !== 'img') {
            return '';
        }

        $allowedProperties = [
            'width' => '/^(100|[1-9]?\d)%$/',
            'max-width' => '/^100%$/',
            'height' => '/^auto$/',
            'float' => '/^(left|right|none)$/',
            'display' => '/^block$/',
            'margin' => '/^(0 auto|0 1rem 1rem 0|0 0 1rem 1rem)$/',
            'margin-left' => '/^auto$/',
            'margin-right' => '/^auto$/',
        ];

        $sanitized = [];

        foreach (explode(';', $value) as $declaration) {
            [$property, $styleValue] = array_pad(explode(':', $declaration, 2), 2, null);

            if ($property === null || $styleValue === null) {
                continue;
            }

            $property = Str::of($property)->lower()->trim()->toString();
            $styleValue = Str::of($styleValue)->lower()->trim()->replaceMatches('/\s+/', ' ')->toString();

            if (! isset($allowedProperties[$property])) {
                continue;
            }

            if (! preg_match($allowedProperties[$property], $styleValue)) {
                continue;
            }

            $sanitized[] = "{$property}:{$styleValue}";
        }

        return implode(';', $sanitized);
    }

    private function isSafeUrl(string $value, string $tagName): bool
    {
        if ($tagName === 'iframe') {
            return str_contains($value, 'youtube.com') || str_contains($value, 'youtu.be');
        }

        return Str::startsWith($value, ['http://', 'https://', 'mailto:', 'tel:', '/', '#', 'data:image/']);
    }
}
