<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Esegue il seeding della tabella posts.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 6; $i++) {
            Post::create([
                'title' => "Articolo numero $i",
                'content' => "Questo è il contenuto dell'articolo $i. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec accumsan, felis in feugiat lacinia, massa sapien pharetra justo, sit amet vestibulum lorem velit ac risus.",
                'image' => "https://picsum.photos/seed/post{$i}/800/500"
            ]);
        }
    }
}
