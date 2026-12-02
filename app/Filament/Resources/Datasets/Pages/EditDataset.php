<?php

namespace App\Filament\Resources\Datasets\Pages;

use App\Filament\Resources\Datasets\DatasetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class EditDataset extends EditRecord
{
    protected static string $resource = DatasetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $sources = $data['sources'] ?? [];

        $newSources = [];

        foreach ($sources as $source) {

            $newSources[] = $source;

            $path = $source['document_path'] ?? null;

            if (!$path) {
                continue;
            }

            $extension = strtolower(
                pathinfo($path, PATHINFO_EXTENSION)
            );

            // skip kalau bukan excel
            if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
                continue;
            }

            // ====================================
            // CEK APAKAH JSON SUDAH ADA
            // ====================================

            $excelFilename = pathinfo($path, PATHINFO_FILENAME);

            $jsonAlreadyExists = collect($sources)
                ->contains(function ($item) use ($excelFilename) {

                    $itemPath = $item['document_path'] ?? null;

                    if (!$itemPath) {
                        return false;
                    }

                    $itemExtension = strtolower(
                        pathinfo($itemPath, PATHINFO_EXTENSION)
                    );

                    if ($itemExtension !== 'json') {
                        return false;
                    }

                    return pathinfo($itemPath, PATHINFO_FILENAME)
                        === $excelFilename;
                });

            // jika json sudah ada, skip generate
            if ($jsonAlreadyExists) {
                continue;
            }

            try {

                $fullPath = Storage::disk('public')->path($path);

                $rows = Excel::toArray([], $fullPath)[0] ?? [];

                if (empty($rows)) {
                    continue;
                }

                $headers = array_map(function ($header) {
                    return Str::snake(trim($header));
                }, $rows[0]);

                $jsonData = collect(array_slice($rows, 1))
                    ->map(function ($row) use ($headers) {

                        $row = array_pad($row, count($headers), null);

                        return array_combine($headers, $row);
                    })
                    ->values()
                    ->toArray();

                $jsonFileName = $excelFilename . '.json';

                $jsonPath =
                    'source/'
                    . now()->format('Y-m')
                    . '/json/'
                    . $jsonFileName;

                Storage::disk('public')->put(
                    $jsonPath,
                    json_encode(
                        $jsonData,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                    )
                );

                $newSources[] = [
                    'document_path' => $jsonPath,
                    'format' => 'json',
                    'size' => Storage::disk('public')->size($jsonPath),
                    'modify_at' => now()->toDateTimeString(),
                    'title' => ($source['title'] ?? 'Dataset') . ' (JSON)',
                ];
            } catch (\Throwable $e) {

                logger()->error($e);
            }
        }

        $data['sources'] = $newSources;

        return $data;
    }
}
