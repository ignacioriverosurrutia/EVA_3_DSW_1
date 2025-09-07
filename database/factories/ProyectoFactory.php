<?php

namespace Database\Factories;

use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProyectoFactory extends Factory
{
    // Especificar el modelo asociado a esta fábrica
    protected $model = Proyecto::class;

    /**
     * Definir los valores predeterminados para los atributos del modelo.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'nombre' => $this->faker->sentence(3), // Nombre del proyecto
            'fecha_inicio' => $this->faker->date(), // Fecha de inicio
            'estado' => $this->faker->randomElement(['activo', 'inactivo', 'pendiente']), // Estado del proyecto
            'responsable' => $this->faker->name(), // Nombre del responsable
            'monto' => $this->faker->randomFloat(2, 1000, 100000), // Monto del proyecto
            'created_by' => $this->faker->numberBetween(1, 10), // ID del usuario creador
        ];
    }
}