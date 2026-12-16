<?php

namespace Database\Seeders;

use App\Models\CivilRepresentative;
use Illuminate\Database\Seeder;

class CivilRepresentativeSeeder extends Seeder
{
    public function run(): void
    {
        CivilRepresentative::updateOrCreate(
            ['email' => 'raj.islam@buildhomebd.com'],
            [
                'name' => 'Eng. Raj Islam',
                'phone' => '+8801712345678',
                'specialization' => 'Structural Engineering',
                'is_available' => true,
            ]
        );

        CivilRepresentative::updateOrCreate(
            ['email' => 'ayesha.khan@buildhomebd.com'],
            [
                'name' => 'Eng. Ayesha Khan',
                'phone' => '+8801787654321',
                'specialization' => 'Construction Management',
                'is_available' => true,
            ]
        );

        CivilRepresentative::updateOrCreate(
            ['email' => 'khaled.ahmed@buildhomebd.com'],
            [
                'name' => 'Eng. Khaled Ahmed',
                'phone' => '+8801755555555',
                'specialization' => 'Electrical Engineering',
                'is_available' => true,
            ]
        );

        CivilRepresentative::updateOrCreate(
            ['email' => 'fatima.rahman@buildhomebd.com'],
            [
                'name' => 'Eng. Fatima Rahman',
                'phone' => '+8801799999999',
                'specialization' => 'Project Coordination',
                'is_available' => true,
            ]
        );

        CivilRepresentative::updateOrCreate(
            ['email' => 'mohammad.ali@buildhomebd.com'],
            [
                'name' => 'Eng. Mohammad Ali',
                'phone' => '+8801766666666',
                'specialization' => 'Civil Infrastructure',
                'is_available' => false,
            ]
        );
    }
}
