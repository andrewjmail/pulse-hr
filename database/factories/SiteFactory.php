<?php

namespace Database\Factories;

use App\Models\Site;
use App\Models\Company;
use App\Enums\SiteStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => $this->faker->city() . ' Office',
            'status' => SiteStatus::ACTIVE,
            'inactive_at' => null,
        ];
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => SiteStatus::CLOSED,
            'inactive_at' => now()->subDays(rand(1, 30)),
        ]);
    }
}