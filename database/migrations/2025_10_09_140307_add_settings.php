<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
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

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
