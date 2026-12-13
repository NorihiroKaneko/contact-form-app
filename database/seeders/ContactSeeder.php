<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 0; $i < 20; $i++) {
            $contact = Contact::create([
                'category_id' => Category::inRandomOrder()->first()->id,
                'first_name' => fake()->lastName(),
                'last_name' => fake()->firstName(),
                'gender' => fake()->numberBetween(1, 3),
                'email' => fake()->email(),
                'tel' => str_replace('-', '', fake()->phoneNumber()),
                'address' => fake()->prefecture().fake()->city().fake()->ward().fake()->streetAddress(),
                'building' => fake()->optional()->secondaryAddress(),
                'detail' => fake()->realText(100),
            ]);

            $tagsCount = fake()->numberBetween(1, 3);
            $tagIds = Tag::inRandomOrder()->limit($tagsCount)->pluck('id');
            $contact->tags()->attach($tagIds);
        }

    }
}
