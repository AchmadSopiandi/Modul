<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $user = User::firstOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'User',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $categoryNameColumn = Schema::hasColumn('categories', 'name') ? 'name' : 'category_name';
        $productNameColumn = Schema::hasColumn('products', 'name') ? 'name' : 'product_name';

        $categories = collect(['Elektronik', 'Gaming', 'Aksesoris'])->map(function (string $name) use ($categoryNameColumn) {
            return Category::firstOrCreate([$categoryNameColumn => $name]);
        });

        $laptop = Product::firstOrCreate(
            [$productNameColumn => 'Laptop Gaming'],
            [
                'user_id' => $admin->id,
                'price' => 15000000,
                'stock' => 5,
            ]
        );
        $laptop->categories()->sync([$categories[0]->id, $categories[1]->id]);

        $mouse = Product::firstOrCreate(
            [$productNameColumn => 'Mouse'],
            [
                'user_id' => $user->id,
                'price' => 250000,
                'stock' => 20,
            ]
        );
        $mouse->categories()->sync([$categories[0]->id, $categories[2]->id]);
    }
}
