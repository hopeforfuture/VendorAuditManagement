<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->insert([
            ['name' => 'Admin'],
            ['name' => 'Account Manager'],
            ['name' => 'Client Anchor'],
            ['name' => 'Audit Manager'],
            ['name' => 'Audit Anchor'],
            ['name' => 'Auditor'],
            ['name' => 'Client Manager'],
            ['name' => 'Vendor (Client)'],
            ['name' => 'Vendor User - External'],
            ['name' => 'Processing Team Manager'],
            ['name' => 'Processing Team Member'],
        ]);
    }
}
