<?php

namespace Tests\Feature;

use Livewire\Livewire;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    private const SPANISH = ['Accept-Language' => 'es-MX,es;q=0.9'];

    public function test_english_is_the_default(): void
    {
        $this->get('/')->assertOk()->assertSee('<html lang="en"', false)->assertSee('content="en_US"', false);
    }

    public function test_the_browser_language_is_used(): void
    {
        $this->get('/', self::SPANISH)->assertSee('<html lang="es"', false)->assertSee('content="es_ES"', false);
    }

    public function test_an_unsupported_language_gets_english(): void
    {
        $this->get('/', ['Accept-Language' => 'fr-FR,fr;q=0.9'])->assertSee('<html lang="en"', false);
    }

    public function test_the_cookie_beats_the_browser(): void
    {
        $this->withUnencryptedCookie('locale', 'en')->get('/', self::SPANISH)->assertSee('<html lang="en"', false);
    }

    public function test_an_invalid_cookie_is_ignored(): void
    {
        $this->withUnencryptedCookie('locale', 'xx')->get('/', self::SPANISH)->assertSee('<html lang="es"', false);
    }

    public function test_choosing_a_language_stores_it_and_goes_back(): void
    {
        $this->from('http://localhost/docs?q=plugins')->get('/language/es')
            ->assertStatus(302)
            ->assertRedirect('http://localhost/docs?q=plugins')
            ->assertPlainCookie('locale', 'es');
    }

    public function test_choosing_a_language_never_leaves_the_site_or_loops(): void
    {
        foreach (['https://example.com/docs', 'http://localhost.example.com/', 'http://localhost/language/en'] as $previous) {
            $this->from($previous)->get('/language/es')->assertRedirect(route('home'));
        }
    }

    public function test_an_unknown_language_is_not_found(): void
    {
        $this->get('/language/xx')->assertNotFound()->assertCookieMissing('locale');
    }

    public function test_the_not_found_page_of_an_unknown_url_is_localised(): void
    {
        $this->get('/no-such-page', self::SPANISH)->assertNotFound()->assertSee('<html lang="es"', false);
    }

    public function test_documentation_content_is_marked_as_english(): void
    {
        foreach (['/docs', '/docs/server/introduction'] as $path) {
            $this->get($path, self::SPANISH)->assertSee('<main id="content"  lang="en"', false);
        }

        $this->get('/', self::SPANISH)->assertDontSee('<main id="content"  lang="en"', false);
    }

    public function test_a_livewire_update_keeps_the_locale(): void
    {
        app()->setLocale('es');
        $search = Livewire::test('docs-search');

        app()->setLocale('en');
        $search->set('query', 'plugins');

        $this->assertSame('es', $search->snapshot['memo']['locale']);
        $this->assertSame('es', app()->getLocale());
    }

    public function test_robots_keeps_crawlers_off_the_language_switch(): void
    {
        $this->get('/robots.txt')->assertSee('Disallow: /language/');
    }
}
