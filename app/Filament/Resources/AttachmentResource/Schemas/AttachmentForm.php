<?php

declare(strict_types=1);

namespace Modules\Cms\Filament\Resources\AttachmentResource\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component as SchemaComponent;
use Filament\Schemas\Components\Utilities\Get;
use Modules\Cms\Enums\AttachmentDiskEnum;
use Modules\Xot\Filament\Resources\Schemas\XotBaseResourceForm;

class AttachmentForm extends XotBaseResourceForm
{
    /**
     * @return array<int|string, SchemaComponent>
     */
    public function getFormSchema(): array
    {
        return [
            'title' => TextInput::make('title')->required(),
            'slug' => TextInput::make('slug')->required(),
            'description' => Textarea::make('description'),
            'disk' => Select::make('disk')->options(
                // Coppie valore => etichetta: con la classe lo stato diventa un enum, che il modello su file e
                // `->disk()` qui sotto non accettano (500 al salvataggio, #1315).
                collect(AttachmentDiskEnum::cases())
                    ->mapWithKeys(static fn (AttachmentDiskEnum $disk): array => [
                        $disk->value => $disk->getLabel(),
                    ])
                    ->all(),
            )->required(),
            'attachment' => FileUpload::make('attachment')
                ->directory('attachments')
                // niente ->preserveFilenames(): il nome scelto dal client su un disco servito dal web permette di caricare un .php eseguibile (audit DCP-181, B-1)
                ->maxSize(10240)
                // Tipi della collezione media del modello Attachment, senza SVG:
                // il disco e' selezionabile e include public_html, dove un SVG
                // servito dal web esegue script (audit BO 2026-12-26).
                ->acceptedFileTypes([
                    'application/pdf',
                    'application/msword',
                    'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                    'application/vnd.ms-excel',
                    'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    'application/zip',
                    'image/jpeg',
                    'image/png',
                    'image/gif',
                ])
                ->multiple(false)
                ->downloadable()
                ->openable()
                ->disk(fn (Get $get) => $get('disk')),
        ];
    }
}
