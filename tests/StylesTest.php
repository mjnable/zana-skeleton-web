<?php

declare(strict_types=1);

namespace App\Tests;

use PHPUnit\Framework\TestCase;

/**
 * The website's styles follow the Zana UI/UX standard (2.42): every colour, size and space comes from the design
 * tokens in public/assets/tokens.css, and nothing is loaded from another site, so the Content-Security-Policy holds.
 * Change a value in tokens.css, or add a token there, rather than writing it in site.css.
 */
final class StylesTest extends TestCase
{
    public function testTheStylesUseOnlyTheDesignTokens(): void
    {
        $assets = dirname(__DIR__) . '/public/assets';
        $tokens = (string) file_get_contents("{$assets}/tokens.css");
        preg_match_all('/^\s*(--[a-z0-9-]+):/m', $tokens, $defined);

        foreach (glob("{$assets}/*.css") ?: [] as $file) {
            $css = (string) file_get_contents($file);
            $this->assertDoesNotMatchRegularExpression('#@import|url\(|https?://#i', $css, basename($file) . ': nothing from another site');
            if (basename($file) === 'tokens.css') {
                continue;
            }
            $this->assertSame(0, preg_match('/#[0-9a-f]{3,8}\b|\brgba?\(/i', $css), basename($file) . ': colours come from tokens.css');
            preg_match_all('/var\((--[a-z0-9-]+)\)/', $css, $used);
            $this->assertSame([], array_values(array_diff(array_unique($used[1]), $defined[1])), basename($file) . ': every token used is in tokens.css');
        }
    }

    /**
     * The standard's decoration rule (section 8, Decoration): no accent stripe along one edge of a card, tile, alert
     * or row, no glows and no gradient text. Show a state with a full border, a badge or a tint. A quote's rule and
     * the strokes that draw a glyph in ::before or ::after are not stripes; brand artwork (.art) may have a gradient.
     */
    public function testNoDecorationWithoutMeaning(): void
    {
        foreach (glob(dirname(__DIR__) . '/public/assets/*.css') ?: [] as $file) {
            $name = basename($file);
            preg_match_all('/([^{}]+)\{([^{}]*)\}/', (string) file_get_contents($file), $rules, PREG_SET_ORDER);
            foreach ($rules as [, $selector, $body]) {
                $selector = trim((string) preg_replace('#/\*.*?\*/|@media[^{]*$#s', '', $selector));
                $drawn = str_contains($selector, '::before') || str_contains($selector, '::after') || str_contains($selector, 'blockquote');
                if (!$drawn && preg_match('/border-(?:left|right|top|bottom|inline-start|inline-end|block-start|block-end)(?:-width)?:\s*(?:[2-9]|\d{2,})px/', $body) === 1) {
                    $this->fail("{$name}: {$selector} has a one-sided border wider than 1px");
                }
                if (preg_match('/inset\s+(-?\d+)(?:px)?\s+(-?\d+)(?:px)?\s+0(?:px)?(?!\s*-?\d)/', $body, $inset) === 1 && ($inset[1] !== '0' || $inset[2] !== '0')) {
                    $this->fail("{$name}: {$selector} draws a stripe with an inset shadow");
                }
                $this->assertDoesNotMatchRegularExpression('/background-clip:\s*text/', $body, "{$name}: {$selector} has gradient text");
                if (!str_starts_with($selector, '.art')) {
                    $this->assertDoesNotMatchRegularExpression('/gradient\(/', $body, "{$name}: {$selector} has a gradient; only brand artwork (.art) has one");
                }
            }
        }
    }
}
