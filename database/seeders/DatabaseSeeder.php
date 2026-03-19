<?php

namespace Database\Seeders;

use App\Models\Lead;
use App\Models\LeadNote;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $users = User::factory(4)->create();
        $allUsers = $users->push($user);

        $leads = Lead::factory(10)->create([
            'assigned_user_id' => fn () => $allUsers->random()->id,
        ]);

        $leads->each(function (Lead $lead) use ($allUsers) {
            LeadNote::factory(rand(1, 3))->create([
                'lead_id' => $lead->id,
                'user_id' => $allUsers->random()->id,
            ]);
        });
    }
}
