<?php

namespace Database\Factories;

use App\Models\Nota;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotaFactory extends Factory
{
    protected $model = Nota::class;

    public function definition(): array
    {
        return [
            'titulo' => $this->faker->sentence(4),
            'contenido' => $this->faker->paragraphs(3, true),
            'categoria' => $this->faker->randomElement(['Personal', 'Trabajo', 'Estudio', 'Ideas']),
            'fijado' => $this->faker->boolean(20),
        ];
    }
}