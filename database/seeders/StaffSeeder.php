<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Staff;
use Illuminate\Support\Facades\Storage;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('staff');

        $staff = [
            ['name' => 'Mr. Lee Barnes', 'position' => 'Head of Department', 'phone' => '876-555-0101', 'email' => 'lbarnes@ithod.ucc.edu.jm', 'photo' => 'staff1.jpg'],
            ['name' => 'Ms. Angela Smith', 'position' => 'Senior Lecturer', 'phone' => '876-555-0102', 'email' => 'asmith@faculty.ucc.edu.jm', 'photo' => 'staff2.jpg'],
            ['name' => 'Dr. Michael Johnson', 'position' => 'Lecturer', 'phone' => '876-555-0103', 'email' => 'michael@faculty.ucc.edu.jm', 'photo' => 'staff3.jpg'],
            ['name' => 'Prof. Natasha Grant', 'position' => 'Lecturer', 'phone' => '876-555-0104', 'email' => 'nagrant@faculty.ucc.edu.jm.', 'photo' => 'staff4.jpg'],
            ['name' => 'Mr. Abberdeen Blake', 'position' => 'Program Coordinator', 'phone' => '876-555-0105', 'email' => 'ablake1@itprogrcoordinator.ucc.edu.jm', 'photo' => 'staff5.jpg'],
            ['name' => 'Mrs. Sabina Anderson', 'position' => 'It Help Desk Technician', 'phone' => '876-555-0106', 'email' => 'sanderson@ithelpdesk@ucc.edu.jm', 'photo' => 'staff6.jpg'],
        ];

        foreach ($staff as $member) {
            $source = database_path('seeders/photos/' . $member['photo']);
            if (is_file($source)) {
                Storage::disk('public')->put('staff/' . $member['photo'], file_get_contents($source));
            }

            $member['photo'] = 'staff/' . $member['photo'];
            Staff::updateOrCreate(['email' => $member['email']], $member);
        }
    }
}