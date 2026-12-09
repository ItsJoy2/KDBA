<?php

namespace App\Services\Cms;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

class CmsHtmlSanitizer
{
    private array $allowedTags = [
        'p',
        'br',
        'h1',
        'h2',
        'h3',
        'h4',
        'h5',
        'h6',
        'strong',
        'b',
        'em',
        'i',
        'u',
        's',
        'blockquote',
        'ul',
        'ol',
        'li',
        'a',
        'img',
        'figure',
        'figcaption',
        'hr',
        'table',
        'thead',
        'tbody',
        'tr',
        'th',
        'td',
        'div',
        'span',
    ];

    public function clean(?string $html): string
    {
        if (!$html) {
            return '';
        }

        $previous = libxml_use_internal_errors(true);

        try {
            $document = new DOMDocument('1.0', 'UTF-8');

            $document->loadHTML(
                '<?xml encoding="UTF-8">'
                . '<div id="cms-content">'
                . $html
                . '</div>',
                LIBXML_HTML_NOIMPLIED
                | LIBXML_HTML_NODEFDTD
            );

            $xpath = new DOMXPath($document);

            $container = $xpath->query(
                '//*[@id="cms-content"]'
            )->item(0);

            if (!$container) {
                return '';
            }

            $this->sanitizeChildren($container);

            $result = '';

            foreach ($container->childNodes as $child) {
                $result .= $document->saveHTML($child);
            }

            return $result;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
    }

    private function sanitizeChildren(DOMNode $node): void
    {
        $children = [];

        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if (!$child instanceof DOMElement) {
                if ($child->nodeType === XML_COMMENT_NODE) {
                    $node->removeChild($child);
                }

                continue;
            }

            $tag = strtolower($child->tagName);

            if (!in_array($tag, $this->allowedTags, true)) {
                $this->sanitizeChildren($child);

                while ($child->firstChild) {
                    $node->insertBefore(
                        $child->firstChild,
                        $child
                    );
                }

                $node->removeChild($child);

                continue;
            }

            $this->sanitizeAttributes($child);

            $this->sanitizeChildren($child);
        }
    }

    private function sanitizeAttributes(DOMElement $element): void
    {
        $tag = strtolower($element->tagName);

        $allowedAttributes = match ($tag) {
            'a' => ['href', 'title', 'target', 'rel'],
            'img' => [
                'src',
                'alt',
                'width',
                'height',
                'class',
                'style',
            ],
            'figure', 'div', 'span' => [
                'class',
                'style',
            ],
            'th', 'td' => [
                'colspan',
                'rowspan',
            ],
            default => [],
        };

        $attributes = [];

        foreach ($element->attributes as $attribute) {
            $attributes[] = $attribute->name;
        }

        foreach ($attributes as $attributeName) {
            if (!in_array($attributeName, $allowedAttributes, true)) {
                $element->removeAttribute($attributeName);
            }
        }

        if ($tag === 'a') {
            $href = trim($element->getAttribute('href'));

            if (!$this->isSafeUrl($href, true)) {
                $element->removeAttribute('href');
            }

            $target = $element->getAttribute('target');

            if ($target === '_blank') {
                $element->setAttribute(
                    'rel',
                    'noopener noreferrer'
                );
            } else {
                $element->removeAttribute('target');
                $element->removeAttribute('rel');
            }
        }

        if ($tag === 'img') {
            $src = trim($element->getAttribute('src'));

            if (!$this->isSafeUrl($src, false)) {
                $element->removeAttribute('src');
            }

            foreach (['width', 'height'] as $dimension) {
                $value = $element->getAttribute($dimension);

                if (
                    $value !== ''
                    && !preg_match('/^\d{1,4}(?:px|%)?$/', $value)
                ) {
                    $element->removeAttribute($dimension);
                }
            }

            $class = $element->getAttribute('class');

            $allowedClasses = [
                'align-left',
                'align-center',
                'align-right',
                'img-fluid',
            ];

            $classes = array_intersect(
                preg_split('/\s+/', trim($class)) ?: [],
                $allowedClasses
            );

            if ($classes) {
                $element->setAttribute(
                    'class',
                    implode(' ', $classes)
                );
            } else {
                $element->removeAttribute('class');
            }

            $this->sanitizeStyle($element);
        }

        if (in_array($tag, ['figure', 'div', 'span'], true)) {
            $class = $element->getAttribute('class');

            $allowedClasses = [
                'align-left',
                'align-center',
                'align-right',
                'image-resized',
            ];

            $classes = array_intersect(
                preg_split('/\s+/', trim($class)) ?: [],
                $allowedClasses
            );

            if ($classes) {
                $element->setAttribute(
                    'class',
                    implode(' ', $classes)
                );
            } else {
                $element->removeAttribute('class');
            }

            $this->sanitizeStyle($element);
        }

        if (in_array($tag, ['th', 'td'], true)) {
            foreach (['colspan', 'rowspan'] as $attribute) {
                $value = $element->getAttribute($attribute);

                if (
                    $value !== ''
                    && (
                        !ctype_digit($value)
                        || (int) $value < 1
                        || (int) $value > 20
                    )
                ) {
                    $element->removeAttribute($attribute);
                }
            }
        }
    }

    private function sanitizeStyle(DOMElement $element): void
    {
        $style = $element->getAttribute('style');

        if ($style === '') {
            return;
        }

        $allowed = [];

        foreach (explode(';', $style) as $declaration) {
            if (!str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = array_map(
                'trim',
                explode(':', $declaration, 2)
            );

            $property = strtolower($property);

            if (!in_array(
                $property,
                ['width', 'height', 'text-align', 'margin'],
                true
            )) {
                continue;
            }

            if ($property === 'text-align') {
                if (!in_array(
                    $value,
                    ['left', 'center', 'right', 'justify'],
                    true
                )) {
                    continue;
                }
            } elseif ($property === 'margin') {
                if (!preg_match(
                    '/^(?:auto|0|\d{1,4}(?:px|%)?)(?:\s+(?:auto|0|\d{1,4}(?:px|%)?)){0,3}$/',
                    $value
                )) {
                    continue;
                }
            } elseif (!preg_match(
                '/^\d{1,4}(?:px|%)$/',
                $value
            )) {
                continue;
            }

            $allowed[] = $property . ':' . $value;
        }

        if ($allowed) {
            $element->setAttribute(
                'style',
                implode(';', $allowed)
            );
        } else {
            $element->removeAttribute('style');
        }
    }

    private function isSafeUrl(
        string $url,
        bool $allowMailto
    ): bool {
        if ($url === '') {
            return false;
        }

        if (preg_match('/[\x00-\x20\x7f]/', $url)) {
            return false;
        }

        if (str_starts_with($url, '//')) {
            return false;
        }

        $scheme = parse_url($url, PHP_URL_SCHEME);

        if ($scheme === null) {
            return str_starts_with($url, '/')
                && !str_starts_with($url, '//')
                && !str_starts_with($url, '/\\');
        }

        $allowedSchemes = ['http', 'https'];

        if ($allowMailto) {
            $allowedSchemes[] = 'mailto';
            $allowedSchemes[] = 'tel';
        }

        return in_array(
            strtolower($scheme),
            $allowedSchemes,
            true
        );
    }
}
