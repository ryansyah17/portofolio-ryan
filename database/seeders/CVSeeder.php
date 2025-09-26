<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CV;

class CVSeeder extends Seeder
{
    public function run(): void
    {
        CV::create([
            'personal_info' => [
                'name' => 'Nama Lengkap Anda',
                'title' => 'Full Stack Developer',
                'email' => 'email@example.com',
                'phone' => '+62 812-3456-7890',
                'address' => 'Jl. Contoh Alamat No. 123, Jakarta, Indonesia',
                'linkedin' => 'https://linkedin.com/in/namaprofile',
                'github' => 'https://github.com/username',
                'website' => 'https://websiteanda.com'
            ],
            'about_me' => 'Saya adalah Full Stack Developer dengan pengalaman 3+ tahun dalam pengembangan web aplikasi menggunakan Laravel, Vue.js, dan teknologi modern lainnya. Memiliki passion dalam menciptakan solusi digital yang efisien dan user-friendly.',
            'work_experiences' => [
                [
                    'position' => 'Senior Web Developer',
                    'company' => 'PT. Teknologi Maju Indonesia',
                    'start_date' => '2022-01',
                    'end_date' => null,
                    'current' => true,
                    'description' => 'Mengembangkan aplikasi e-commerce, memimpin tim developer, dan optimasi performa sistem.'
                ],
                [
                    'position' => 'Web Developer',
                    'company' => 'CV. Digital Solution',
                    'start_date' => '2020-03',
                    'end_date' => '2021-12',
                    'current' => false,
                    'description' => 'Membangun website company profile dan implementasi REST API untuk aplikasi mobile.'
                ]
            ],
            'educations' => [
                [
                    'institution' => 'Universitas Contoh',
                    'location' => 'Jakarta',
                    'degree' => 'Sarjana (S1)',
                    'major' => 'Teknik Informatika',
                    'gpa' => '3.75',
                    'start_date' => '2016',
                    'end_date' => '2020'
                ]
            ],
            'organizations' => [
                [
                    'name' => 'Google Developer Group Jakarta',
                    'position' => 'Member',
                    'start_date' => '2021',
                    'end_date' => null,
                    'description' => 'Aktif dalam kegiatan sharing knowledge tentang teknologi terbaru'
                ]
            ],
            'skills' => ['PHP', 'Laravel', 'JavaScript', 'Vue.js', 'MySQL', 'Git', 'REST API', 'Tailwind CSS'],
            'achievements' => [
                [
                    'title' => 'Best Employee of the Year',
                    'year' => '2023',
                    'description' => 'Penghargaan sebagai karyawan terbaik tahun 2023'
                ]
            ],
            'file_path' => null
        ]);
    }
}