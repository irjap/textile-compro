<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            'company_name' => 'PT TEXFORGE INDUSTRI TEKSTIL',
            'brand_name' => 'TEXFORGE',
            'tagline' => 'Precision Textile & Apparel Manufacturing for Enterprises & Dynamic Brands',
            'hero_title' => 'Manufaktur Garmen & Tekstil Presisi Skala B2B & Brand Maklon',
            'hero_subtitle' => 'Mitra produksi terpercaya untuk seragam korporat skala besar bersertifikasi K3 dan manufaktur clothing line lokal dengan standar kualitas global & fleksibilitas MOQ.',
            'about_company' => 'PT Texforge Industri Tekstil adalah pabrik manufaktur garmen terintegrasi yang beroperasi sejak 2008. Kami menggabungkan teknologi mesin potong otomatis CNC, lini jahit high-speed, serta laboratorium pengujian bahan in-house untuk memastikan setiap helai pakaian memiliki daya tahan maksimal dan presisi jahitan standar internasional.',
            'vision' => 'Menjadi pusat manufaktur tekstil dan garmen terdepan di Asia Tenggara yang memadukan keunggulan teknik industri, inovasi keberlanjutan (eco-textile), dan fleksibilitas produksi untuk mendukung pertumbuhan korporasi dan brand lokal.',
            'mission' => '1. Menyediakan solusi seragam kerja & wearpack berdaya tahan tinggi dengan kepatuhan standar keselamatan kerja (K3).\n2. Mendukung ekosistem clothing brand lokal dengan layanan maklon full-package (OEM/ODM) dari pemilihan benang hingga packaging siap jual.\n3. Mengedepankan efisiensi produksi berbasis teknologi otomatisasi, ketepatan waktu pengiriman (on-time delivery), dan kontrol kualitas berlapis.\n4. Menerapkan praktik manufaktur ramah lingkungan melalui pengelolaan limbah bertanggung jawab dan bahan kain bersertifikat OEKO-TEX.',
            'phone' => '+62 21 8989 7700',
            'email' => 'commercial@texforge.co.id',
            'whatsapp' => '+62 812 8899 7700',
            'address' => 'Kawasan Industri Jababeka V, Blok C-12 No. 88, Cikarang, Jawa Barat 17530, Indonesia',
            'operational_hours' => 'Senin - Jumat: 08:00 - 17:00 WIB | Sabtu (Shift Produksi): 08:00 - 14:00 WIB',
            'capacity_monthly' => '750.000',
            'capacity_unit' => 'Pcs/Bulan',
            'experience_years' => '18+',
            'clients_count' => '350+',
            'satisfaction_rate' => '99.4%',
            'iso_certification' => 'ISO 9001:2015 & OEKO-TEX Standard 100 Certified',
        ];

        foreach ($settings as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
