<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Qui puoi aggiungere tutti i seeder che vuoi eseguire.
        // In questo caso vogliamo popolare la tabella 'posts'.

        $this->call([
            PostSeeder::class, // Esegue il seeder degli articoli
        ]);
    }
}
