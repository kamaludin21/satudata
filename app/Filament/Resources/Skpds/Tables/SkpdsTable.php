<?php

namespace App\Filament\Resources\Skpds\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{ActionGroup, DeleteAction, EditAction};

class SkpdsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('index')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('code')
                    ->label('Kode'),
                TextColumn::make('name')
                    ->label('Nama'),
                TextColumn::make('alias')
                    ->label('Alias'),
            ])
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make()
                ])
            ]);
    }
}
