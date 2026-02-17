<?php

namespace Database\Factories;

use App\Enums\CompanyStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Company>
 */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->company(),
            // 'slug' is handled by the Model boot method
            'brand_color' => $this->faker->safeHexColor(),
            'status' => CompanyStatus::ACTIVE,
            'trial_ends_at' => now()->addDays(14),
        ];
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => CompanyStatus::SUSPENDED,
        ]);
    }
}
