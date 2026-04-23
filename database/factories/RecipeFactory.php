<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $ingredients = [
            "2 cups all-purpose flour",
            "1 tsp baking powder",
            "1/2 tsp salt",
            "3 large eggs",
            "1 cup whole milk",
            "2 tbsp unsalted butter, melted",
        ];

        $steps = [
            "Preheat oven to 180°C (350°F).",
            "Mix together the dry ingredients in a large bowl.",
            "In a separate bowl, whisk the wet ingredients.",
            "Combine wet and dry ingredients until just blended.",
            "Pour into prepared pan and bake for 25-30 minutes.",
            "Allow to cool before serving.",
        ];

        return [
            'title'       => fake()->words(3, true) . ' ' . fake()->randomElement(['Casserole', 'Salad', 'Soup', 'Pie', 'Stew', 'Cake']),
            'description' => fake()->paragraph(2),
            'ingredients' => implode("\n", $ingredients),
            'steps'       => implode("\n", $steps),
            'image'       => null,
        ];
    }
}
