<?php

namespace Database\Factories;

use App\Models\LibraryMember;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LibraryMember>
 */
class LibraryMemberFactory extends Factory
{
    protected $model = LibraryMember::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'member_code' => 'LOCAL-'.$this->faker->unique()->numerify('######'),
            'member_type' => 'local',
            'name' => $this->faker->name(),
            'membership_status' => 'active',
        ];
    }
}
