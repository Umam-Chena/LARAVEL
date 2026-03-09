<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'), // password parameter
        ]);

        $catFiksi = Category::create(['name' => 'Fiksi']);
        $catNonFiksi = Category::create(['name' => 'Non-Fiksi']);
        $catTeknologi = Category::create(['name' => 'Teknologi']);

        Product::create([
            'name' => 'Laskar Pelangi',
            'description' => 'Buku inspirasional anak-anak muda dari Belitong.',
            'price' => 75000,
            'stock' => 10,
            'image' => 'https://upload.wikimedia.org/wikipedia/id/8/8e/Laskar_pelangi_sampul.jpg',
            'category_id' => $catFiksi->id
        ]);

        Product::create([
            'name' => 'Sebuah Seni untuk Bersikap Bodo Amat',
            'description' => 'Pendekatan yang waras demi menjalani hidup yang baik.',
            'price' => 85000,
            'stock' => 20,
            'image' => 'https://m.media-amazon.com/images/I/71QKQ9mwV7L._SY466_.jpg',
            'category_id' => $catNonFiksi->id
        ]);

        Product::create([
            'name' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
            'description' => 'Buku wajib untuk software engineer dalam menulis clean code.',
            'price' => 150000,
            'stock' => 5,
            'image' => 'https://m.media-amazon.com/images/I/515iEcDr1GL._SY466_.jpg',
            'category_id' => $catTeknologi->id
        ]);

        Product::create([
            'name' => 'Bumi Manusia',
            'description' => 'Karya masterpiece dari Pramoedya Ananta Toer.',
            'price' => 95000,
            'stock' => 15,
            'image' => 'https://upload.wikimedia.org/wikipedia/id/1/15/Bumi_Manusia.jpg',
            'category_id' => $catFiksi->id
        ]);

        Product::create([
            'name' => 'Atomic Habits',
            'description' => 'Cara mudah dan menakjubkan untuk membentuk kebiasaan baik dan menghilangkan kebiasaan buruk.',
            'price' => 120000,
            'stock' => 30,
            'image' => 'https://m.media-amazon.com/images/I/81YkqyaFVEL._SY466_.jpg',
            'category_id' => $catNonFiksi->id
        ]);

        Product::create([
            'name' => 'The Pragmatic Programmer',
            'description' => 'Dari journeyman menjadi master programmer.',
            'price' => 175000,
            'stock' => 8,
            'image' => 'https://m.media-amazon.com/images/I/51W1sBPO7tL._SY466_.jpg',
            'category_id' => $catTeknologi->id
        ]);

        Product::create([
            'name' => 'Harry Potter dan Batu Bertuah',
            'description' => 'Petualangan sihir anak laki-laki yang bertahan hidup.',
            'price' => 110000,
            'stock' => 25,
            'image' => 'https://upload.wikimedia.org/wikipedia/id/8/8c/Harry_Potter_dan_Batu_Bertuah.jpg',
            'category_id' => $catFiksi->id
        ]);

        Product::create([
            'name' => 'Filosofi Teras',
            'description' => 'Filsafat Yunani-Romawi Kuno untuk mental tangguh masa kini.',
            'price' => 98000,
            'stock' => 45,
            'image' => 'https://m.media-amazon.com/images/I/41mXX5g291L._SY445_SX342_.jpg',
            'category_id' => $catNonFiksi->id
        ]);
    }
}
