<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Topic;
class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::FindOrFail('351b2c2c-3c65-4997-b1ff-9e064e123c54');
        Topic::factory(3)->for($user)->create();
    }
}
