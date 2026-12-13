<?php

namespace App\Services\Cms;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

class CmsHtmlSanitizer
{
    private array $allowedTags = [
        'p', 'br',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'strong', 'b', 'em', 'i', 'u', 's',
        'sub', 'sup',
        'blockquote', 'pre', 'code',
        'ul', 'ol', 'li',
        'a', 'img', 'figure', 'figcaption',
        'hr',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'div', 'span',
    ];

    /**
     * Elements whose contents must also be removed.
     */
    private array $dangerousTags = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'form', 'input', 'button', 'textarea', 'select', 'option',
        'svg', 'math', 'template', 'noscript',
    ];

    /**
     * Sanitize article HTML while preserving CKEditor formatting and image sizes.
     */
    public function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);

        try {
            $document = new DOMDocument('1.0', 'UTF-8');

            $loaded = $document->loadHTML(
                '<?xml encoding="UTF-8">'
                . '<div id="cms-content">'
                . $html
                . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );

            if (!$loaded) {
                return '';
            }

            $xpath = new DOMXPath($document);
            $container = $xpath->query('//*[@id="cms-content"]')->item(0);

            if (!$container instanceof DOMNode) {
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

    /**
     * Recursively sanitize child nodes.
     */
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

            if (in_array($tag, $this->dangerousTags, true)) {
                $node->removeChild($child);
                continue;
            }

            if (!in_array($tag, $this->allowedTags, true)) {
                $this->sanitizeChildren($child);

                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }

                $node->removeChild($child);
                continue;
            }

            $this->sanitizeAttributes($child);
            $this->sanitizeChildren($child);
        }
    }

    /**
     * Sanitize attributes for each allowed element.
     */
    private function sanitizeAttributes(DOMElement $element): void
    {
        $tag = strtolower($element->tagName);

        $allowedAttributes = match ($tag) {
            'a' => ['href', 'title', 'target', 'rel', 'class', 'style'],
            'img' => ['src', 'alt', 'title', 'width', 'height', 'class', 'style'],
            'th', 'td' => [
                'colspan', 'rowspan', 'scope',
                'width', 'height', 'class', 'style',
            ],
            'table' => [
                'width', 'border', 'cellpadding', 'cellspacing',
                'class', 'style',
            ],
            'p', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'blockquote', 'pre', 'ul', 'ol', 'li',
            'figure', 'figcaption', 'div', 'span', 'tr' => [
                'class', 'style',
            ],
            default => [],
        };

        $attributes = [];

        foreach ($element->attributes as $attribute) {
            $attributes[] = $attribute->name;
        }

        foreach ($attributes as $attributeName) {
            if (!in_array(strtolower($attributeName), $allowedAttributes, true)) {
                $element->removeAttribute($attributeName);
            }
        }

        if ($tag === 'a') {
            $href = trim($element->getAttribute('href'));

            if (!$this->isSafeUrl($href, true)) {
                $element->removeAttribute('href');
            }

            if ($element->getAttribute('target') === '_blank') {
                $element->setAttribute('rel', 'noopener noreferrer');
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
                $value = trim($element->getAttribute($dimension));

                if ($value !== '' && !$this->isSafeDimension($value)) {
                    $element->removeAttribute($dimension);
                }
            }
        }

        if (in_array($tag, [
            'a', 'img', 'p',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
            'blockquote', 'pre', 'ul', 'ol', 'li',
            'figure', 'figcaption', 'div', 'span', 'tr',
            'th', 'td', 'table',
        ], true)) {
            $this->sanitizeClass($element);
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

            foreach (['width', 'height'] as $attribute) {
                $value = trim($element->getAttribute($attribute));

                if ($value !== '' && !$this->isSafeDimension($value)) {
                    $element->removeAttribute($attribute);
                }
            }
        }

        if ($tag === 'table') {
            foreach (['border', 'cellpadding', 'cellspacing'] as $attribute) {
                $value = $element->getAttribute($attribute);

                if (
                    $value !== ''
                    && (!ctype_digit($value) || (int) $value > 20)
                ) {
                    $element->removeAttribute($attribute);
                }
            }

            $width = trim($element->getAttribute('width'));

            if ($width !== '' && !$this->isSafeDimension($width)) {
                $element->removeAttribute('width');
            }
        }
    }

    /**
     * Preserve CKEditor image classes needed to recognize resized images on edit.
     */
    private function sanitizeClass(DOMElement $element): void
    {
        $class = trim($element->getAttribute('class'));

        if ($class === '') {
            return;
        }

        $allowedClasses = [
            'image',
            'image_resized',
            'image-style-align-left',
            'image-style-align-center',
            'image-style-align-right',
            'image-style-side',
            'image-inline',
            'image-block',
            'align-left',
            'align-center',
            'align-right',
            'align-none',
            'alignleft',
            'aligncenter',
            'alignright',
            'alignnone',
            'img-fluid',
            'image-resized',
            'wp-caption',
            'wp-caption-text',
        ];

        $classes = preg_split('/\s+/', $class) ?: [];
        $safeClasses = [];

        foreach ($classes as $className) {
            if (
                in_array($className, $allowedClasses, true)
                || preg_match(
                    '/^(?:wp-image-\d+|size-(?:thumbnail|medium|large|full))$/',
                    $className
                )
            ) {
                $safeClasses[] = $className;
            }
        }

        if ($safeClasses !== []) {
            $element->setAttribute(
                'class',
                implode(' ', array_unique($safeClasses))
            );
        } else {
            $element->removeAttribute('class');
        }
    }

    /**
     * Allow safe formatting styles and preserve CKEditor figure width percentages.
     */
    private function sanitizeStyle(DOMElement $element): void
    {
        $style = $element->getAttribute('style');

        if ($style === '') {
            return;
        }

        $allowedProperties = [
            'text-align',
            'vertical-align',
            'width',
            'height',
            'max-width',
            'min-width',
            'margin',
            'margin-left',
            'margin-right',
            'margin-top',
            'margin-bottom',
            'padding',
            'border',
            'border-width',
            'border-style',
            'border-color',
            'border-collapse',
            'background-color',
            'color',
            'font-size',
            'font-weight',
            'font-style',
            'text-decoration',
            'line-height',
        ];

        $safeDeclarations = [];

        foreach (explode(';', $style) as $declaration) {
            if (!str_contains($declaration, ':')) {
                continue;
            }

            [$property, $value] = array_map(
                'trim',
                explode(':', $declaration, 2)
            );

            $property = strtolower($property);
            $value = trim($value);

            if (
                !in_array($property, $allowedProperties, true)
                || !$this->isSafeCssValue($property, $value, $element)
            ) {
                continue;
            }

            $safeDeclarations[] = $property . ':' . $value;
        }

        if ($safeDeclarations !== []) {
            $element->setAttribute('style', implode(';', $safeDeclarations));
        } else {
            $element->removeAttribute('style');
        }
    }

    /**
     * Validate CSS values without dropping legitimate CKEditor resize values.
     */
    private function isSafeCssValue(
        string $property,
        string $value,
        DOMElement $element
    ): bool {
        if (
            $value === ''
            || preg_match('/[<>{}\\\\]|url\s*\(|expression\s*\(|!important/i', $value)
        ) {
            return false;
        }

        if ($property === 'width' || $property === 'max-width' || $property === 'min-width') {
            // CKEditor stores resize percentages on <figure>, e.g. width:50%.
            if (
                preg_match('/^(\d{1,4}(?:\.\d{1,2})?)(%|px|em|rem)$/i', $value, $matches)
            ) {
                $number = (float) $matches[1];
                $unit = strtolower($matches[2]);

                if ($unit === '%') {
                    return $number > 0 && $number <= 100;
                }

                return $number > 0 && $number <= 3000;
            }

            return $value === 'auto' || $value === 'none';
        }

        return match ($property) {
            'text-align' => in_array(
                strtolower($value),
                ['left', 'center', 'right', 'justify'],
                true
            ),

            'vertical-align' => in_array(
                strtolower($value),
                ['top', 'middle', 'bottom', 'baseline'],
                true
            ),

            'font-weight' => in_array(
                strtolower($value),
                [
                    'normal', 'bold', 'bolder', 'lighter',
                    '100', '200', '300', '400', '500',
                    '600', '700', '800', '900',
                ],
                true
            ),

            'font-style' => in_array(
                strtolower($value),
                ['normal', 'italic', 'oblique'],
                true
            ),

            'text-decoration' => in_array(
                strtolower($value),
                ['none', 'underline', 'line-through', 'overline'],
                true
            ),

            'border-collapse' => in_array(
                strtolower($value),
                ['collapse', 'separate'],
                true
            ),

            'border-style' => in_array(
                strtolower($value),
                ['none', 'solid', 'dotted', 'dashed', 'double'],
                true
            ),

            'color', 'background-color', 'border-color' => (bool) preg_match(
                '/^(#[0-9a-f]{3,8}|[a-z]{3,20}|rgba?\([\d\s.,%]+\))$/i',
                $value
            ),

            'height', 'font-size', 'line-height',
            'border-width', 'margin', 'margin-left', 'margin-right',
            'margin-top', 'margin-bottom', 'padding' => (bool) preg_match(
                '/^(?:auto|0|normal|\d{1,4}(?:\.\d{1,2})?(?:px|%|em|rem|pt|vh|vw))(?:\s+(?:auto|0|normal|\d{1,4}(?:\.\d{1,2})?(?:px|%|em|rem|pt|vh|vw))){0,3}$/i',
                $value
            ),

            'border' => (bool) preg_match(
                '/^(?:0|none|solid|dotted|dashed|double|\d{1,3}px|#[0-9a-f]{3,8}|[a-z]{3,20})(?:\s+(?:0|none|solid|dotted|dashed|double|\d{1,3}px|#[0-9a-f]{3,8}|[a-z]{3,20})){0,2}$/i',
                $value
            ),

            default => false,
        };
    }

    /**
     * Validate HTML width/height attributes.
     */
    private function isSafeDimension(string $value): bool
    {
        return (bool) preg_match(
            '/^(?:\d{1,4}(?:\.\d{1,2})?)(?:px|%)?$/i',
            $value
        );
    }

    /**
     * Validate link and image URLs.
     */
    private function isSafeUrl(string $url, bool $allowMailto): bool
    {
        if ($url === '' || preg_match('/[\x00-\x20\x7f]/', $url)) {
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

        return in_array(strtolower($scheme), $allowedSchemes, true);
    }
}