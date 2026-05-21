<?php

namespace App\Filament\Resources\Skpds;

use App\Filament\Resources\Skpds\Pages\CreateSkpd;
use App\Filament\Resources\Skpds\Pages\EditSkpd;
use App\Filament\Resources\Skpds\Pages\ListSkpds;
use App\Filament\Resources\Skpds\Schemas\SkpdForm;
use App\Filament\Resources\Skpds\Tables\SkpdsTable;
use App\Models\Skpd;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SkpdResource extends Resource
{
    protected static ?string $model = Skpd::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::BuildingOffice;

    protected static ?string $recordTitleAttribute = 'Skpd';
    protected static ?string $navigationLabel = 'Organisasi';
    protected static ?string $pluralModelLabel = 'Organisasi';
    protected static ?string $modelLabel = 'Organisasi';
    protected static ?string $slug = 'organisasi';

    public static function form(Schema $schema): Schema
    {
        return SkpdForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SkpdsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSkpds::route('/'),
            'create' => CreateSkpd::route('/create'),
            'edit' => EditSkpd::route('/{record}/edit'),
        ];
    }
}
