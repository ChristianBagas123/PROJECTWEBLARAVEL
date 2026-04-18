<?php

use Faker\Generator as Faker;

$factory->define(App\Recipe::class, function (Faker $faker) {
    $foodNames = ['Nasi Goreng', 'Mie Goreng', 'Rendang', 'Sate', 'Bakso'];
    $adjectives = ['Viral', 'Super Enak', 'Kekinian', 'Terbaik'];

    return [
        'title' => $faker->randomElement($foodNames).' '.$faker->randomElement($adjectives),
        'description' => $faker->paragraphs(3, true),
        'prep_time' => $faker->numberBetween(5, 60),
        'cook_time' => $faker->numberBetween(10, 120),
        'serving' => $faker->numberBetween(1, 10),
    ];
});
