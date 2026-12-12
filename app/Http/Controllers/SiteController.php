<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $products = Product::orderByDesc('is_featured')
            ->orderBy('id')
            ->get();

        $problems = [
            [
                'title' => 'Limbah Ampas Kopi',
                'description' => 'Ampas kopi menumpuk di TPA dan terurai tanpa oksigen, menghasilkan gas metana pemicu pemanasan global.',
                'stat' => 'Menumpuk tiap hari',
            ],
            [
                'title' => 'Pupuk Pabrik Ribet',
                'description' => 'Baunya menyengat, harga relatif mahal, takaran rumit harus dicampur dulu, dan berpotensi merusak tanah.',
                'stat' => 'Bau & sulit ditakar',
            ],
            [
                'title' => 'Malas Memupuk',
                'description' => '80% responden survei malas memupuk karena takut tangan kotor, terutama saat merawat tanaman indoor.',
                'stat' => '80% responden',
            ],
        ];

        $benefits = [
            [
                'title' => '100% Alami & Organik',
                'subtitle' => 'Bebas Bahan Kimia',
                'description' => 'Difermentasi murni dari ampas kopi, air cucian beras, dan EM4. Aman untuk tanaman hias, sayur, hingga tanaman dalam ruangan.',
            ],
            [
                'title' => 'Cepat Diserap & Multifungsi',
                'subtitle' => 'Nutrisi NPK Terfermentasi',
                'description' => 'Bentuk cair membuat unsur Nitrogen, Fosfor, dan Kalium lebih cepat diserap tanaman sekaligus membantu mengusir semut & bekicot.',
            ],
            [
                'title' => 'Praktis & Aman Indoor',
                'subtitle' => 'Tidak Bau, Tidak Kotor',
                'description' => 'Formula EM4 menetralisir bau busuk. Cukup kocok dan semprot langsung tanpa menakar air dan tanpa mengotori tangan.',
            ],
        ];

        $processSteps = [
            ['step' => '01', 'title' => 'Kumpulkan Bahan', 'detail' => 'Ampas kopi bersih dari kedai lokal & rumah tangga, air cucian beras, dan EM4.'],
            ['step' => '02', 'title' => 'Fermentasi 7–14 Hari', 'detail' => 'Seluruh bahan difermentasi dalam wadah tertutup untuk mengurai nutrisi & menetralisir bau.'],
            ['step' => '03', 'title' => 'Saring Jernih', 'detail' => 'Hasil fermentasi disaring rapat hingga menghasilkan cairan cokelat jernih yang tidak menyumbat nozzle.'],
            ['step' => '04', 'title' => 'Kemas Botol Spray', 'detail' => 'Dikemas dalam botol spray PET dengan nozzle mist halus dan stiker label anti-air.'],
        ];

        $howToUse = [
            [
                'number' => '1',
                'title' => 'Kocok',
                'description' => 'Kocok botol KopiSubur terlebih dahulu agar endapan nutrisi alami tercampur merata.',
            ],
            [
                'number' => '2',
                'title' => 'Semprot',
                'description' => 'Semprot merata ke daun dan media tanam cukup 2 kali seminggu tanpa perlu dilarutkan lagi.',
            ],
            [
                'number' => '3',
                'title' => 'Selesai',
                'description' => 'Tangan tetap bersih, ruangan tetap segar tanpa bau menyengat, dan tanaman tumbuh subur.',
            ],
        ];

        $comparisons = [
            ['aspect' => 'Bahan Baku', 'kopisubur' => 'Limbah ampas kopi (100% Organik)', 'factory' => 'Bahan kimia sintetis'],
            ['aspect' => 'Cara Aplikasi', 'kopisubur' => 'Siap semprot (tinggal kocok & semprot)', 'factory' => 'Harus ditakar & dilarutkan dulu'],
            ['aspect' => 'Aroma', 'kopisubur' => 'Segar, tidak berbau busuk (aman indoor)', 'factory' => 'Menyengat & mengganggu ruangan'],
            ['aspect' => 'Kebersihan Tangan', 'kopisubur' => 'Higienis, tangan tetap bersih', 'factory' => 'Mudah mengotori tangan'],
            ['aspect' => 'Harga', 'kopisubur' => 'Terjangkau (Rp 15.000 – Rp 20.000)', 'factory' => 'Relatif lebih mahal'],
        ];

        $impacts = [
            ['title' => 'Kurangi Sampah TPA', 'detail' => 'Mengalihkan limbah ampas kopi harian agar tidak berakhir di tempat pembuangan akhir.'],
            ['title' => 'Tekan Gas Metana', 'detail' => 'Mencegah pembusukan anaerobik ampas kopi yang memicu emisi gas rumah kaca.'],
            ['title' => '100% Bahan Alami', 'detail' => 'Mengurangi ketergantungan pada pupuk kimia sintetis di lingkungan rumah tangga.'],
            ['title' => 'Ekonomi Sirkular', 'detail' => 'Mengubah limbah rumah tangga & kedai kopi menjadi produk bernilai guna tinggi.'],
            ['title' => 'Aman Tanpa Bau', 'detail' => 'Nyaman untuk rumah, apartemen, teras, dan balkon perkotaan.'],
            ['title' => 'Dukung Mitra Lokal', 'detail' => 'Membuka kolaborasi ramah lingkungan bersama kedai kopi dan toko bunga lokal.'],
        ];

        return view('home', compact(
            'products',
            'problems',
            'benefits',
            'processSteps',
            'howToUse',
            'comparisons',
            'impacts'
        ));
    }

    public function about(): View
    {
        $designThinking = [
            [
                'stage' => 'Empathize',
                'subtitle' => 'Memahami Pengguna',
                'summary' => 'Wawancara langsung dengan ibu rumah tangga, teman, dan penghobi tanaman hias.',
                'highlight' => 'Temuan: 80% malas memupuk karena takut tangan kotor serta pupuk pabrik bau dan mahal.',
            ],
            [
                'stage' => 'Define',
                'subtitle' => 'Merumuskan Masalah',
                'summary' => 'Ampas kopi menumpuk di TPA memicu gas metana, sementara masyarakat butuh cara memupuk yang praktis dan higienis.',
                'highlight' => 'Fokus: Mengolah ampas kopi menjadi pupuk siap pakai tanpa bau dan tanpa repot.',
            ],
            [
                'stage' => 'Ideate',
                'subtitle' => 'Mencari Ide Solusi',
                'summary' => 'Memilih bentuk pupuk cair fermentasi (ampas kopi + air cucian beras + EM4) dibanding pupuk padat agar cepat diserap.',
                'highlight' => 'Inovasi kemasan botol spray siap semprot tanpa takar dan formula EM4 penetral bau.',
            ],
            [
                'stage' => 'Prototype',
                'subtitle' => 'Membuat Contoh Produk',
                'summary' => 'Produksi prototipe awal 10 botol spray PET 250 ml dengan nozzle mist halus, cairan tersaring jernih, dan label KopiSubur.',
                'highlight' => 'Total modal awal prototipe 10 botol: Rp 90.000 (Rp 9.000/botol).',
            ],
            [
                'stage' => 'Test',
                'subtitle' => 'Menguji ke Calon Pengguna',
                'summary' => 'Prototipe diuji langsung oleh responden untuk menilai higienitas, konsep, dan kesediaan membeli.',
                'highlight' => '100% beri skor 5/5 higienitas, 66,7% sangat tertarik, 100% minat beli di Rp 10.000–Rp 20.000.',
            ],
        ];

        $testPlans = [
            ['aspect' => 'Aroma', 'method' => 'Cium langsung dari botol', 'indicator' => 'Tidak bau busuk, aroma segar'],
            ['aspect' => 'Kebersihan', 'method' => 'Semprot tanpa sarung tangan', 'indicator' => 'Tangan bersih & tidak lengket'],
            ['aspect' => 'Kemudahan', 'method' => 'Tekan nozzle spray', 'indicator' => 'Semprotan halus & tidak tersumbat'],
            ['aspect' => 'Efektivitas', 'method' => 'Uji ke tanaman (1–2 minggu)', 'indicator' => 'Tanaman segar & hama berkurang'],
            ['aspect' => 'Ketahanan Kemasan', 'method' => 'Ciprat air / area lembap', 'indicator' => 'Stiker anti-air & botol tidak bocor'],
        ];

        $leanCanvas = [
            'problem' => 'Timbunan ampas kopi di TPA memicu emisi gas metana. Di sisi lain, 80% masyarakat malas memupuk karena pupuk pabrik berbau, takarannya rumit, dan mengotori tangan.',
            'solution' => 'Fermentasi ampas kopi + air cucian beras + EM4. Dikemas dalam botol spray 250 ml & 500 ml siap semprot.',
            'uvp' => 'Pupuk organik cair siap semprot dari limbah kopi yang praktis, tidak bau (higienis), murah, dan ramah lingkungan.',
            'unfair_advantage' => 'Akses bahan baku gratis dari ampas kopi kedai lokal & rumah tangga + formula fermentasi anti-bau yang sudah teruji.',
            'customer_segments' => 'Keluarga & tetangga (penghobi tanaman hias), komunitas urban farming, dan toko bunga lokal (Early Adopters: ibu-ibu komplek).',
            'key_metrics' => 'Jumlah penjualan botol per bulan, repeat order, jumlah mitra kedai kopi & toko bunga, serta jumlah ampas kopi yang didaur ulang.',
            'channels' => 'Penjualan langsung (keluarga, tetangga, kampus), media sosial (WhatsApp, Instagram, TikTok), titip jual toko bunga, dan marketplace.',
            'cost_structure' => 'Botol spray (Rp 5.000), stiker label (Rp 1.500), cairan EM4 (Rp 2.500) — total Rp 9.000/botol. Bahan utama (ampas kopi & air beras) gratis.',
            'revenue_streams' => 'Penjualan botol 250 ml (Rp 15.000), botol 500 ml (Rp 20.000), layanan isi ulang (refill), dan kerja sama titip jual toko bunga.',
        ];

        $projections = [
            ['target' => '10 botol', 'revenue' => 'Rp 150.000', 'cost' => 'Rp 90.000', 'profit' => 'Rp 60.000'],
            ['target' => '20 botol', 'revenue' => 'Rp 300.000', 'cost' => 'Rp 180.000', 'profit' => 'Rp 120.000'],
            ['target' => '40 botol', 'revenue' => 'Rp 600.000', 'cost' => 'Rp 360.000', 'profit' => 'Rp 240.000'],
        ];

        $roadmap = [
            ['step' => '01', 'title' => 'Uji Prototype', 'detail' => 'Menguji efektivitas ke tanaman hias selama 1 bulan dan menyempurnakan desain nozzle mist.'],
            ['step' => '02', 'title' => 'Produksi Pertama', 'detail' => 'Memproduksi 20–50 botol pertama dengan kemasan stiker anti-air (waterproof).'],
            ['step' => '03', 'title' => 'Mulai Berjualan', 'detail' => 'Meluncurkan produk secara langsung ke lingkungan sekitar, media sosial, dan ikut bazar kampus.'],
            ['step' => '04', 'title' => 'Kembangkan Jangkauan', 'detail' => 'Menambah varian ukuran 1 Liter dan menjalin kerja sama B2B dengan toko bunga lokal.'],
        ];

        $team = [
            [
                'name' => 'Anggias Jonathan',
                'nim' => '2026087001',
                'role' => 'CEO',
                'role_full' => 'Chief Executive Officer',
                'duties' => 'Memimpin tim, menentukan arah dan keputusan usaha, menjalin kerja sama dengan mitra, serta memantau perkembangan usaha secara keseluruhan.',
            ],
            [
                'name' => 'Luviana Kallisha',
                'nim' => '2026081046',
                'role' => 'COO',
                'role_full' => 'Chief Operating Officer',
                'duties' => 'Mengatur proses produksi, pengumpulan bahan baku ampas kopi, pengemasan, kontrol kualitas, dan pengiriman atau penitipan produk.',
            ],
            [
                'name' => 'Amanda Salsabila',
                'nim' => '2026081052',
                'role' => 'CFO',
                'role_full' => 'Chief Financial Officer',
                'duties' => 'Mengatur keuangan, mencatat pemasukan dan pengeluaran, menghitung biaya produksi dan keuntungan, serta menyusun laporan usaha.',
            ],
        ];

        return view('about', compact(
            'designThinking',
            'testPlans',
            'leanCanvas',
            'projections',
            'roadmap',
            'team'
        ));
    }
}
