<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_content', function (Blueprint $table) {
            $table->id();

            // Hero
            $table->string('hero_badge')->default('Professioneel vastgoedbeheer');
            $table->string('hero_headline')->default('Uw vastgoed in <span>vertrouwde</span> handen');
            $table->string('hero_subtitle', 500)->default('Newstone Vastgoed biedt volledig ontzorgd vastgoedbeheer. Van huurdersbegeleiding tot financieel overzicht — wij regelen het voor u.');
            $table->string('hero_button_primary')->default('Neem contact op');
            $table->string('hero_button_secondary')->default('Onze diensten');

            // Services
            $table->string('services_label')->default('Onze diensten');
            $table->string('services_title')->default('Compleet vastgoedbeheer');
            $table->string('services_subtitle', 500)->default('Van technisch onderhoud tot huurincasso — wij nemen het volledige beheer van uw vastgoed uit handen.');
            $table->string('service_1_title')->default('Technisch beheer');
            $table->string('service_1_description', 500)->default('Onderhoud, inspecties en reparaties. Wij zorgen ervoor dat uw panden in topconditie blijven.');
            $table->string('service_2_title')->default('Huurdersbegeleiding');
            $table->string('service_2_description', 500)->default('Screening, contractbeheer en communicatie met huurders. Een betrouwbaar aanspreekpunt voor al uw huurders.');
            $table->string('service_3_title')->default('Financieel beheer');
            $table->string('service_3_description', 500)->default('Huurincasso, kostenoverzichten en financiële rapportages. Altijd inzicht in uw rendement.');
            $table->string('service_4_title')->default('Documentbeheer');
            $table->string('service_4_description', 500)->default('Alle contracten, inspecties en officiële documenten veilig en overzichtelijk opgeslagen.');
            $table->string('service_5_title')->default('Onderhoud & reparaties');
            $table->string('service_5_description', 500)->default('Snel en vakkundig. Ons netwerk van vakmensen staat klaar voor elk onderhoudsprobleem.');
            $table->string('service_6_title')->default('Rapportages');
            $table->string('service_6_description', 500)->default('Heldere maand- en jaarrapportages. Altijd up-to-date over de status van uw vastgoedportefeuille.');

            // CTA
            $table->string('cta_heading')->default('Klaar om uw vastgoed te laten beheren?');
            $table->string('cta_subtitle', 500)->default('Neem vandaag nog contact met ons op en ontdek hoe wij u kunnen ontzorgen.');
            $table->string('cta_button_text')->default('Stuur ons een e-mail');

            // Contact
            $table->string('contact_email')->default('info@newstonevastgoed.nl');
            $table->string('contact_phone')->default('073 - 123 4567');
            $table->string('contact_address')->default('Den Bosch, Nederland');

            // Company
            $table->string('company_name')->default('Newstone Vastgoed');
            $table->string('footer_description', 500)->default('Professioneel vastgoedbeheer met een persoonlijke aanpak. Wij zorgen voor uw panden alsof het onze eigen zijn.');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('homepage_content');
    }
};
