<?php

namespace App\Filament\Resources\Datasets\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\{ActionGroup, DeleteAction, EditAction};
use Filament\Tables\Filters\SelectFilter;

class DatasetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('index')
                    ->label('No.')
                    ->rowIndex(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->wrap()
                    ->searchable(),
                TextColumn::make('skpd.alias')
                    ->label('SKPD')
                    ->limit(50)
                    ->toggleable(),
                TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->date('d F Y, H:i')
                    ->suffix(' WIB')
                    ->sortable()
                    ->toggleable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label('Dipublikasikan Pada')
                    ->date('d F Y, H:i')
                    ->suffix(' WIB')
                    ->sortable()
                    ->toggleable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('skpd')
                    ->label('SKPD')
                    ->relationship('skpd', 'alias')
                    ->native(false)
                    ->multiple()
                    ->preload(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                ActionGroup::make([
                    EditAction::make(),
                    DeleteAction::make()
                ])
            ]);
    }
}
