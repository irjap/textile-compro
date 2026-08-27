<?php

namespace Database\Seeders;

use App\Models\Portfolio;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $portfolios = [
            [
                'title' => 'Heavy-Duty Flame Retardant Mining Coverall',
                'category' => 'Corporate & Workwear',
                'client' => 'PT Nusantara Petro Energi Tbk',
                'image_path' => 'https://images.unsplash.com/photo-1504917599217-d4dc5ebe6122?auto=format&fit=crop&w=800&q=80',
                'description' => 'Produksi 15.000 pcs wearpack anti-api bersertifikasi EN ISO 11612 dengan Scotchlite Reflective 3M dan sistem ventilasi sirkulasi udara ketiak untuk operasional tambang batubara Kalimantan.',
            ],
            [
                'title' => 'Oversized Heavyweight 260 GSM Cotton Boxy T-Shirt',
                'category' => 'Fashion Brand',
                'client' => 'URBN Label Streetwear Co.',
                'image_path' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=800&q=80',
                'description' => 'Produksi full-package 8.000 pcs kaos heavyweight combed 16s dengan rib kerah 3 cm anti-melar, sablon plastisol high-density, dan woven neck label kustom.',
            ],
            [
                'title' => 'Executive Oxford Corporate Shirts & Blazers',
                'category' => 'Corporate & Workwear',
                'client' => 'PT Bank Mandiri Mitra Utama',
                'image_path' => 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=800&q=80',
                'description' => 'Koleksi 22.000 set kemeja katun easy-iron 80s two-ply dan blazer wool-blend terstruktur untuk 45 kantor cabang di seluruh Indonesia.',
            ],
            [
                'title' => 'French Terry Heavy Hoodie & Sweatpants Capsule',
                'category' => 'Fashion Brand',
                'client' => 'Northbound Outdoor & Leisure',
                'image_path' => 'https://images.unsplash.com/photo-1556905055-8f358a7a47b2?auto=format&fit=crop&w=800&q=80',
                'description' => 'Lini maklon premium 5.000 pcs hoodie katun French Terry 380 GSM dengan bordir tatami 3D benang Madeira Jerman dan saku kangaroo bar-tack reinforce.',
            ],
            [
                'title' => 'Antibacterial Fluid-Resistant Medical Scrubs',
                'category' => 'Medical & Hospital',
                'client' => 'Siloam Hospital Network & Clinics',
                'image_path' => 'https://images.unsplash.com/photo-1584515979956-d9f6e5d09982?auto=format&fit=crop&w=800&q=80',
                'description' => 'Produksi 12.500 stel baju jaga dokter dan perawat berbahan 4-way stretch antimicrobial silver-ion yang tahan pencucian sterilisasi autoclave industri.',
            ],
            [
                'title' => 'Fine Dining & Luxury Resort Hospitality Uniforms',
                'category' => 'Hospitality & F&B',
                'client' => 'The Mulia Nusa Dua Luxury Resort',
                'image_path' => 'https://images.unsplash.com/photo-1517457373958-b7bdd4587205?auto=format&fit=crop&w=800&q=80',
                'description' => 'Seragam koki master chef breathable mesh, apron kanvas kulit sintetis, dan seragam front-office bermotif tenun jacquard kustom.',
            ],
            [
                'title' => 'Automotive Technical Pit Crew & Mechanic Wear',
                'category' => 'Corporate & Workwear',
                'client' => 'Astra Otoparts Technical Division',
                'image_path' => 'https://images.unsplash.com/photo-1619642751034-765dfdf7c58e?auto=format&fit=crop&w=800&q=80',
                'description' => 'Seragam teknisi anti-minyak (oil-repellent) dengan jahitan triple-stitch dan saku multifungsi ergonomis tahan gesekan.',
            ],
            [
                'title' => 'Vintage Washed Graphic T-Shirt Drop',
                'category' => 'Fashion Brand',
                'client' => 'Elysium Archives Studio',
                'image_path' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80',
                'description' => 'Produksi 6.000 pcs kaos proses acid enzyme wash dengan sentuhan distressed edge dan sablon discharge super-soft feel.',
            ],
        ];

        foreach ($portfolios as $port) {
            Portfolio::updateOrCreate(
                ['title' => $port['title']],
                $port
            );
        }
    }
}
