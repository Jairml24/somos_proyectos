<?php

namespace Database\Seeders;

use App\Models\CanalCaptacion;
use Illuminate\Database\Seeder;

class CanalCaptacionSeeder extends Seeder
{
    /** Canales iniciales. Se puede ejecutar varias veces sin duplicar. */
    public function run(): void
    {
        $canales = ['WhatsApp', 'Instagram', 'Facebook', 'TikTok', 'Web', 'Referido', 'Cliente anterior'];

        foreach ($canales as $nombre) {
            CanalCaptacion::firstOrCreate(['nombre' => $nombre]);
        }
    }
}
