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
}
