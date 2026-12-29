<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Clusters\Appearance\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Exceptions\Halt;
use Illuminate\Support\Arr;
use Modules\Cms\Actions\SaveFooterConfigAction;
use Modules\Cms\Datas\FooterData;
use Modules\Cms\Filament\Clusters\Appearance;
use Modules\Tenant\Actions\Config\GetTenantConfigValueAction;
use Modules\Xot\Actions\Filament\Block\GetViewBlocksOptionsByTypeAction;
use Modules\Xot\Filament\Pages\XotBasePage;
use Modules\Xot\Filament\Traits\SuperAdminOnlyTrait;
use Webmozart\Assert\Assert;

/**
 * Page class for managing footer appearance settings.
 *
 * @property Schema $form
 */
class Footer extends XotBasePage
{
    use SuperAdminOnlyTrait;

    /**
     * Dati dominio footer (tenant config), separati dallo stato form Livewire.
     */
    public ?FooterData $footerData = null;

    /**
     * @var array<string, mixed>
     */
    public array $data = [];

    protected static ?string $cluster = Appearance::class;

    protected static ?int $navigationSort = 2;

    /**
     * Initialize the page and fill the form state.
     */
    public function mount(): void
    {
        $this->fillForms();
    }

    /**
     * Define the form schema.
     */
    public function schema(Schema $schema): Schema
    {
        $options = app(GetViewBlocksOptionsByTypeAction::class)->execute('footer', false);

        return $schema
            ->components([
                Section::make('background')->description(__('cms::footer.sections.background.description'))->schema([
                    ColorPicker::make('background_color'),
                    ColorPicker::make('overlay_color'),
                    // Solo immagini raster: il file finisce su un disco servito dal web, dove HTML e SVG eseguono script.
                    FileUpload::make('background')
                        ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/gif', 'image/webp'])
                        ->maxSize(5120)
                        ->columnSpanFull(),
                ])->columns(2),
                Section::make('layout')->description(__('cms::footer.sections.layout.description'))->schema([
                    Select::make('view')->options($options),
                ]),
            ])
            ->statePath('data');
    }

    /**
     * Update footer data and save it to the configuration.
     */
    public function updateData(): void
    {
        try {
            $data = FooterData::from($this->form->getState());

            app(SaveFooterConfigAction::class)->execute($data);

            Notification::make()
                ->title(static::trans('messages.saved'))
                ->success()
                ->send();
        } catch (Halt $exception) {
            Notification::make()
                ->title(static::trans('messages.error'))
                ->danger()
                ->body($exception->getMessage())
                ->persistent()
                ->send();
        }
    }

    /**
     * Fill the form with initial data.
     */
    protected function fillForms(): void
    {
        $appearanceConfig = app(GetTenantConfigValueAction::class)->execute('appearance');
        Assert::isArray($appearanceConfig);

        $footerConfig = Arr::get($appearanceConfig, 'footer', []);
        Assert::isArray($footerConfig);

        $this->footerData = FooterData::from($footerConfig);
        /** @var array<string, mixed> */
        $form_fill = $this->footerData->toArray();
        $this->form->fill($form_fill);
    }

    /**
     * Get form actions for updating the footer settings.
     *
     * @return array<Action>
     */
    protected function getUpdateFormActions(): array
    {
        return [
            Action::make('updateAction')->submit('updateData'),
        ];
    }
}
