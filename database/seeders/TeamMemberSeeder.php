<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'First Person', 'role' => 'Founder', 'bio' => 'One line about their experience.'],
            ['name' => 'Second Person', 'role' => 'Lead Designer', 'bio' => 'One line about their experience.'],
            ['name' => 'Third Person', 'role' => 'Developer', 'bio' => 'One line about their experience.'],
            ['name' => 'Fourth Person', 'role' => 'Account Manager', 'bio' => 'One line about their experience.'],
        ];

        foreach ($rows as $index => $row) {
            TeamMember::create([...$row, 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
