<?php

namespace App\Filament\Resources\Datasets\Pages;

use App\Filament\Resources\Datasets\DatasetResource;
use App\Models\Dataset;
use App\Models\Skpd;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListDatasets extends ListRecords
{
    protected static string $resource = DatasetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        $tabs = [
            'semua' => Tab::make('Semua')
                ->badge(Dataset::count()),
        ];

        $skpds = Skpd::query()
            ->withCount('datasets')
            ->orderBy('code')
            ->get();

        foreach ($skpds as $skpd) {
            $key = $skpd->slug ?: 'skpd-' . $skpd->id;
            $label = $skpd->alias ?: $skpd->name;

            $tabs[$key] = Tab::make($label)
                ->modifyQueryUsing(fn(Builder $query) => $query->where('skpd_id', $skpd->id))
                ->badge($skpd->datasets_count);
        }

        return $tabs;
    }

    public function getDefaultActiveTab(): string | int | null
    {
        return 'semua';
    }
}
