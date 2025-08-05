<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cage;
use App\Models\Animal;

class ZooSeeder extends Seeder
{

    public function run(): void
    {
        $cage1 = Cage::create([
            'name' => 'Львиная клетка',
            'capacity' => 3,
        ]);

        $cage2 = Cage::create([
            'name' => 'Обезьяний вольер',
            'capacity' => 5,
        ]);

        $cage3 = Cage::create([
            'name' => 'Слоновий загон',
            'capacity' => 2,
        ]);

        $cage4 = Cage::create([
            'name' => 'Птичий дом',
            'capacity' => 10,
        ]);

        Animal::create([
            'species' => 'Лев',
            'name' => 'Симба',
            'age' => 5,
            'description' => 'Гордый лев с золотистой гривой',
            'cage_id' => $cage1->id,
        ]);

        Animal::create([
            'species' => 'Львица',
            'name' => 'Нала',
            'age' => 4,
            'description' => 'Красивая львица, подруга Симбы',
            'cage_id' => $cage1->id,
        ]);

        Animal::create([
            'species' => 'Шимпанзе',
            'name' => 'Чита',
            'age' => 8,
            'description' => 'Умная обезьяна, любит бананы',
            'cage_id' => $cage2->id,
        ]);

        Animal::create([
            'species' => 'Горилла',
            'name' => 'Кинг-Конг',
            'age' => 12,
            'description' => 'Большая и сильная горилла',
            'cage_id' => $cage2->id,
        ]);

        Animal::create([
            'species' => 'Африканский слон',
            'name' => 'Дамбо',
            'age' => 15,
            'description' => 'Большой слон с большими ушами',
            'cage_id' => $cage3->id,
        ]);

        Animal::create([
            'species' => 'Попугай',
            'name' => 'Рио',
            'age' => 3,
            'description' => 'Разноцветный попугай, умеет говорить',
            'cage_id' => $cage4->id,
        ]);

        Animal::create([
            'species' => 'Орел',
            'name' => 'Орлик',
            'age' => 7,
            'description' => 'Гордый орел с острым зрением',
            'cage_id' => $cage4->id,
        ]);
    }
}
