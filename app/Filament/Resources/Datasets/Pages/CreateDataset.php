<?php

namespace App\Filament\Resources\Datasets\Pages;

use App\Filament\Resources\Datasets\DatasetResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class CreateDataset extends CreateRecord
{
    protected static string $resource = DatasetResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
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

            if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
                continue;
            }

            try {

                // full path storage
                $fullPath = Storage::disk('public')->path($path);

                // baca excel
                $rows = Excel::toArray([], $fullPath)[0] ?? [];

                if (empty($rows)) {
                    continue;
                }

                // header
                $headers = array_map(function ($header) {
                    return Str::snake(trim($header));
                }, $rows[0]);

                // mapping
                $jsonData = collect(array_slice($rows, 1))
                    ->map(function ($row) use ($headers) {

                        $row = array_pad($row, count($headers), null);

                        return array_combine($headers, $row);
                    })
                    ->values()
                    ->toArray();

                // buat file json
                $jsonFileName =
                    pathinfo($path, PATHINFO_FILENAME)
                    . '.json';

                $jsonPath =
                    'source/'
                    . now()->format('Y-m')
                    . '/json/'
                    . $jsonFileName;

                // simpan json
                Storage::disk('public')->put(
                    $jsonPath,
                    json_encode(
                        $jsonData,
                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
                    )
                );

                // tambahkan object baru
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
