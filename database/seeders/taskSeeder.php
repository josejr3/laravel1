<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $task = new Task();
        $task->title = 'Task 1';
        $task->description = 'Description for Task 1';
        $task->user_id = 1;
        $task->save();

        $task = new Task();
        $task->title = 'Tarea Compartida';
        $task->description = 'Tarea compartida de prueba';
        $task->user_id = 2;
        $task->save();
        User::find(1)->sharedTasks()->attach(2);
    }
}