<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShortUrlFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'    => User::factory(),
            'company_id' => Company::factory(),
            'long_url'   => $this->faker->url(),
            'short_code' => Str::random(6),
            'hits'       => $this->faker->numberBetween(0, 500),
        ];
    }
}