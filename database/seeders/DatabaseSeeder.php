<?php

namespace Database\Seeders;

use App\Models\User;
use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->count(10)->create();

        $this->call([
            ProductSeeder::class,
            OrderSeeder::class,
            PromocodeSeeder::class,
            CollectionSeeder::class,
            SubscriptionSeeder::class,
            UserSubscriptionSeeder::class,
        ]);
        foreach (range(1, 4) as $collectionId) {
            for ($i=0; $i < 4; $i++) {
                DB::table('collection_products')->insert([
                    'collection_id' => $collectionId,
                    'product_id' => $i + 1
            ]);
            }
        }
    }
}
