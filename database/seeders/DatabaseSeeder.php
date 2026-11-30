<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Tourism;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Air Terjun', 'description' => 'Air terjun dan aliran sungai alami.'],
            ['name' => 'Hutan & Pegunungan', 'description' => 'Ruang hijau, hutan pinus, dan panorama perbukitan.'],
            ['name' => 'Danau & Waduk', 'description' => 'Danau, waduk, dan wisata air di sekitar Semarang.'],
            ['name' => 'Goa & Geologi', 'description' => 'Bentang alam unik dan jejak geologi Semarang.'],
        ])->mapWithKeys(function (array $category): array {
            $record = Category::firstOrCreate(
                ['name' => $category['name']],
                ['slug' => Str::slug($category['name']), 'description' => $category['description']],
            );

            return [$category['name'] => $record];
        });

        $places = [
            ['Curug Lawe', 'Air Terjun', 'Gunungpati', 'Kalisidi, Ungaran Barat', 10000, 'Air terjun tersembunyi di tengah hutan yang sejuk, cocok untuk pencinta trekking dan alam.', 'photo-1433086966358-54859d0ed716'],
            ['Curug Benowo', 'Air Terjun', 'Gunungpati', 'Kalisidi, Ungaran Barat', 10000, 'Perjalanan menuju Curug Benowo menyuguhkan jalur hijau dan suasana hutan yang menenangkan.', 'photo-1511497584788-876760111969'],
            ['Umbul Sidomukti', 'Hutan & Pegunungan', 'Bandungan', 'Desa Sidomukti, Bandungan', 15000, 'Destinasi dataran tinggi dengan kolam mata air, panorama pegunungan, dan udara segar.', 'photo-1470770841072-f978cf4d019e'],
            ['Goa Kreo', 'Goa & Geologi', 'Gunungpati', 'Kandri, Gunungpati', 10000, 'Kawasan wisata alam di sekitar waduk dengan goa batu dan hutan yang dihuni kera ekor panjang.', 'photo-1518837695005-2083093ee35b'],
            ['Brown Canyon', 'Goa & Geologi', 'Tembalang', 'Rowosari, Tembalang', 0, 'Tebing-tebing batu berwarna hangat membentuk lanskap unik yang menarik untuk dinikmati dari area aman.', 'photo-1470252649378-9c29740c9fa8'],
            ['Hutan Pinus Kayon', 'Hutan & Pegunungan', 'Getasan', 'Batur, Getasan, Kabupaten Semarang', 10000, 'Hutan pinus di lereng Merbabu dengan udara sejuk dan jalur jalan kaki di antara pepohonan.', 'photo-1448375240586-882707db888b'],
            ['Rawa Pening', 'Danau & Waduk', 'Bawen', 'Kecamatan Ambarawa dan Bawen', 0, 'Danau alami dengan pemandangan perbukitan dan aktivitas perahu di kawasan Ambarawa.', 'photo-1500375592092-40eb2168fd21'],
            ['Waduk Jatibarang', 'Danau & Waduk', 'Gunungpati', 'Kandri, Gunungpati', 0, 'Waduk di antara perbukitan hijau yang menjadi latar tenang untuk menikmati senja.', 'photo-1473116763249-2faaef81ccda'],
        ];

        foreach ($places as $index => [$name, $categoryName, $district, $address, $price, $description, $photoId]) {
            $slug = Str::slug($name);
            $image = 'https://images.unsplash.com/'.$photoId.'?auto=format&fit=crop&w=1400&q=85';

            Tourism::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categories[$categoryName]->id,
                    'name' => $name,
                    'district' => $district,
                    'address' => $address,
                    'description' => $description,
                    'opening_hours' => '08.00-17.00 WIB',
                    'ticket_price' => $price,
                    'image_url' => $image,
                    'gallery' => [$image],
                    'map_url' => 'https://www.google.com/maps/search/?api=1&query='.urlencode($name.', '.$address.', Semarang'),
                    'is_popular' => $index < 6,
                    'is_published' => true,
                ],
            );
        }

        User::firstOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@wisata-semarang.test')],
            [
                'name' => 'Admin Wisata Semarang',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'role' => 'admin',
            ],
        );
    }
}
