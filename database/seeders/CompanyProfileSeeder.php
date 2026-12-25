<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\CompanySetting;
use App\Models\Inquiry;
use App\Models\Portfolio;
use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class CompanyProfileSeeder extends Seeder
{
    
    public function run(): void
    {
        User::updateOrCreate(
    ['email' => 'admin@nusantaradigital.co.id'],
    [
        'name' => 'Super Admin NDS',
        'password' => Hash::make('AdminNDS2026!'),
    ]
);
        // 1. Seed Company Settings
        $settings = [
            'company_name'    => 'Nusantara Digital Solution',
            'company_tagline' => 'Mitra Transformasi Rekayasa Web & Keamanan Siber',
            'about_us'        => 'Nusantara Digital Solution (NDS) adalah perusahaan pengembang perangkat lunak dan konsultan infrastruktur TI.',
            'contact_email'   => 'info@nusantaradigital.co.id',
            'contact_phone'   => '+62 711 445566',
            'address'         => 'Jl. Jend. Sudirman KM 3.5, Palembang, Sumatera Selatan',
        ];

        foreach ($settings as $key => $value) {
            CompanySetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        // 2. Seed Categories (Termasuk 'Artificial Intelligence' - Tantangan Mandiri)
        $categoryNames = [
            'Web Application',
            'Network & Cloud Infrastructure',
            'Cybersecurity Audit',
            'Enterprise System',
            'Artificial Intelligence', // Tantangan Mandiri
        ];

        $categories = [];
        foreach ($categoryNames as $name) {
            $categories[$name] = Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            );
        }

        // 3. Seed Services
        $services = [
            [
                'title'       => 'Custom Web Engineering',
                'icon'        => 'bi-window-stack',
                'excerpt'     => 'Pembangunan aplikasi web modern berbasis arsitektur MVC dan REST API.',
                'description' => 'Layanan pengembangan sistem informasi kustom dari database hingga UI responsif.',
            ],
            [
                'title'       => 'Server & Cloud Architecture',
                'icon'        => 'bi-hdd-network',
                'excerpt'     => 'Manajemen server Linux/Windows, virtualisasi, dan automasi backup.',
                'description' => 'Instalasi dan hardening infrastruktur server High Availability.',
            ],
            [
                'title'       => 'Vulnerability Assessment & Pentest',
                'icon'        => 'bi-shield-lock',
                'excerpt'     => 'Pengujian penetrasi dan audit celah keamanan aplikasi web.',
                'description' => 'Identifikasi dini celah kerentanan sistem informasi berstandar OWASP Top 10.',
            ],
        ];

        foreach ($services as $srv) {
            Service::updateOrCreate(
                ['slug' => Str::slug($srv['title'])],
                [
                    'title'       => $srv['title'],
                    'icon'        => $srv['icon'],
                    'excerpt'     => $srv['excerpt'],
                    'description' => $srv['description'],
                    'is_active'   => true,
                ]
            );
        }

        // 4. Seed Portfolios
        Portfolio::updateOrCreate(
            ['slug' => Str::slug('Portal Akademik Kampus Terpadu')],
            [
                'category_id'  => $categories['Web Application']->id,
                'title'        => 'Portal Akademik Kampus Terpadu',
                'client_name'  => 'Politeknik Nusantara',
                'image'        => 'portfolio-akademik.jpg',
                'description'  => 'Pengembangan sistem informasi manajemen perkuliahan.',
                'project_date' => '2026-04-10',
                'status'       => 'published',
            ]
        );

        Portfolio::updateOrCreate(
            ['slug' => Str::slug('Audit Keamanan Sistem Pembayaran QRIS')],
            [
                'category_id'  => $categories['Cybersecurity Audit']->id,
                'title'        => 'Audit Keamanan Sistem Pembayaran QRIS',
                'client_name'  => 'PT. FinTech Sriwijaya',
                'image'        => 'portfolio-security.jpg',
                'description'  => 'Pengujian penetrasi menyeluruh pada API transaksi.',
                'project_date' => '2026-08-22',
                'status'       => 'published',
            ]
        );

        // Portofolio AI Baru (Tantangan Mandiri)
        Portfolio::updateOrCreate(
            ['slug' => Str::slug('Sistem Deteksi Anomali Berbasis AI')],
            [
                'category_id'  => $categories['Artificial Intelligence']->id,
                'title'        => 'Sistem Deteksi Anomali Berbasis AI',
                'client_name'  => 'CyberShield Global',
                'image'        => 'portfolio-ai.jpg',
                'description'  => 'Implementasi machine learning untuk deteksi ancaman siber real-time.',
                'project_date' => '2026-09-15',
                'status'       => 'published',
                'project_url'  => 'https://ai.nusantaradigital.co.id', // Tantangan Mandiri
                'is_featured'  => true,                               // Tantangan Mandiri
            ]
        );

        // 5. Seed Inquiry (Tantangan Mandiri)
        Inquiry::create([
            'sender_name'  => 'Budi Santoso',
            'sender_email' => 'budi@perusahaan.com',
            'phone_number' => '081234567890',
            'subject'      => 'Konsultasi Penetrasi Keamanan Sistem',
            'message'      => 'Halo tim NDS, kami tertarik untuk melakukan audit keamanan pada web e-commerce kami.',
            'is_read'      => false,
        ]);
    }
}