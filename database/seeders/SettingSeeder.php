<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Setting::insert([
            [
                'name' => 'alarm_sound',
                'value' => false,
                'type' => 'bool',
                'label' => 'Alarm geluid',
                'description' => 'Oorverdovend geluid dat de omgeving signaleert!'
            ],
            [
                'name' => 'black_box',
                'value' => false,
                'type' => 'bool',
                'label' => 'Black Box',
                'description' => 'Neemt je geluid en video op en plaatst deze in de galerij'
            ],
            [
                'name' => 'share_location',
                'value' => false,
                'type' => 'bool',
                'label' => 'Locatie delen',
                'description' => 'Deelt je locatie direct met al je noodcontacten en update deze'
            ],
            [
                'name' => 'sms_emergency_contacts',
                'value' => false,
                'type' => 'bool',
                'label' => 'SMS Noodcontacten   ',
                'description' => 'Stuurt een SMS naar al je noodcontacten'
            ],

        ]);
    }
}
