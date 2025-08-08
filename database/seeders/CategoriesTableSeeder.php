<?php

    namespace Database\Seeders;
    
    use Illuminate\Database\Seeder;
    use App\Models\Category;
    
    class CategoriesTableSeeder extends Seeder
    {
        public function run()
        {
            // Ajouter les catégories souhaitées
            Category::create(['name' => 'Formations']);
            Category::create(['name' => 'Meetings']);
            Category::create(['name' => 'Conferences']);
            Category::create(['name' => 'Party']);
            Category::create(['name' => 'Workshops']);
            Category::create(['name' => 'Webinars']);
            Category::create(['name' => 'Networking']);
            Category::create(['name' => 'Seminars']);
            Category::create(['name' => 'Exhibitions']);
            Category::create(['name' => 'Festivals']);
            Category::create(['name' => 'Social Events']);
            Category::create(['name' => 'Corporate Events']);
            // Vous pouvez ajouter d'autres catégories si nécessaire
        }
    }
    

