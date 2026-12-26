<?php

namespace Tests\Feature;

use App\Support\TimingReports;
use Illuminate\Contracts\Foundation\MaintenanceMode;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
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
            ->assertSee(__('home.hero.title', [], 'es'))
            ->assertSee('Descargar Basalt')
            ->assertSee('En desarrollo temprano')
            ->assertSee('Saltar al contenido')
            ->assertSee(config('basalt.minecraft.bedrock'))
            ->assertSee(__('home.timings.title', [], 'es'))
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

    #[DataProvider('spanishPages')]
    public function test_each_page_is_spanish_for_a_spanish_browser(string $path, string $spanish, string $english): void
    {
        $this->fakeGitHub();

        $this->get($path, self::SPANISH)->assertOk()->assertSee($spanish)->assertDontSee($english);
    }

    public static function spanishPages(): array
    {
        return [
            'projects' => ['/projects', 'Proyectos de Basalt', 'Basalt projects'],
            'server' => ['/projects/server', 'Su objetivo es comportarse como vanilla, bugs incluidos', 'It aims to behave like vanilla, bugs included'],
            'proxy' => ['/projects/proxy', 'Envía a cada jugador al servidor que toca', 'Send each player to the right server'],
            'server releases' => ['/projects/server/builds', 'Historial de versiones', 'Release history'],
            'proxy releases' => ['/projects/proxy/builds', 'Historial de versiones', 'Release history'],
            'plugins' => ['/plugins', 'Próximamente', 'Coming Soon'],
            'donations' => ['/donate', 'Apoya el desarrollo de Basalt', 'Support Basalt development'],
        ];
    }

    public function test_release_dates_follow_the_locale(): void
    {
        $this->fakeGitHub();

        $this->get('/projects/server/builds', self::SPANISH)->assertSee('1 abr. 2026');
        $this->get('/projects/server/builds', ['Accept-Language' => 'en'])->assertSee('1 Apr 2026');
    }

    public function test_the_donation_form_stays_spanish_after_an_update(): void
    {
        app()->setLocale('es');
        $form = Livewire::test('donate-amounts');

        app()->setLocale('en');
        $form->set('amount', 25)
            ->assertSee('Tu avatar junto a tu nombre')
            ->assertSee("Donar 25\u{00A0}€ al mes")
            ->set('frequency', 'once')
            ->assertSee('Una donación única');
    }

    public function test_not_found_pages_are_spanish_even_under_the_documentation(): void
    {
        foreach (['/no-such-page', '/docs/server/no-such-page'] as $path) {
            $this->get($path, self::SPANISH)
                ->assertNotFound()
                ->assertSee('<html lang="es"', false)
                ->assertSee('Aquí solo hay basalto.')
                ->assertSee('data-copy="Copiar"', false)
                ->assertDontSee('<main id="content"  lang="en"', false);
        }
    }

    public function test_the_maintenance_page_is_spanish(): void
    {
        // Faked in the container: the application is never really taken down.
        $this->app->instance(MaintenanceMode::class, new class implements MaintenanceMode
        {
            public function activate(array $payload): void {}

            public function deactivate(): void {}

            public function active(): bool
            {
                return true;
            }

            public function data(): array
            {
                return ['status' => 503];
            }
        });

        $this->get('/', self::SPANISH)
            ->assertStatus(503)
            ->assertSee('<html lang="es"', false)
            ->assertSee('Volvemos pronto.');
    }

    public function test_the_server_error_page_is_translated(): void
    {
        app()->setLocale('es');

        $this->assertStringContainsString('Algo ha fallado.', view('errors.500')->render());
    }

    public function test_the_timings_pages_are_translated(): void
    {
        Storage::fake('local');
        $key = TimingReports::store((string) json_encode(['format' => TimingReports::FORMAT, 'version' => 3]));
        $days = TimingReports::RETENTION_DAYS;

        foreach (['en' => ['Timings report', 'Open a timings report', "Reports are kept for $days days."], 'es' => ['Informe de timings', 'Abrir un informe de timings', "Los informes se guardan durante $days días."]] as $locale => [$title, $openTitle, $retention]) {
            $headers = ['Accept-Language' => $locale];

            $report = $this->get("/timings/$key", $headers)->assertOk()->assertSee("<title>$title - Basalt</title>", false)->assertSee($retention);
            $open = $this->get('/timings', $headers)->assertOk()->assertSee("<title>$openTitle - Basalt</title>", false);

            foreach ([$report, $open] as $page) {
                $this->assertSame(1, preg_match('/data-strings="([^"]*)"/', $page->getContent(), $match));
                $strings = json_decode(html_entity_decode($match[1], ENT_QUOTES), true);

                $this->assertSame(trans('timings.viewer', [], $locale), $strings);
                $this->assertSame(array_keys(Arr::dot(trans('timings.viewer', [], 'en'))), array_keys(Arr::dot($strings)));
            }
        }
    }

    public function test_the_timings_viewer_and_its_strings_match(): void
    {
        preg_match_all("/\\b(?:tr|etr|rich)\\('([\\w.]+)'/", file_get_contents(resource_path('js/timings.js')), $matches);

        $used = array_unique($matches[1]);
        $defined = array_keys(Arr::dot(trans('timings.viewer', [], 'en')));
        sort($used);
        sort($defined);

        $this->assertSame($defined, $used);
    }

    private function fakeGitHub(): void
    {
        Cache::flush();

        Http::fake(['api.github.com/*' => Http::response([[
            'tag_name' => 'v26.3.1',
            'published_at' => '2026-04-01T12:00:00Z',
            'assets' => [],
        ]]), '*' => Http::response([], 500)]);
    }
}
