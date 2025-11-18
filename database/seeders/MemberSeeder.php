<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            ['name' => 'Andi Pratama'],
            ['name' => 'Bunga Lestari'],
            ['name' => 'Cahyo Nugroho'],
        ] as $attributes) {
            Member::create($attributes);
        }
    }
}
