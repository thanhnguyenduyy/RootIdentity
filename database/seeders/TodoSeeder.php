<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Todo;

/**
 * Seeder: Import all 15 mock todos from original React app
 */
class TodoSeeder extends Seeder
{
    public function run(): void
    {
        $todos = [
            ['root_id' => 1, 'title' => 'Change password for all business emails', 'deadline' => '2023-12-01', 'status' => 'pending'],
            ['root_id' => 1, 'title' => 'Update recovery phone number', 'deadline' => '2023-11-20', 'status' => 'completed'],
            ['root_id' => 1, 'title' => 'Renew domain subscription', 'deadline' => '2024-01-15', 'status' => 'pending'],
            ['root_id' => 2, 'title' => 'Verify new game login location', 'deadline' => '2023-10-30', 'status' => 'pending'],
            ['root_id' => 3, 'title' => 'Clean up spam folders', 'deadline' => '2023-11-05', 'status' => 'pending'],
            ['root_id' => 4, 'title' => 'Backup iCloud photos to hard drive', 'deadline' => '2023-12-25', 'status' => 'pending'],
            ['root_id' => 5, 'title' => 'Appeal account restriction', 'deadline' => '2023-10-25', 'status' => 'pending'],
            ['root_id' => 5, 'title' => 'Enable hardware 2FA key', 'deadline' => '2023-11-10', 'status' => 'completed'],
            ['root_id' => 6, 'title' => 'Delete account permanently', 'deadline' => '2023-12-31', 'status' => 'pending'],
            ['root_id' => 7, 'title' => 'Sync work contacts', 'deadline' => '2023-11-15', 'status' => 'completed'],
            ['root_id' => 8, 'title' => 'Update Xcode version', 'deadline' => '2023-11-01', 'status' => 'pending'],
            ['root_id' => 9, 'title' => 'Review family sharing plan', 'deadline' => '2023-11-30', 'status' => 'pending'],
            ['root_id' => 10, 'title' => 'Audit admin permissions', 'deadline' => '2023-12-10', 'status' => 'pending'],
            ['root_id' => 10, 'title' => 'Update corporate security policy', 'deadline' => '2023-12-20', 'status' => 'pending'],
            ['root_id' => 5, 'title' => 'Renew AWS Reserved Instances', 'deadline' => '2023-11-28', 'status' => 'pending'],
        ];

        foreach ($todos as $todo) {
            Todo::create($todo);
        }
    }
}
