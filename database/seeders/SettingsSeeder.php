<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Setting::updateOrCreate(['key' => 'company_name'], [
            'value' => 'Carnetización Express',
            'type' => 'string',
            'group' => 'general',
            'label' => 'Nombre de la Empresa',
        ]);

        \App\Models\Setting::updateOrCreate(['key' => 'delivery_documented'], [
            'value' => '150',
            'type' => 'integer',
            'group' => 'pricing',
            'label' => 'Costo Entrega Documentada',
        ]);

        \App\Models\Setting::updateOrCreate(['key' => 'delivery_simple'], [
            'value' => '100',
            'type' => 'integer',
            'group' => 'pricing',
            'label' => 'Costo Entrega Simple',
        ]);

        \App\Models\Setting::updateOrCreate(['key' => 'pagination_per_page'], [
            'value' => '20',
            'type' => 'integer',
            'group' => 'system',
            'label' => 'Resultados por Página',
        ]);
    }
}
