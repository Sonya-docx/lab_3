<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\Category;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    public function definition(): array {
        $name = fake()->randomElement([
            'Художня',
            'Професійна',
            'Дитяча',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
