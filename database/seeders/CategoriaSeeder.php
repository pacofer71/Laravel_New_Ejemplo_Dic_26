<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categorias = [
            'Tecnología' => '#2563EB',
            'Programación' => '#16A34A',
            'Seguridad' => '#DC2626',
            'Diseño' => '#9333EA',
            'Bases de datos' => '#D97706',
        ];
        foreach ($categorias as $nombre => $color) {
            /*
            Categoria::create([
                'nombre'=>$nombre,
                'color'=>$color
            ]);
            */
            Categoria::create(compact('nombre', 'color'));
        }
    }
}
