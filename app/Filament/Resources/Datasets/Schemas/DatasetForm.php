<?php

namespace App\Filament\Resources\Datasets\Schemas;

use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class DatasetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Textarea::make('title')
                    ->autosize()
                    ->rows(1)
                    ->label('Judul')
                    ->maxLength(350)
                    ->helperText('Maksimal 350 Karakter')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn(Set $set, ?string $state) => $set('slug', Str::slug($state)))
                    ->required(),
                Select::make('skpd_id')
                    ->label('Produsen Data')
                    ->relationship('skpd', 'name')
                    ->native(false)
                    ->required()
                    ->dehydrated(),
                Textarea::make('description')
                    ->autosize()
                    ->rows(1)
                    ->label('Deskripsi')
                    ->maxLength(500),
                Hidden::make('slug')
                    ->unique(ignoreRecord: true)
                    ->disabled()
                    ->dehydrated()
                    ->required(),
                Select::make('tags')
                    ->preload()
                    ->label('Topik')
                    ->helperText('Max: 5 Tag')
                    ->multiple()
                    ->maxItems(5)
                    ->relationship(
                        name: 'tags',
                        titleAttribute: 'name',
                    ),
                DatePicker::make('created_at')
                    ->label('Tanggal Pembuatan')
                    ->native(false)
                    ->default(now())
                    ->dehydrateStateUsing(
                        fn($state) =>
                        Carbon::parse($state)
                            ->setTimeFrom(now())
                    )
                    ->required(),

                DatePicker::make('updated_at')
                    ->label('Tanggal Publikasi')
                    ->native(false)
                    ->default(now())
                    ->dehydrateStateUsing(
                        fn($state) =>
                        Carbon::parse($state)
                            ->setTimeFrom(now())
                    ),
                Grid::make('1')
                    ->schema([
                        Repeater::make('sources')
                            ->label('Data dan sumber')
                            ->defaultItems(1)
                            ->schema([
                                FileUpload::make('document_path')
                                    ->label('Dokumen')
                                    ->disk('public')
                                    ->maxSize(500)
                                    ->directory('source/' . now()->format('Y-m'))
                                    ->openable()
                                    ->downloadable()
                                    ->required()
                                    ->live()
                                    ->visibility('public')
                                    ->afterStateUpdated(function ($state, callable $set) {
                                        // Filament v3 sering membungkus TemporaryUploadedFile di dalam array
                                        $file = is_array($state) ? reset($state) : $state;
                                        if (!$file instanceof TemporaryUploadedFile) {
                                            return;
                                        }
                                        $originalName = $file->getClientOriginalName();
                                        $filename = pathinfo($originalName, PATHINFO_FILENAME);
                                        $extension = strtolower($file->getClientOriginalExtension());
                                        // Pastikan Anda memiliki field 'title' dan 'format' di dalam schema Repeater
                                        $set('title', Str::headline($filename));
                                        $set('format', $extension);
                                        $set('size', $file->getSize());
                                        $set('modify_at', Carbon::now()->toDateTimeString());
                                    }),
                                Hidden::make('format'),
                                Hidden::make('size'),
                                Hidden::make('modify_at'),
                                TextInput::make('format')
                                    ->label('Format')
                                    ->placeholder('Format Otomatis')
                                    ->disabled()
                                    ->dehydrated()
                                    ->readOnly()
                                    ->required(),
                                Textarea::make('title')
                                    ->label('Judul Dokumen')
                                    ->autosize()
                                    ->rows(1),
                            ])
                            ->grid(2)
                    ])->columnSpanFull(),
                Section::make('Metadata')
                    ->schema([
                        TextInput::make('metadata.contact_email') // change to metadata.contact only (later)
                            ->label('Kontak Produsen')
                            ->email()
                            ->placeholder('satudata@karimunkab.go.id')
                            ->columns(2),
                        Select::make('metadata.license')
                            ->label('Lisensi')
                            ->options([
                                'odbl-1.0' => 'Open Database License (ODbL)',
                            ])
                            ->default('odbl-1.0')
                            ->native(false)
                            ->required()
                            ->columns(2),

                        Select::make('metadata.frequency')
                            ->label('Frekuensi Pembaruan')
                            ->options([
                                'harian' => 'Harian',
                                'mingguan' => 'Mingguan',
                                'bulanan' => 'Bulanan',
                                'triwulan' => 'Triwulan',
                                'semester' => 'Semester',
                                'tahunan' => 'Tahunan',
                                'tidak_berkala' => 'Tidak Berkala',
                            ])
                            ->default('tahunan')
                            ->native(false)
                            ->required(),

                        TextInput::make('metadata.unit')
                            ->label('Satuan Dataset')
                            ->placeholder('Jiwa, Persen, Rupiah, Unit, KM²')
                            ->maxLength(50),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),
            ]);
    }
}
