<?php

namespace App\Filament\Resources\Skpds\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class SkpdForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('name')
                    ->autosize()
                    ->rows(1)
                    ->label('Nama Institusi')
                    ->helperText('Maks: 300 Karakter')
                    ->maxLength(300)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->required(),
                TextInput::make('slug')
                    ->label('Slug')
                    ->placeholder('Slug')
                    ->helperText('Maks: 320 Karakter')
                    ->maxLength(320)
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->readOnly()
                    ->required(),
                Textarea::make('alias')
                    ->autosize()
                    ->rows(1)
                    ->label('Alias/Akronim')
                    ->helperText('Maks: 50 Karakter')
                    ->maxLength(50),
                TextInput::make('code')
                    ->label('Kode Instansi')
                    ->helperText('Maks: 50 Karakter')
                    ->required()
                    ->maxLength(50),

            ]);
    }
}
