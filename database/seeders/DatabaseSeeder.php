<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Client;
use App\Models\Contract;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Buat user
        $user = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);

        $this->call([
            UserSeeder::class,
                // tambahkan seeder lainnya
        ]);

        // Buat beberapa klien
        $clients = Client::factory()->count(10)->create();

        // Buat kontrak dengan berbagai status
        foreach ($clients as $client) {
            Contract::factory()->create([
                'client_id' => $client->id,
                'created_by' => $user->id,
                'status' => 'active',
                'end_date' => Carbon::now()->addDays(rand(1, 60))
            ]);

            Contract::factory()->create([
                'client_id' => $client->id,
                'created_by' => $user->id,
                'status' => 'grace_period',
                'end_date' => Carbon::now()->subDays(rand(1, 20))
            ]);
        }
    }
}