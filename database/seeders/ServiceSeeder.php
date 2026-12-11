<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['title' => 'Service one', 'description' => 'One or two sentences about the first service and the result the customer gets from it.'],
            ['title' => 'Service two', 'description' => 'One or two sentences about the second service and why it matters to the customer.'],
            ['title' => 'Service three', 'description' => 'One or two sentences about the third service and what makes it different.'],
            ['title' => 'Service four', 'description' => 'One or two sentences about the fourth service and who it is for.'],
        ];

        foreach ($rows as $index => $row) {
            Service::create([...$row, 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}
