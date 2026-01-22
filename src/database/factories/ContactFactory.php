<?php

namespace Database\Factories;

use App\Models\Contact;
use Illuminate\Database\Eloquent\Factories\Factory;

class ContactFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */

    protected $model = Contact::class;

    public function definition()
    {
        return [
            'category_id' => \App\Models\Category::inRandomOrder()->first()->id,

            'first_name' => $this->faker->firstName,
            'last_name'  => $this->faker->lastName,

            'gender' => $this->faker->randomElement(['male', 'female', 'other']),

            'email' => $this->faker->safeEmail,

            'tel' => $this->faker->phoneNumber,

            'address' => $this->faker->prefecture,

            'building' => $this->faker->optional()->secondaryAddress,

            'detail' => $this->faker->realText(120),
            //
        ];
    }
}
