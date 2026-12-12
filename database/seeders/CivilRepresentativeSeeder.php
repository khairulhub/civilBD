<?php

namespace Database\Seeders;

use App\Models\CivilRepresentative;
use Illuminate\Database\Seeder;

class CivilRepresentativeSeeder extends Seeder
{
    public function run(): void
    {
        CivilRepresentative::create([
            'name' => 'Eng. Raj Islam',
            'email' => 'raj.islam@buildhomebd.com',
            'phone' => '+8801712345678',
            'specialization' => 'Structural Engineering',
            'is_available' => true,
        ]);

        CivilRepresentative::create([
            'name' => 'Eng. Ayesha Khan',
            'email' => 'ayesha.khan@buildhomebd.com',
            'phone' => '+8801787654321',
            'specialization' => 'Construction Management',
            'is_available' => true,
        ]);

        CivilRepresentative::create([
            'name' => 'Eng. Khaled Ahmed',
            'email' => 'khaled.ahmed@buildhomebd.com',
            'phone' => '+8801755555555',
            'specialization' => 'Electrical Engineering',
            'is_available' => true,
        ]);

        CivilRepresentative::create([
            'name' => 'Eng. Fatima Rahman',
            'email' => 'fatima.rahman@buildhomebd.com',
            'phone' => '+8801799999999',
            'specialization' => 'Project Coordination',
            'is_available' => true,
        ]);

        CivilRepresentative::create([
            'name' => 'Eng. Mohammad Ali',
            'email' => 'mohammad.ali@buildhomebd.com',
            'phone' => '+8801766666666',
            'specialization' => 'Civil Infrastructure',
            'is_available' => false,
        ]);
    }
}