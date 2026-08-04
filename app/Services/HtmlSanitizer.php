<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

class HtmlSanitizer
{
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u',
        'ul', 'ol', 'li', 'blockquote',
        'h2', 'h3', 'h4',
        'a', 'code', 'pre',
    ];

    public function sanitize(?string $html): ?string
    {
        if (blank($html)) {
            return $html;
        }

        if (! class_exists(DOMDocument::class)) {
            return $this->sanitizeWithoutDom($html);
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);

        $document->loadHTML(
            '<?xml encoding="utf-8" ?><div id="it360ai-root">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD,
        );

        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new DOMXPath($document);

        /** @var DOMElement $element */
        foreach (iterator_to_array($xpath->query('//*') ?: []) as $element) {
            if ($element->getAttribute('id') === 'it360ai-root') {
                continue;
            }

            if (! in_array(strtolower($element->tagName), self::ALLOWED_TAGS, true)) {
                $this->unwrap($element);

                continue;
            }

            foreach (iterator_to_array($element->attributes) as $attribute) {
                $name = strtolower($attribute->name);

                if ($element->tagName === 'a' && in_array($name, ['href', 'title'], true)) {
                    continue;
                }

                $element->removeAttribute($attribute->name);
            }

            if ($element->tagName === 'a') {
                $href = trim($element->getAttribute('href'));

                if (! $this->isSafeHref($href)) {
                    $element->removeAttribute('href');
                } elseif (preg_match('/^https?:\/\//i', $href)) {
                    $element->setAttribute('rel', 'noopener noreferrer nofollow');
                    $element->setAttribute('target', '_blank');
                }
            }
        }

        $root = $document->getElementById('it360ai-root');

        if (! $root) {
            return '';
        }

        $output = '';

        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }


    private function sanitizeWithoutDom(string $html): string
    {
        $html = preg_replace('/<(script|style|iframe|object|embed|form|input|button|textarea|select)[^>]*>.*?<\/\1>/is', '', $html) ?? '';
        $html = strip_tags($html, '<p><br><strong><b><em><i><u><ul><ol><li><blockquote><h2><h3><h4><a><code><pre>');

        return trim((string) preg_replace_callback(
            '/<([a-z0-9]+)\b([^>]*)>/i',
            function (array $matches): string {
                $tag = strtolower($matches[1]);

                if ($tag !== 'a') {
                    return '<' . $tag . '>';
                }

                if (! preg_match('/\bhref\s*=\s*(["\'])(.*?)\1/is', $matches[2], $hrefMatch)) {
                    return '<a>';
                }

                $href = html_entity_decode(trim($hrefMatch[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8');

                if (! $this->isSafeHref($href)) {
                    return '<a>';
                }

                $escaped = htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                $external = preg_match('/^https?:\/\//i', $href) === 1;

                return $external
                    ? '<a href="' . $escaped . '" target="_blank" rel="noopener noreferrer nofollow">'
                    : '<a href="' . $escaped . '">';
            },
            $html,
        ));
    }

    private function isSafeHref(string $href): bool
    {
        if ($href === '') {
            return false;
        }

        return str_starts_with($href, '/')
            || str_starts_with($href, '#')
            || preg_match('/^(https?:|mailto:)/i', $href) === 1;
    }

    private function unwrap(DOMNode $node): void
    {
        $parent = $node->parentNode;

        if (! $parent) {
            return;
        }

        while ($node->firstChild) {
            $parent->insertBefore($node->firstChild, $node);
        }

        $parent->removeChild($node);
    }
}
