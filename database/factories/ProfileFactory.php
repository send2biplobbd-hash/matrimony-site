<?php

namespace Database\Factories;

use App\Models\Profile;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Profile>
 */
class ProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $gender = fake()->randomElement(['male', 'female']);
        $division = fake()->randomElement(array_keys(config('matrimony.divisions')));
        $district = fake()->randomElement(config('matrimony.divisions')[$division]);

        return [
            'name' => fake()->name($gender),
            'gender' => $gender,
            'date_of_birth' => fake()->dateTimeBetween('-40 years', '-22 years'),
            'marital_status' => 'unmarried',
            'religion' => fake()->randomElement(config('matrimony.religions')),
            'education_level' => fake()->randomElement(config('matrimony.education_levels')),
            'education' => fake()->sentence(4),
            'occupation' => fake()->jobTitle(),
            'monthly_income' => fake()->numberBetween(30, 150) * 1000,
            'height_cm' => $gender === 'male' ? fake()->numberBetween(165, 185) : fake()->numberBetween(150, 172),
            'district' => $district,
            'division' => $division,
            'about' => fake()->paragraph(),
            'family_details' => fake()->paragraph(),
            'father_occupation' => fake()->jobTitle(),
            'mother_occupation' => fake()->randomElement(['গৃহিণী', 'শিক্ষক', 'সরকারি চাকরিজীবী']),
            'siblings' => fake()->numberBetween(0, 4),
            'partner_age_min' => fake()->numberBetween(20, 30),
            'partner_age_max' => fake()->numberBetween(31, 40),
            'partner_education' => fake()->randomElement(config('matrimony.education_levels')),
            'partner_expectations' => fake()->paragraph(),
            'phone' => '01'.fake()->numberBetween(3, 9).fake()->numerify('########'),
            'is_verified' => true,
        ];
    }
}
