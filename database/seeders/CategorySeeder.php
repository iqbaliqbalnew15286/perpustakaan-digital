<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Programming',
                'description' => 'Buku tentang pemrograman komputer dari dasar hingga lanjut',
            ],
            [
                'name' => 'Database',
                'description' => 'Buku tentang database dan manajemen data',
            ],
            [
                'name' => 'Web Development',
                'description' => 'Buku tentang pengembangan website dan teknologi web',
            ],
            [
                'name' => 'Mobile Development',
                'description' => 'Buku tentang pengembangan aplikasi mobile',
            ],
            [
                'name' => 'Network',
                'description' => 'Buku tentang jaringan komputer dan keamanan',
            ],
            [
                'name' => 'Security',
                'description' => 'Buku tentang keamanan siber dan ethical hacking',
            ],
            [
                'name' => 'UI/UX Design',
                'description' => 'Buku tentang desain antarmuka dan pengalaman pengguna',
            ],
            [
                'name' => 'Data Science',
                'description' => 'Buku tentang ilmu data, machine learning, dan AI',
            ],
            [
                'name' => 'DevOps',
                'description' => 'Buku tentang DevOps, CI/CD, dan infrastruktur',
            ],
            [
                'name' => 'Game Development',
                'description' => 'Buku tentang pengembangan game dan grafik komputer',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}

