<?php

namespace Database\Factories;

use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    public function definition(): array
    {
        return [
            // Use a unique key by appending a random string or counter
            'key'       => 'key_' . Str::random(10) . '_' . $this->faker->unique()->numberBetween(1, 1000000),
            'locale_id' => 1, // assign in seeder
            'value'     => $this->faker->sentence,
        ];
    }
}
