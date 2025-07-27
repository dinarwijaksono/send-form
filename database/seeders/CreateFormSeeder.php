<?php

namespace Database\Seeders;

use App\Models\Form;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateFormSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Form::create([
            'code' => \Illuminate\Support\Str::random(20),
            'title' => 'Form Tanpa Judul',
            'is_public' => false
        ]);
    }
}
