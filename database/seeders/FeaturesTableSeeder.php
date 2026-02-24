<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeaturesTableSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('features')->insert([
           ['id' => '1','name' => 'Model','description' => 'Models are classes that represent the data layer of the application, usually corresponding to a specific database table.'],
           ['id' => '2','name' => 'View','description' => 'Views contain the HTML and presentation logic of the application, responsible for displaying data to the user in a consumable format.'],
           ['id' => '3','name' => 'Controller','description' => 'Controllers handle incoming HTTP requests, process user input, interact with the relevant models, and then return the appropriate response.'],
           ['id' => '4','name' => 'Routes','description' => 'Routes define the URLs for the application and map those URLs to specific controller actions.'],
           ['id' => '5','name' => 'Middleware','description' => 'Middleware provides a mechanism for filtering HTTP requests entering your application.'],
           ['id' => '6','name' => 'Blade Templates','description' => 'Blade Templates allow developers to use plain PHP within their view files to create dynamic and reusable layouts and components.'],
           ['id' => '7','name' => 'Migration','description' => 'Migrations are like version control for your database, allowing you to define and modify the database schema using PHP code.'],
           ['id' => '8','name' => 'Seeders','description' => 'Seeders are used to populate the database with dummy or initial data.'],
           ['id' => '9','name' => 'Database','description' => 'Database  is a structured, electronically stored collection of data that manages and retrieves the information your application needs to function.'],
           ['id' => '10','name' => 'Eloquent ORM','description' => 'Eloquent ORM is a powerful, built-in feature that simplifies database interactions by treating database tables as PHP objects called Models.'],
        ]);
    }
}
