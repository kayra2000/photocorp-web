<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => $this->faker->word,
            'customer_id' => $this->faker->unique()->word,
            'customer_name' => $this->faker->name,
            'customer_email' => $this->faker->unique()->safeEmail,
            'contact' => $this->faker->phoneNumber,
            'mobile_no' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'state' => $this->faker->state,
            'city' => $this->faker->city,
            'pincode' => $this->faker->postcode,
            'gst_no' => $this->faker->word,
            'anniversary_date' => $this->faker->date,
            'date_of_birth' => $this->faker->date,
            'facebook_id' => $this->faker->userName,
            'instagram' => $this->faker->userName,
            'comments' => $this->faker->text,
            'status' => $this->faker->boolean,
        ];
    }
}
