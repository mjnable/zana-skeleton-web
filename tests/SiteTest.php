<?php

declare(strict_types=1);

namespace App\Tests;

use App\Bootstrap;
use Zana\Core\ApplicationBuilder;
use Zana\Testing\ApplicationTestCase;

final class SiteTest extends ApplicationTestCase
{
    protected function createApplicationBuilder(): ApplicationBuilder
    {
        return Bootstrap::builder(dirname(__DIR__))
            ->withEnvironment('testing')
            ->withConfiguration(['security.secret' => str_repeat('t', 64), 'cache.default' => 'memory', 'cache.stores.memory' => ['driver' => 'array']]);
    }

    public function testTheRootFollowsTheBrowserLanguage(): void
    {
        $this->browser()->get('/', headers: ['Accept-Language' => 'fr-FR,fr;q=0.9'])->assertRedirect('/fr');
        $this->browser()->get('/', headers: ['Accept-Language' => 'de'])->assertRedirect('/en');
    }

    public function testPagesExistInBothLanguagesWithTheirMetadata(): void
    {
        $this->browser()->get('/en/about')
            ->assertOk()
            ->assertSelector('h1', 'About us')
            ->assertSelector('title', 'About us | My website')
            ->assertSelector('link[rel=canonical][href="http://127.0.0.1:8080/en/about"]')
            ->assertSelector('link[rel=alternate][hreflang=fr][href="http://127.0.0.1:8080/fr/a-propos"]');

        $this->browser()->get('/fr/a-propos')
            ->assertOk()
            ->assertHeader('Content-Language', 'fr')
            ->assertSelector('h1', 'À propos')
            ->assertSelector('a.language[href="/locale/en?to=%2Fen%2Fabout"]', 'English');
    }

    public function testTheLanguageSwitcherRemembersTheChoice(): void
    {
        $response = $this->browser()->get('/locale/fr?to=/fr/a-propos')->assertRedirect('/fr/a-propos');

        $this->assertStringStartsWith('locale=fr;', $response->header('Set-Cookie'));
    }

    public function testAssetsAreVersioned(): void
    {
        $this->browser()->get('/en')
            ->assertSelector('link[rel=stylesheet][href^="/assets/site.css?v="]')
            ->assertSelector('link[rel=stylesheet][href^="/assets/tokens.css?v="] + link[rel=stylesheet][href^="/assets/site.css?v="]');   // the design tokens first (2.42)
    }

    /**
     * The theme switch (2.43, the UI/UX standard, section 6): the system setting by default, Light or Dark by choice.
     * theme.js applies a saved choice in <head>, before the stylesheets and without defer, so the page never flashes
     * the other theme; the switch, hidden without JavaScript, is a menu of three radio items.
     */
    public function testVisitorsCanChooseTheTheme(): void
    {
        $this->browser()->get('/en')
            ->assertSelector('head > script[src^="/assets/theme.js?v="]:not([defer]):not([async]) + link[rel=stylesheet][href^="/assets/tokens.css?v="]')
            ->assertSelector('head > script[src^="/assets/theme-switch.js?v="][defer]')
            ->assertSelector('nav > .theme-switch[hidden] > button.theme-switch__button[aria-haspopup="menu"][aria-expanded="false"][aria-controls="theme-menu"]', 'Theme')
            ->assertSelector('#theme-menu[role="menu"][hidden] > li:nth-child(1) > [role="menuitemradio"][data-theme-value="system"][aria-checked="true"]', 'System')
            ->assertSelector('#theme-menu > li:nth-child(2) > [role="menuitemradio"][data-theme-value="light"][aria-checked="false"]', 'Light')
            ->assertSelector('#theme-menu > li:nth-child(3) > [role="menuitemradio"][data-theme-value="dark"][aria-checked="false"]', 'Dark');
        $this->browser()->get('/fr')->assertSelector('#theme-menu [data-theme-value="dark"]', 'Sombre');

        $assets = dirname(__DIR__) . '/public/assets';
        $this->assertStringContainsString("localStorage.getItem('theme')", (string) file_get_contents("{$assets}/theme.js"));
        $this->assertStringContainsString("const KEY = 'theme';", (string) file_get_contents("{$assets}/theme-switch.js"), 'the switch saves under the key theme.js reads');
    }

    public function testResponsesCarrySecurityHeaders(): void
    {
        $this->browser()->get('/en')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY');
    }

    public function testMissingPagesAreTranslated(): void
    {
        $this->browser()->get('/fr/nulle-part')->assertStatus(404)->assertSelector('h1', 'Erreur 404');
    }
}
