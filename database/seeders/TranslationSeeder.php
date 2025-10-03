<?php

namespace Database\Seeders;

use App\Models\Locale;
use App\Models\Translation;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class TranslationSeeder extends Seeder
{
    public function run(): void
    {
        $locale = \App\Models\Locale::firstOrCreate(['code' => 'en']);

        // Use chunks to avoid memory spikes
        $batchSize = 5000;
        $total = 100000;

        for ($i = 0; $i < $total / $batchSize; $i++) {
            $records = [];

            for ($j = 0; $j < $batchSize; $j++) {
                $records[] = [
                    'key'       => 'key_' . \Illuminate\Support\Str::uuid(),
                    'locale_id' => $locale->id,
                    'value'     => fake()->sentence,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            \App\Models\Translation::insert($records); // bulk insert for speed
        }
    }
}
