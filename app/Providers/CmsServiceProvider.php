<?php

declare(strict_types=1);

namespace Modules\Cms\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Str;
use Modules\Cms\View\Components\Foot;
use Modules\Cms\View\Components\Head;
use Modules\Cms\View\Components\Page;
use Modules\Xot\Actions\File\FixPathAction;
use Modules\Xot\Datas\XotData;
use Modules\Xot\Providers\XotBaseServiceProvider;
use Webmozart\Assert\Assert;

class CmsServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'Cms';

    public XotData $xot;

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[\Override]
    public function boot(): void
    {
        parent::boot();

        // Keep the canonical CMS contract deterministic in optimized/native
        // bundles where filesystem component discovery may be unavailable.
        Blade::component('page', Page::class);
        Blade::component('cms::head', Head::class);
        Blade::component('cms::foot', Foot::class);

        $this->xot = XotData::make();

        if ($this->xot->register_pub_theme) {
            $this->registerNamespaces('pub_theme');

            // $this->registerThemeConfig('pub_theme');
            // $this->registerThemeLivewireComponents();

            return;
        }

        // FolioVoltServiceProvider monta le pagine del tema anche dove il dominio non registra il tema
        // (config/it/quaeris): la home e /auth/login arrivano da li', nel layout di UI. Senza le traduzioni
        // del tema quelle pagine mostravano chiavi grezze («pub_theme::auth.actions.login.label») nel
        // titolo e nei testi (#1315, story 6215). Solo le traduzioni: viste e componenti restano spenti.
        $this->loadTranslationsFrom(
            app(FixPathAction::class)->execute(base_path('Themes/'.$this->xot->pub_theme.'/lang')),
            'pub_theme',
        );
    }

    /**
     * Register the service provider.
     */
    #[\Override]
    public function register(): void
    {
        parent::register();

        $this->xot = XotData::make();

        // Verifica che la configurazione di LaravelLocalization sia caricata
        // NOTA: La configurazione è già gestita dal modulo Lang
        // if (!config()->has('laravellocalization.supportedLocales')) {
        //     $this->mergeConfigFrom(__DIR__.'/../config/laravellocalization.php', 'laravellocalization');
        // }

        Config::set('view.compiled_extension', self::compiledViewExtension($this->xot->register_pub_theme, $this->xot->pub_theme));

        if ($this->xot->register_pub_theme) {
            Assert::isArray($paths = config('view.paths'));
            $theme_path = app(FixPathAction::class)
                ->execute(base_path('Themes/'.$this->xot->pub_theme.'/resources/views'));
            $paths = array_merge([$theme_path], $paths);
            Config::set('view.paths', $paths);
            Config::set('livewire.view_path', $theme_path.'/livewire');
            Config::set('livewire.class_namespace', 'Themes\\'.$this->xot->pub_theme.'\Http\Livewire');

            // $this->registerFolio();
        }
    }

    /**
     * Estensione delle viste compilate, diversa per tema: `<x-layouts.main>` si risolve in file diversi secondo il
     * tema del dominio, ma la cartella e' condivisa. Con lo stesso nome il primo dominio decideva per tutti. Stessa
     * cartella, quindi `view:clear` continua a pulire ogni tema.
     */
    public static function compiledViewExtension(bool $registersTheme, string $theme): string
    {
        return $registersTheme ? Str::slug($theme).'.php' : 'php';
    }

    public function registerNamespaces(string $theme_type): void
    {
        $xot = $this->xot;

        Assert::string($theme = $xot->{$theme_type}, __FILE__.':'.__LINE__.' - '.class_basename(self::class));
        $theme_path = 'Themes/'.$theme;
        $resource_path = $theme_path.'/resources';
        $lang_dir = app(FixPathAction::class)->execute(base_path($theme_path.'/lang'));

        $theme_dir = app(FixPathAction::class)->execute(base_path($resource_path.'/views'));
        $viewFactory = app('view');
        if (is_object($viewFactory) && method_exists($viewFactory, 'addNamespace')) {
            $viewFactory->addNamespace($theme_type, $theme_dir);
        }
        $this->loadTranslationsFrom($lang_dir, $theme_type);

        $componentViewPath = app(FixPathAction::class)
            ->execute(base_path($resource_path.'/views/components'));

        Blade::anonymousComponentPath($componentViewPath);
        // Prefisso esplicito (<x-pub_theme::layouts.guest>): senza, un componente omonimo di un modulo registrato
        // prima (es. UI layouts.guest) vince su quello del tema. anonymousComponentNamespace() vuole
        // (directory dei view, prefisso) e qui riceveva gli argomenti invertiti, quindi il prefisso non esisteva.
        Blade::anonymousComponentPath($componentViewPath, $theme_type);
    }
}
