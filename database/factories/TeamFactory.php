<?php

namespace Database\Factories;

use App\Enums\TeamType;
use App\Models\Team;
use App\Models\Site;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'site_id' => Site::factory(),
            'name' => $this->faker->jobTitle() . ' ' . $this->faker->randomElement(['Department', 'Squad', 'Team']),
            'type' => $this->faker->randomElement(TeamType::cases()),
            'description' => $this->faker->sentence(),
            'inactive_at' => null,
        ];
    }
}