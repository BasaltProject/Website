<?php

namespace Tests\Feature;

use Illuminate\Support\Arr;
use Tests\TestCase;

class TranslationsTest extends TestCase
{
    private const SPANISH = ['Accept-Language' => 'es-ES,es;q=0.9'];

    /** Every string of a locale, keyed as "file.dotted.key". */
    private function strings(string $locale): array
    {
        $strings = [];

        foreach (glob(lang_path($locale.'/*.php')) as $file) {
            $strings += Arr::dot(require $file, basename($file, '.php').'.');
        }

        ksort($strings);

        return $strings;
    }

    private function placeholders(string $string): array
    {
        preg_match_all('/:[a-z_]+/', $string, $matches);
        sort($matches[0]);

        return $matches[0];
    }

    public function test_every_locale_is_complete(): void
    {
        $english = $this->strings('en');
        $this->assertNotEmpty($english);

        foreach (array_keys(config('basalt.locales')) as $locale) {
            $strings = $this->strings($locale);

            $this->assertSame(array_keys($english), array_keys($strings), $locale);

            foreach ($strings as $key => $string) {
                $this->assertIsString($string, "$locale $key");
                $this->assertNotSame('', trim($string), "$locale $key");
                $this->assertSame($this->placeholders($english[$key]), $this->placeholders($string), "$locale $key");
            }
        }
    }

    public function test_the_home_page_is_english_by_default(): void
    {
        $this->get('/')
            ->assertSee('<title>A Minecraft server rewritten from scratch - Basalt</title>', false)
            ->assertSee('Download Basalt')
            ->assertSee('Early development')
            ->assertSee('data-copy="Copy"', false);
    }

    public function test_the_home_page_is_spanish_for_a_spanish_browser(): void
    {
        $this->get('/', self::SPANISH)
            ->assertSee('<title>Un servidor de Minecraft reescrito desde cero - Basalt</title>', false)
            ->assertSee("<span class=\"text-crimson\">desde\u{00A0}cero.</span>", false)
            ->assertSee('Descargar Basalt')
            ->assertSee('En desarrollo temprano')
            ->assertSee('Saltar al contenido')
            ->assertSee('Bedrock ('.config('basalt.minecraft.bedrock').')')
            ->assertSee('data-copy="Copiar"', false)
            ->assertDontSee('Download Basalt')
            ->assertDontSee('home.hero');
    }

    public function test_descriptions_follow_the_route_and_fall_back_to_the_default(): void
    {
        $this->get('/projects/server', self::SPANISH)
            ->assertSee('<meta name="description" content="Descarga Basalt Server:', false);

        $this->get('/no-such-page')
            ->assertSee('<meta name="description" content="Basalt is a Minecraft server and proxy', false);
    }

    public function test_documentation_keeps_english_copy_labels(): void
    {
        foreach (['/docs', '/docs/server/introduction'] as $path) {
            $this->get($path, self::SPANISH)
                ->assertSee('data-copy="Copy"', false)
                ->assertSee('data-copy-label="Copy code to clipboard"', false);
        }
    }
}
