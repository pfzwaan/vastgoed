<?php

namespace App\Filament\Pages;

use App\Models\HomepageContent;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class HomepageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?string $navigationLabel = 'Homepage';

    protected static string|\UnitEnum|null $navigationGroup = 'Instellingen';

    protected static ?string $title = 'Homepage instellingen';

    protected static ?int $navigationSort = 100;

    protected string $view = 'filament.pages.homepage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(
            HomepageContent::instance()->toArray()
        );
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Homepage')
                    ->tabs([
                        Tab::make('Hero')
                            ->components([
                                TextInput::make('hero_badge')
                                    ->label('Badge tekst')
                                    ->required(),
                                TextInput::make('hero_headline')
                                    ->label('Hoofdtitel')
                                    ->helperText('Gebruik <span>woord</span> voor gekleurd woord')
                                    ->required(),
                                Textarea::make('hero_subtitle')
                                    ->label('Ondertitel')
                                    ->rows(3)
                                    ->required(),
                                TextInput::make('hero_button_primary')
                                    ->label('Primaire knop tekst')
                                    ->required(),
                                TextInput::make('hero_button_secondary')
                                    ->label('Secundaire knop tekst')
                                    ->required(),
                            ]),

                        Tab::make('Diensten')
                            ->components([
                                TextInput::make('services_label')
                                    ->label('Sectie label')
                                    ->required(),
                                TextInput::make('services_title')
                                    ->label('Sectie titel')
                                    ->required(),
                                Textarea::make('services_subtitle')
                                    ->label('Sectie ondertitel')
                                    ->rows(2)
                                    ->required(),

                                TextInput::make('service_1_title')->label('Dienst 1 - Titel')->required(),
                                Textarea::make('service_1_description')->label('Dienst 1 - Beschrijving')->rows(2)->required(),
                                TextInput::make('service_2_title')->label('Dienst 2 - Titel')->required(),
                                Textarea::make('service_2_description')->label('Dienst 2 - Beschrijving')->rows(2)->required(),
                                TextInput::make('service_3_title')->label('Dienst 3 - Titel')->required(),
                                Textarea::make('service_3_description')->label('Dienst 3 - Beschrijving')->rows(2)->required(),
                                TextInput::make('service_4_title')->label('Dienst 4 - Titel')->required(),
                                Textarea::make('service_4_description')->label('Dienst 4 - Beschrijving')->rows(2)->required(),
                                TextInput::make('service_5_title')->label('Dienst 5 - Titel')->required(),
                                Textarea::make('service_5_description')->label('Dienst 5 - Beschrijving')->rows(2)->required(),
                                TextInput::make('service_6_title')->label('Dienst 6 - Titel')->required(),
                                Textarea::make('service_6_description')->label('Dienst 6 - Beschrijving')->rows(2)->required(),
                            ]),

                        Tab::make('CTA')
                            ->components([
                                TextInput::make('cta_heading')
                                    ->label('Titel')
                                    ->required(),
                                Textarea::make('cta_subtitle')
                                    ->label('Ondertitel')
                                    ->rows(2)
                                    ->required(),
                                TextInput::make('cta_button_text')
                                    ->label('Knop tekst')
                                    ->required(),
                            ]),

                        Tab::make('Contact & Bedrijf')
                            ->components([
                                TextInput::make('company_name')
                                    ->label('Bedrijfsnaam')
                                    ->required(),
                                Textarea::make('footer_description')
                                    ->label('Footer beschrijving')
                                    ->rows(3)
                                    ->required(),
                                TextInput::make('contact_email')
                                    ->label('E-mailadres')
                                    ->email()
                                    ->required(),
                                TextInput::make('contact_phone')
                                    ->label('Telefoonnummer')
                                    ->required(),
                                TextInput::make('contact_address')
                                    ->label('Adres')
                                    ->required(),
                            ]),
                    ]),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        HomepageContent::instance()->update($data);

        Notification::make()
            ->title('Homepage opgeslagen!')
            ->success()
            ->send();
    }
}
