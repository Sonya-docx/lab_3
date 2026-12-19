<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->randomElement([
            'Книжка для обміну',
            'Читання на вихідні',
            'Добірка для навчання',
            'Ілюстроване видання',
        ]);

        $attributes = [
            'Формат' => fake()->randomElement([
                'Обмін',
                'Оренда',
                'Обидва варіанти',
            ]),
            'Мова' => fake()->randomElement([
                'Українська',
                'Англійська',
            ]),
            'Строк' => fake()->randomElement([
                '7 днів',
                '14 днів',
                '30 днів',
            ]),
        ];

        return [
            'slug' => Str::slug($title) . '-' . fake()->unique()->numerify('###'),
            'title' => $title,
            'category_id' => Category::query()->inRandomOrder()->value('id'),
            'operation' => 'Обмін або оренда',
            'price' => fake()->numberBetween(20, 180),
            'currency' => '₴/тиждень',
            'short_description' => implode(' · ', [
                $attributes['Формат'],
                $attributes['Мова'],
                $attributes['Строк'],
            ]),
            'description' => fake()->paragraph(),
            'image' => 'https://placehold.co/600x400?text=' . urlencode($title),
            'contact_name' => fake()->name(),
            'contact_phone' => fake()->phoneNumber(),
            'contact_email' => fake()->safeEmail(),
            'status' => 'published',
            'published_at' => fake()->dateTimeBetween(
                '2026-01-01',
                '2026-06-30'
            )->format('Y-m-d'),
            'attributes' => $attributes,
        ];
    }
}