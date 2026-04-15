<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Career;

class CareerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Career::create(
            [
                "name" => "Ingeniería en TIC's",
                "description" => "Los estudiantes aprenderán a desarrollar software de diversos propósitos, configurar equipos de cómputo y administrar redes"
            ]
        );

        Career::create(
            [
                "name" => "Ingeniería en Ciberseguridad",
                "description" => "Los estudiantes se especializarán en técnicas y herramientas para salvaguardar la información de sistemas informáticos"
            ]
        );

        Career::create(
            [
                "name" => "Ingeniería en Desarrollo de Aplicaciones",
                "description" => "Los estudiantes se especializarán en el desarrollo de software para satisfacer diversas necesidades"
            ]
        );
    }
}
