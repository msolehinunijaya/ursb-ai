<?php

namespace Database\Factories;

use App\Models\Car;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    protected $model = Car::class;

    public function definition()
    {
        $brands = [
            'Toyota' => ['Corolla', 'Camry', 'Prius', 'RAV4', 'Highlander'],
            'Honda' => ['Civic', 'Accord', 'CR-V', 'Pilot', 'Fit'],
            'Ford' => ['F-150', 'Mustang', 'Explorer', 'Focus', 'Escape'],
            'BMW' => ['3 Series', '5 Series', 'X3', 'X5', '7 Series'],
            'Audi' => ['A3', 'A4', 'Q5', 'Q7', 'A6'],
        ];

        $variants = ['Base', 'Sport', 'Luxury', 'Premium', 'Touring', 'LE', 'XLE', 'EX', 'LX'];

        $brand = $this->faker->randomElement(array_keys($brands));
        $model = $this->faker->randomElement($brands[$brand]);
        $variant = $this->faker->randomElement($variants);

        return [
            'brand' => $brand,
            'model' => $model,
            'variant' => $variant,
            'year' => $this->faker->numberBetween(1990, (int) date('Y')),
        ];
    }
}
