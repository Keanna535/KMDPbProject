<?php

namespace Database\Seeders;

use App\Models\Degree;
use App\Models\Course;
use App\Models\Person;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\UserAccount;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $it = Degree::firstOrCreate(['name' => 'BS Information Technology']);
        $cs = Degree::firstOrCreate(['name' => 'BS Computer Science']);
        $is = Degree::firstOrCreate(['name' => 'BS Information Systems']);
        $interfaceDesign = Course::firstOrCreate(['name' => 'Interface Design'], [
            'description' => 'Design usable web and application interfaces.',
        ]);
        $databaseSystems = Course::firstOrCreate(['name' => 'Database Systems'], [
            'description' => 'Model, normalize, and query relational databases.',
        ]);
        $programmingLogic = Course::firstOrCreate(['name' => 'Programming Logic'], [
            'description' => 'Build core programming and problem-solving skills.',
        ]);

        UserAccount::updateOrCreate([
            'username' => 'sysadmin',
        ], [
            'person_id' => null,
            'email' => 'sysadmin@local.test',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
            'is_active' => true,
            'is_password_changed' => true,
        ]);

        $keannaPerson = Person::updateOrCreate([
            'first_name' => 'Keanna',
            'last_name' => 'Perida',
        ], [
            'middle_name' => 'Michaela',
            'contact_number' => '+63 981 088 7893',
            'description' => 'Honor student and design lead for the KMP scaffold.',
        ]);

        $keannaAccount = UserAccount::updateOrCreate([
            'username' => 'keanna.perida',
        ], [
            'person_id' => $keannaPerson->id,
            'email' => 'keanna@student.local',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $keannaStudent = Student::updateOrCreate([
            'person_id' => $keannaPerson->id,
        ], [
            'degree_id' => $it->id,
        ]);
        $keannaStudent->courses()->syncWithoutDetaching([$interfaceDesign->id, $databaseSystems->id]);

        $alexiaPerson = Person::updateOrCreate([
            'first_name' => 'Alexia',
            'last_name' => 'Cayabyab',
        ], [
            'middle_name' => 'G.',
            'contact_number' => '+63 998 222 1010',
            'description' => 'Focuses on front-end systems and UX writing.',
        ]);

        $alexiaAccount = UserAccount::updateOrCreate([
            'username' => 'alexia.cayabyab',
        ], [
            'person_id' => $alexiaPerson->id,
            'email' => 'alexia@student.local',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $alexiaStudent = Student::updateOrCreate([
            'person_id' => $alexiaPerson->id,
        ], [
            'degree_id' => $cs->id,
        ]);
        $alexiaStudent->courses()->syncWithoutDetaching([$databaseSystems->id]);

        $adrianPerson = Person::updateOrCreate([
            'first_name' => 'Adrian',
            'last_name' => 'Cabic',
        ], [
            'middle_name' => 'R.',
            'contact_number' => '+63 977 120 4501',
            'description' => 'Handles quality checks and API integrations.',
        ]);

        $adrianAccount = UserAccount::updateOrCreate([
            'username' => 'adrian.cabic',
        ], [
            'person_id' => $adrianPerson->id,
            'email' => 'adrian@student.local',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'is_active' => true,
        ]);

        $adrianStudent = Student::updateOrCreate([
            'person_id' => $adrianPerson->id,
        ], [
            'degree_id' => $is->id,
        ]);
        $adrianStudent->courses()->syncWithoutDetaching([$programmingLogic->id]);

        $teacherPerson = Person::updateOrCreate([
            'first_name' => 'Maria',
            'last_name' => 'Santos',
        ], [
            'middle_name' => null,
            'contact_number' => '+63 912 345 6789',
            'description' => 'Faculty adviser for student records.',
        ]);

        UserAccount::updateOrCreate([
            'username' => 'maria.santos',
        ], [
            'person_id' => $teacherPerson->id,
            'email' => 'maria@teacher.local',
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'is_active' => true,
            'is_password_changed' => true,
        ]);

        Teacher::updateOrCreate([
            'person_id' => $teacherPerson->id,
        ]);
    }
}
