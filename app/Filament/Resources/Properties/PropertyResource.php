<?php

namespace App\Filament\Resources\Properties;

use App\Filament\Resources\Properties\Pages\CreateProperty;
use App\Filament\Resources\Properties\Pages\EditProperty;
use App\Filament\Resources\Properties\Pages\ListProperties;
use App\Models\Property;
use BackedEnum;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PropertyResource extends Resource
{
    protected static ?string $model = Property::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHomeModern;

    protected static ?string $navigationLabel = 'Panden';

    protected static ?string $modelLabel = 'Pand';

    protected static ?string $pluralModelLabel = 'Panden';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'unique_id';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Pand')
                    ->tabs([
                        Tab::make('Pandgegevens')
                            ->icon(Heroicon::OutlinedHomeModern)
                            ->components([
                                Section::make('Adresgegevens')
                                    ->components([
                                        Grid::make(2)
                                            ->components([
                                                TextInput::make('street')
                                                    ->label('Straatnaam')
                                                    ->required()
                                                    ->maxLength(255),
                                                TextInput::make('house_number')
                                                    ->label('Huisnummer')
                                                    ->required()
                                                    ->maxLength(20),
                                            ]),
                                        Grid::make(2)
                                            ->components([
                                                TextInput::make('postcode')
                                                    ->label('Postcode')
                                                    ->required()
                                                    ->maxLength(10),
                                                TextInput::make('city')
                                                    ->label('Plaats')
                                                    ->required()
                                                    ->maxLength(255),
                                            ]),
                                        Select::make('location_id')
                                            ->label('Locatie')
                                            ->relationship('location', 'name')
                                            ->required()
                                            ->searchable()
                                            ->preload()
                                            ->createOptionForm([
                                                TextInput::make('name')
                                                    ->label('Naam')
                                                    ->required(),
                                            ]),
                                        Select::make('property_type')
                                            ->label('Type')
                                            ->options([
                                                'appartement' => 'Appartement',
                                                'huis' => 'Huis',
                                            ])
                                            ->required(),
                                        CheckboxList::make('floors')
                                            ->label('Verdiepingen')
                                            ->options([
                                                'begane_grond' => 'Begane grond',
                                                '1e_verdieping' => '1e verdieping',
                                                '2e_verdieping' => '2e verdieping',
                                                '3e_verdieping' => '3e verdieping',
                                                'zolder' => 'Zolder',
                                            ])
                                            ->columns(3),
                                        Toggle::make('status')
                                            ->label('In beheer')
                                            ->onColor('success')
                                            ->offColor('danger')
                                            ->formatStateUsing(fn (?string $state): bool => $state !== 'uit_beheer')
                                            ->dehydrateStateUsing(fn (bool $state): string => $state ? 'in_beheer' : 'uit_beheer')
                                            ->default(true),
                                    ]),
                                Section::make('Omslagfoto')
                                    ->components([
                                        FileUpload::make('cover_photo')
                                            ->label('Omslagfoto')
                                            ->image()
                                            ->directory('cover-photos')
                                            ->acceptedFileTypes(['image/jpeg', 'image/png'])
                                            ->maxSize(5120)
                                            ->imageEditor(),
                                    ]),
                                Section::make('Locatie op kaart')
                                    ->icon(Heroicon::OutlinedMapPin)
                                    ->components([
                                        View::make('filament.resources.properties.components.google-maps-section'),
                                    ])
                                    ->visible(fn ($record) => $record !== null)
                                    ->collapsible(),
                            ]),

                        Tab::make('Huurder')
                            ->icon(Heroicon::OutlinedUser)
                            ->components([
                                Repeater::make('tenants')
                                    ->label('Huurders')
                                    ->relationship()
                                    ->components([
                                        Grid::make(2)
                                            ->components([
                                                Select::make('gender')
                                                    ->label('Geslacht')
                                                    ->options([
                                                        'man' => 'Man',
                                                        'vrouw' => 'Vrouw',
                                                    ])
                                                    ->required(),
                                                TextInput::make('name')
                                                    ->label('Naam')
                                                    ->required()
                                                    ->maxLength(255),
                                            ]),
                                        Grid::make(3)
                                            ->components([
                                                TextInput::make('old_address')
                                                    ->label('Oud adres')
                                                    ->maxLength(255),
                                                TextInput::make('old_postcode')
                                                    ->label('Oude postcode')
                                                    ->maxLength(10),
                                                TextInput::make('old_city')
                                                    ->label('Oude plaats')
                                                    ->maxLength(255),
                                            ]),
                                        Grid::make(2)
                                            ->components([
                                                TextInput::make('phone')
                                                    ->label('Telefoon')
                                                    ->tel()
                                                    ->maxLength(20),
                                                TextInput::make('email')
                                                    ->label('E-mail')
                                                    ->email()
                                                    ->maxLength(255),
                                            ]),
                                    ])
                                    ->itemLabel(fn (array $state): ?string => $state['name'] ?? null)
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('Huurder toevoegen'),
                            ]),

                        Tab::make('Huurcontract')
                            ->icon(Heroicon::OutlinedDocumentText)
                            ->components([
                                Repeater::make('rentalContracts')
                                    ->label('Huurcontracten')
                                    ->relationship()
                                    ->components([
                                        FileUpload::make('file_path')
                                            ->label('Contract PDF')
                                            ->directory('rental-contracts')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable(),
                                        Grid::make(2)
                                            ->components([
                                                DatePicker::make('date_from')
                                                    ->label('Startdatum')
                                                    ->required()
                                                    ->displayFormat('d-m-Y'),
                                                DatePicker::make('date_to')
                                                    ->label('Einddatum')
                                                    ->displayFormat('d-m-Y')
                                                    ->placeholder('Onbeperkt'),
                                            ]),
                                    ])
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('Contract toevoegen'),
                            ]),

                        Tab::make('Financieel')
                            ->icon(Heroicon::OutlinedBanknotes)
                            ->components([
                                Repeater::make('rentalInvoices')
                                    ->label('Huurnota\'s')
                                    ->relationship()
                                    ->components([
                                        FileUpload::make('file_path')
                                            ->label('Nota PDF')
                                            ->directory('rental-invoices')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable(),
                                        Grid::make(2)
                                            ->components([
                                                TextInput::make('rent_amount')
                                                    ->label('Huurbedrag')
                                                    ->numeric()
                                                    ->prefix('€')
                                                    ->step(0.01),
                                                TextInput::make('service_costs')
                                                    ->label('Servicekosten')
                                                    ->numeric()
                                                    ->prefix('€')
                                                    ->step(0.01),
                                            ]),
                                        Grid::make(2)
                                            ->components([
                                                TextInput::make('extra_services')
                                                    ->label('Extra diensten')
                                                    ->numeric()
                                                    ->prefix('€')
                                                    ->step(0.01),
                                                TextInput::make('energy_water')
                                                    ->label('Energie en water')
                                                    ->numeric()
                                                    ->prefix('€')
                                                    ->step(0.01),
                                            ]),
                                    ])
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('Nota toevoegen'),
                            ]),

                        Tab::make('Documenten')
                            ->icon(Heroicon::OutlinedFolderOpen)
                            ->components([
                                Section::make('Inspectierapport')
                                    ->components([
                                        FileUpload::make('documents_inspectierapport')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/inspectierapport')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'inspectierapport')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('VVE')
                                    ->components([
                                        FileUpload::make('documents_vve')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/vve')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'vve')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Kadastergegevens')
                                    ->components([
                                        FileUpload::make('documents_kadaster')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/kadaster')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'kadaster')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Gemeente-vergunning')
                                    ->components([
                                        FileUpload::make('documents_gemeente_vergunning')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/gemeente-vergunning')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'gemeente_vergunning')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Plattegrond / Indeling')
                                    ->components([
                                        FileUpload::make('documents_plattegrond')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/plattegrond')
                                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'plattegrond')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Energie/Index')
                                    ->components([
                                        FileUpload::make('documents_energie_index')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/energie-index')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'energie_index')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Taxatierapport')
                                    ->components([
                                        FileUpload::make('documents_taxatierapport')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/taxatierapport')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'taxatierapport')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Hypotheekakte')
                                    ->components([
                                        FileUpload::make('documents_hypotheekakte')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/hypotheekakte')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'hypotheekakte')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                                Section::make('Koopovereenkomst')
                                    ->components([
                                        FileUpload::make('documents_koopovereenkomst')
                                            ->label('Bestanden')
                                            ->multiple()
                                            ->directory('documents/koopovereenkomst')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable()
                                            ->dehydrated(false)
                                            ->afterStateHydrated(function ($component, $record) {
                                                if ($record) {
                                                    $files = $record->documents()->where('category', 'koopovereenkomst')->pluck('file_path')->toArray();
                                                    $component->state($files);
                                                }
                                            }),
                                    ])->collapsible(),
                            ]),

                        Tab::make('WOZ')
                            ->icon(Heroicon::OutlinedBuildingOffice)
                            ->components([
                                Repeater::make('wozRecords')
                                    ->label('WOZ Waardes')
                                    ->relationship()
                                    ->components([
                                        FileUpload::make('file_path')
                                            ->label('WOZ Document')
                                            ->directory('woz-records')
                                            ->acceptedFileTypes(['application/pdf'])
                                            ->maxSize(10240)
                                            ->downloadable()
                                            ->openable(),
                                        Grid::make(2)
                                            ->components([
                                                DatePicker::make('report_date')
                                                    ->label('Datum/Jaar')
                                                    ->displayFormat('d-m-Y'),
                                                TextInput::make('woz_amount')
                                                    ->label('WOZ Waarde')
                                                    ->numeric()
                                                    ->prefix('€')
                                                    ->step(0.01),
                                            ]),
                                    ])
                                    ->collapsible()
                                    ->defaultItems(0)
                                    ->addActionLabel('WOZ record toevoegen'),
                            ]),

                        Tab::make('Foto\'s')
                            ->icon(Heroicon::OutlinedCamera)
                            ->components([
                                FileUpload::make('documents_fotomateriaal')
                                    ->label('Fotomateriaal')
                                    ->multiple()
                                    ->directory('documents/fotomateriaal')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png'])
                                    ->maxSize(10240)
                                    ->downloadable()
                                    ->openable()
                                    ->dehydrated(false)
                                    ->afterStateHydrated(function ($component, $record) {
                                        if ($record) {
                                            $files = $record->documents()->where('category', 'fotomateriaal')->pluck('file_path')->toArray();
                                            $component->state($files);
                                        }
                                    }),
                            ]),

                        Tab::make('Aantekeningen')
                            ->icon(Heroicon::OutlinedPencilSquare)
                            ->components([
                                RichEditor::make('notes')
                                    ->label('Aantekeningen / Log')
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpanFull()
                    ->persistTabInQueryString(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProperties::route('/'),
            'create' => CreateProperty::route('/create'),
            'edit' => EditProperty::route('/{record}/edit'),
        ];
    }
}
