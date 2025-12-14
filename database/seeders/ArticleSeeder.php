<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Article;
use Faker\Factory as Faker;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Creamos la instancia de Faker (en español si quieres)
        $faker = Faker::create('es_ES');

        // 2. Hacemos un bucle para crear, por ejemplo, 50 artículos
        for ($i = 0; $i < 50; $i++) {
            
            Article::create([
                // En vez de 'name', usamos 'title' y pedimos una frase
                'title' => $faker->sentence(),
                
                // En vez de 'address', usamos 'body' y pedimos un párrafo
                'body' => $faker->paragraph(3), // El 3 es para que sea larguito
                
                // En vez de email, usamos el booleano
                'is_published' => $faker->boolean(),
                
                // Las fechas
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
