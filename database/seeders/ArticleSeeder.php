<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $articles = [
            [
                'title' => 'Panduan Lengkap Memilih Bahan Wearpack & Seragam Tambang Standar K3',
                'slug' => 'panduan-memilih-bahan-wearpack-seragam-tambang-standar-k3',
                'image' => 'https://images.unsplash.com/photo-1581092160607-ee22621dd758?auto=format&fit=crop&w=800&q=80',
                'content' => '<p>Industri pertambangan, minyak & gas, serta manufaktur berat menuntut pakaian kerja yang bukan sekadar seragam, melainkan alat pelindung diri lini pertama (PPE). Dalam artikel ini, tim R&D Texforge mengulas karakteristik bahan katun twill flame-retardant, perlakuan anti-statis, dan reflektor scotchlite 3M untuk memastikan keselamatan pekerja di lapangan ekstrem.</p>
                <h4>1. Ketahanan Api (Flame Retardant)</h4>
                <p>Bahan bersertifikasi EN ISO 11612 memiliki kemampuan padam otomatis (self-extinguishing) saat terkena percikan api, mencegah kain meleleh ke kulit pekerja.</p>
                <h4>2. Sirkulasi Udara & Gramasi Kain</h4>
                <p>Gramasi ideal untuk wearpack tropis berkisar antara 220 - 280 GSM berbahan 100% cotton drill atau katun blend dengan teknologi quick-dry agar nyaman dipakai seharian.</p>
                <h4>3. Reflektor Visibilitas Tinggi</h4>
                <p>Penggunaan pita reflektor standar ANSI/ISEA 107 memastikan pekerja tetap terlihat jelas dalam kondisi pencahayaan rendah maupun saat shift malam.</p>',
            ],
            [
                'title' => 'Tren Sustainable Textile: Transisi Menuju Organic Cotton & Daur Ulang 2026',
                'slug' => 'tren-sustainable-textile-organic-cotton-daur-ulang-2026',
                'image' => 'https://images.unsplash.com/photo-1558769132-cb1aea458c5e?auto=format&fit=crop&w=800&q=80',
                'content' => '<p>Kesadaran konsumen global dan lokal terhadap dampak lingkungan telah mendorong industri fashion mengadopsi bahan ramah lingkungan. Texforge kini menyediakan lini produksi khusus berbahan Organic Cotton bersertifikat GOTS dan polyester daur ulang (rPET).</p>
                <h4>Mengapa Brand Lokal Perlu Beralih?</h4>
                <p>Brand yang mengedepankan nilai ramah lingkungan terbukti memiliki loyalitas pelanggan 40% lebih tinggi. Melalui sistem pewarnaan hemat air (low liquor dye machines) dan bahan kain bebas bahan kimia berbahaya standar OEKO-TEX, kami membantu brand Anda mewujudkan produk beretika tinggi tanpa mengorbankan kualitas tekstil.</p>',
            ],
            [
                'title' => 'Strategi Maklon Clothing Line: Dari Sample Prototyping Hingga Produksi Massal',
                'slug' => 'strategi-maklon-clothing-line-sample-prototyping-produksi-massal',
                'image' => 'https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80',
                'content' => '<p>Bagi founder clothing brand, kesalahan fatal di tahap sampling dapat menghabiskan modal berharga. Texforge menawarkan solusi maklon full-package (Cut-Make-Trim / CMT + Full Service) yang transparan dan terstruktur.</p>
                <h4>Tahapan Kunci Sukses Produksi:</h4>
                <ul>
                    <li><strong>Tech Pack & Pattern Grading:</strong> Mengubah sketsa konsep menjadi pola digital akurat dengan sizing chart standar internasional.</li>
                    <li><strong>Lab Dip & Uji Handfeel:</strong> Pencocokan warna Pantone dan pemilihan benang katun combed 20s, 24s, atau heavyweight 16s.</li>
                    <li><strong>End-of-Line Quality Control:</strong> Pengecekan toleransi ukuran +/- 1 cm, kerapihan jahitan overdeck, dan ketahanan sablon/bordir.</li>
                </ul>',
            ],
            [
                'title' => 'Mengapa Standar Jahitan Garment Ekspor Berbeda dengan Konveksi Biasa?',
                'slug' => 'mengapa-standar-jahitan-garment-ekspor-berbeda-dengan-konveksi-biasa',
                'image' => 'https://images.unsplash.com/photo-1594938298603-c8148c4dae35?auto=format&fit=crop&w=800&q=80',
                'content' => '<p>Banyak brand mengalami kendala kualitas jahitan yang mudah lepas, susut setelah pencucian pertama, atau kerah melar. Di fasilitas manufaktur skala industri seperti Texforge, kami menerapkan SPI (Stitches Per Inch) terkalibrasi dan proses pre-shrunk fabric.</p>
                <p>Dengan 120+ unit mesin jahit programmable automatisasi dan jarum ganda, kami menjamin konsistensi 10.000 potong seragam sama persis dari potong pertama hingga terakhir.</p>',
            ],
        ];

        foreach ($articles as $art) {
            Article::updateOrCreate(
                ['slug' => $art['slug']],
                $art
            );
        }
    }
}
