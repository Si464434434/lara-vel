<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Admin',
            'email' => 'admin@school.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $class10A = SchoolClass::create([
            'name' => 'Grade 10',
            'section' => 'A',
            'academic_year' => '2026-2027',
        ]);

        $teacherUser = User::create([
            'name' => 'Teacher One',
            'email' => 'teacher1@school.com',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
        ]);

        $teacher = Teacher::create([
            'user_id' => $teacherUser->id,
            'employee_id' => 'EMP1001',
            'phone' => '9999999999',
            'specialization' => 'Mathematics',
        ]);

        $studentUser = User::create([
            'name' => 'Student One',
            'email' => 'student1@school.com',
            'password' => Hash::make('password123'),
            'role' => 'student',
        ]);

        Student::create([
            'user_id' => $studentUser->id,
            'class_id' => $class10A->id,
            'roll_no' => '1',
            'admission_no' => 'ADM1001',
            'phone' => '8888888888',
            'address' => 'Sample Address',
        ]);

        Subject::create([
            'name' => 'Mathematics',
            'code' => 'MATH-10A',
            'class_id' => $class10A->id,
            'teacher_id' => $teacher->id,
        ]);

        User::create([
            'name' => 'Demo Admin',
            'email' => 'admin2@school.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

    }
}
