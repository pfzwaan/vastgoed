<?php

namespace Database\Seeders;

use App\Models\HomepageContent;
use Illuminate\Database\Seeder;

class HomepageContentSeeder extends Seeder
{
    public function run(): void
    {
        HomepageContent::firstOrCreate([], [
            'hero_badge' => 'Professioneel vastgoedbeheer',
            'hero_headline' => 'Uw vastgoed in <span>vertrouwde</span> handen',
            'hero_subtitle' => 'Newstone Vastgoed biedt volledig ontzorgd vastgoedbeheer. Van huurdersbegeleiding tot financieel overzicht — wij regelen het voor u.',
            'hero_button_primary' => 'Neem contact op',
            'hero_button_secondary' => 'Onze diensten',

            'services_label' => 'Onze diensten',
            'services_title' => 'Compleet vastgoedbeheer',
            'services_subtitle' => 'Van technisch onderhoud tot huurincasso — wij nemen het volledige beheer van uw vastgoed uit handen.',
            'service_1_title' => 'Technisch beheer',
            'service_1_description' => 'Onderhoud, inspecties en reparaties. Wij zorgen ervoor dat uw panden in topconditie blijven.',
            'service_2_title' => 'Huurdersbegeleiding',
            'service_2_description' => 'Screening, contractbeheer en communicatie met huurders. Een betrouwbaar aanspreekpunt voor al uw huurders.',
            'service_3_title' => 'Financieel beheer',
            'service_3_description' => 'Huurincasso, kostenoverzichten en financiële rapportages. Altijd inzicht in uw rendement.',
            'service_4_title' => 'Documentbeheer',
            'service_4_description' => 'Alle contracten, inspecties en officiële documenten veilig en overzichtelijk opgeslagen.',
            'service_5_title' => 'Onderhoud & reparaties',
            'service_5_description' => 'Snel en vakkundig. Ons netwerk van vakmensen staat klaar voor elk onderhoudsprobleem.',
            'service_6_title' => 'Rapportages',
            'service_6_description' => 'Heldere maand- en jaarrapportages. Altijd up-to-date over de status van uw vastgoedportefeuille.',

            'cta_heading' => 'Klaar om uw vastgoed te laten beheren?',
            'cta_subtitle' => 'Neem vandaag nog contact met ons op en ontdek hoe wij u kunnen ontzorgen.',
            'cta_button_text' => 'Stuur ons een e-mail',

            'contact_email' => 'info@newstonevastgoed.nl',
            'contact_phone' => '073 - 123 4567',
            'contact_address' => 'Den Bosch, Nederland',

            'company_name' => 'Newstone Vastgoed',
            'footer_description' => 'Professioneel vastgoedbeheer met een persoonlijke aanpak. Wij zorgen voor uw panden alsof het onze eigen zijn.',
        ]);
    }
}
