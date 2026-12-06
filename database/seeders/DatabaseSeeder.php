<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * 12 buku contoh — SAMA seperti versi Python:
     * 4 karya domain publik tua + 8 karya contoh orisinal.
     * TIDAK memakai buku komersial berhak cipta, TIDAK memakai cover penerbit
     * asli (cover = gradasi CSS + inisial judul).
     */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@example.com'], [
            'name' => 'Admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);
        User::firstOrCreate(['email' => 'user@example.com'], [
            'name' => 'Pengguna Demo',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);

        if (Book::count() > 0) {
            return;
        }

        $books = [
            [
                'title' => 'Habis Gelap Terbitlah Terang', 'author' => 'Raden Adjeng Kartini',
                'synopsis' => 'Kumpulan surat Kartini tentang pendidikan, emansipasi, dan cita-cita perempuan Indonesia di awal abad ke-20. Karya domain publik (1911).',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-01-1', 'category' => 'Sejarah', 'type' => 'buku', 'stock' => 3, 'cover_color' => '#7a4a2b',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Surat dari Jepara', 'text' => 'Pagi ini aku menulis lagi dari beranda rumah. Di luar, anak-anak perempuan tetangga bermain sambil membawa buku tulis lusuh. Aku membayangkan suatu hari mereka bisa bersekolah setinggi apa pun yang mereka mau, tanpa ada yang menahan langkah mereka.'],
                    ['chapter' => 'Bab Contoh — Tentang Belajar', 'text' => 'Belajar bukan sekadar menghafal. Belajar adalah berani bertanya, berani berbeda pendapat, dan berani bermimpi. Surat ini hanyalah contoh isi untuk replika — isi lengkap buku aslinya berada di domain publik dan dapat dibaca di perpustakaan digital publik.'],
                ],
            ],
            [
                'title' => 'Max Havelaar', 'author' => 'Multatuli',
                'synopsis' => 'Novel klasik tahun 1860 tentang ketidakadilan sistem tanam paksa di Hindia Belanda. Karya domain publik.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-02-8', 'category' => 'Klasik', 'type' => 'buku', 'stock' => 2, 'cover_color' => '#2f5d3a',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Kedatangan di Lebak', 'text' => 'Kereta berhenti di stasiun kecil. Havelaar turun dengan koper tua dan setumpuk kertas laporan. Ia tahu tugas di Lebak tidak akan mudah: laporan-laporan itu bercerita tentang pungutan yang tidak pernah sampai ke telinga Batavia.'],
                    ['chapter' => 'Bab Contoh — Saidjah dan Adinda', 'text' => 'Di sebuah desa, Saidjah menanti Adinda di bawah pohon. Kisah mereka sederhana, tetapi dari kisah sederhana itulah Havelaar belajar bahwa angka-angka dalam laporan adalah manusia.'],
                ],
            ],
            [
                'title' => 'Hikayat Hang Tuah', 'author' => 'Anonim (sastra Melayu klasik)',
                'synopsis' => 'Hikayat Melayu klasik tentang Hang Tuah, laksamana Melaka yang setia. Karya anonim berabad-abad lalu, domain publik.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-03-5', 'category' => 'Klasik', 'type' => 'buku', 'stock' => 2, 'cover_color' => '#8a6d1b',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Di Istana Melaka', 'text' => 'Hang Tuah berlutut di hadapan Sultan. Keris di pinggangnya berkilau, tetapi yang lebih tajam adalah kesetiaannya. Di istana, kabar tentang Hang Jebat yang memberontak sampai juga ke telinganya.'],
                    ['chapter' => 'Bab Contoh — Persahabatan dan Setia', 'text' => 'Lima sahabat itu pernah bersumpah sehidup semati. Kini sumpah itu diuji: setia kepada raja, atau setia kepada sahabat?'],
                ],
            ],
            [
                'title' => 'Hikayat Amir Hamzah', 'author' => 'Anonim (sastra Melayu klasik)',
                'synopsis' => 'Epos Melayu klasik tentang Amir Hamzah. Karya anonim berabad-abad lalu, domain publik.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-04-2', 'category' => 'Klasik', 'type' => 'buku', 'stock' => 2, 'cover_color' => '#5b3a6e',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Amir Muda', 'text' => 'Amir Hamzah muda berlatih memanah sejak fajar. Panahnya jarang meleset, tetapi gurunya selalu mengingatkan: kekuatan tanpa kebijaksanaan hanyalah keberanian yang buta.'],
                    ['chapter' => 'Bab Contoh — Perjalanan Jauh', 'text' => 'Rombongan berangkat sebelum matahari terbit. Di depan mereka terbentang jalan panjang, dan di ujung jalan itu, sebuah kerajaan yang menanti jawaban.'],
                ],
            ],
            [
                'title' => 'Pagi di Pasar Senen', 'author' => 'Ayu Lestari (contoh orisinal)',
                'synopsis' => 'Novel contoh orisinal: kisah Mira, penjual buku bekas di Pasar Senen, yang menemukan surat misterius di dalam sebuah buku tua. Ditulis khusus untuk demo replika ini.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-05-9', 'category' => 'Fiksi', 'type' => 'buku', 'stock' => 5, 'cover_color' => '#a53b4d',
                'sample_content' => [
                    ['chapter' => 'Bab 1 — Lapak Nomor 12', 'text' => 'Mira membuka lapaknya pukul enam pagi, seperti biasa. Tumpukan buku bekas di depannya masih berembun. Di antara buku-buku itu, sebuah amplop kuning terselip — tanpa nama, tanpa perangko.'],
                    ['chapter' => 'Bab 2 — Surat Itu', 'text' => "Surat itu hanya berisi satu kalimat: 'Cari buku yang tidak pernah selesai dibaca.' Mira tertawa, lalu berhenti. Ia sadar ia pernah membaca kalimat itu sebelumnya — di buku yang sama, bertahun-tahun lalu."],
                ],
            ],
            [
                'title' => 'Kopi dan Kode', 'author' => 'Bimo Prasetyo (contoh orisinal)',
                'synopsis' => 'Novel contoh orisinal: Dimas, barista yang diam-diam belajar membuat aplikasi di sela menyeduh kopi, sampai aplikasinya dipakai satu kampung.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-06-6', 'category' => 'Fiksi', 'type' => 'buku', 'stock' => 4, 'cover_color' => '#3b4a6e',
                'sample_content' => [
                    ['chapter' => 'Bab 1 — Shift Pagi', 'text' => 'Mesin espresso mendesis. Dimas mencatat pesanan sambil mengingat satu baris kode yang semalam gagal jalan. Di kepalanya, kopi dan kode ternyata punya kesamaan: keduanya butuh takaran yang tepat.'],
                    ['chapter' => 'Bab 2 — Aplikasi Pertama', 'text' => "Aplikasi kasir sederhana itu akhirnya jalan di ponsel bekas milik warung. Pemilik warung tersenyum: 'Jadi sekarang saya tidak perlu mencatat di buku lagi?'"],
                ],
            ],
            [
                'title' => 'Taman di Atap Rumah', 'author' => 'Sari Wulandari (contoh orisinal)',
                'synopsis' => 'Buku anak contoh orisinal: Nara mengubah atap rumahnya menjadi taman kecil, dan satu demi satu tetangga ikut menanam.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-07-3', 'category' => 'Anak', 'type' => 'buku', 'stock' => 6, 'cover_color' => '#3a7d4f',
                'sample_content' => [
                    ['chapter' => 'Bab 1 — Benih Pertama', 'text' => "Nara menanam benih cabai di kaleng bekas. 'Tumbuh ya,' bisiknya setiap pagi. Seminggu kemudian, tunas hijau kecil menyembul — dan Nara berteriak kegirangan sampai satu gang mendengarnya."],
                    ['chapter' => 'Bab 2 — Taman Bersama', 'text' => 'Tetangga sebelah membawa pot, tetangga depan membawa tanah. Atap rumah Nara yang dulu kosong kini hijau, dan sore-sore di sana menjadi tempat berkumpul paling ramai.'],
                ],
            ],
            [
                'title' => 'Panduan Berkebun di Lahan Sempit', 'author' => 'Dewi Anggraini (contoh orisinal)',
                'synopsis' => 'Panduan praktis contoh orisinal: berkebun sayur dan rempah di balkon, teras, dan pekarangan sempit kota.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-08-0', 'category' => 'Nonfiksi', 'type' => 'buku', 'stock' => 4, 'cover_color' => '#6e7d2b',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Mulai dari Satu Pot', 'text' => 'Tidak perlu lahan luas untuk mulai berkebun. Satu pot, tanah yang gembur, dan sinar matahari pagi sudah cukup untuk kangkung atau cabai rawit. Bab contoh ini menjelaskan langkah dasarnya.'],
                    ['chapter' => 'Bab Contoh — Menyiram dengan Benar', 'text' => 'Siram pagi atau sore, jangan siang terik. Tanah yang terlalu basah sama buruknya dengan tanah yang kering — akar juga butuh bernapas.'],
                ],
            ],
            [
                'title' => 'Menulis Cerita Pendek', 'author' => 'Raka Firmansyah (contoh orisinal)',
                'synopsis' => 'Buku contoh orisinal tentang dasar-dasar menulis cerita pendek: ide, tokoh, konflik, dan akhir yang membekas.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-09-7', 'category' => 'Nonfiksi', 'type' => 'buku', 'stock' => 3, 'cover_color' => '#8a5a2b',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Dari Mana Ide Datang', 'text' => 'Ide tidak datang dari langit. Ia datang dari percakapan yang terdengar setengah, dari koran kemarin, dari antrean yang terlalu panjang. Tugas penulis adalah menangkapnya sebelum ia hilang.'],
                    ['chapter' => 'Bab Contoh — Akhir yang Membekas', 'text' => 'Akhir cerita yang baik tidak selalu menjawab segalanya. Kadang ia justru meninggalkan satu pertanyaan yang membuat pembaca menutup buku pelan-pelan, lalu diam sejenak.'],
                ],
            ],
            [
                'title' => 'Sejarah Kereta Api di Jawa', 'author' => 'Tim Penulis Contoh (orisinal)',
                'synopsis' => 'Buku contoh orisinal: perjalanan kereta api di Jawa dari masa awal sampai kini, dalam bahasa yang ringan.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-10-3', 'category' => 'Sejarah', 'type' => 'buku', 'stock' => 2, 'cover_color' => '#2b5a6e',
                'sample_content' => [
                    ['chapter' => 'Bab Contoh — Rel Pertama', 'text' => 'Rel pertama dibentangkan di tanah yang masih rawa. Para pekerja mengangkut bantalan kayu dari pagi sampai petang, dan setiap meter rel yang selesai terasa seperti kemenangan kecil.'],
                    ['chapter' => 'Bab Contoh — Stasiun-Stasiun Tua', 'text' => 'Stasiun tua menyimpan banyak cerita: perpisahan, kepulangan, dan janji yang diucapkan di peron. Arsitekturnya masih bisa dilihat sampai hari ini.'],
                ],
            ],
            [
                'title' => 'Majalah Ilmu — Edisi Contoh', 'author' => 'Redaksi Contoh',
                'synopsis' => 'Majalah contoh orisinal: sains populer untuk pembaca umum. Edisi contoh ini berisi artikel tentang langit, laut, dan tumbuhan. Durasi pinjam majalah: 12 jam.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-11-0', 'category' => 'Sains', 'type' => 'majalah', 'stock' => 10, 'cover_color' => '#7a2b5a',
                'sample_content' => [
                    ['chapter' => 'Artikel Contoh — Mengapa Langit Biru', 'text' => 'Cahaya matahari yang tampak putih sebenarnya terdiri dari banyak warna. Saat menembus atmosfer, cahaya biru lebih banyak tersebar ke segala arah — itulah sebabnya langit tampak biru.'],
                    ['chapter' => 'Artikel Contoh — Laut yang Tidak Tidur', 'text' => 'Arus laut bergerak tanpa henti, membawa panas dari khatulistiwa ke kutub. Tanpa arus ini, iklim bumi akan sangat berbeda.'],
                ],
            ],
            [
                'title' => 'Koran Pagi — Edisi Contoh', 'author' => 'Redaksi Contoh',
                'synopsis' => 'Koran contoh orisinal: berita contoh tentang kota, olahraga, dan budaya. Durasi pinjam koran: 12 jam.',
                'publisher' => 'Penerbit Contoh', 'isbn' => '978-602-0001-12-7', 'category' => 'Berita', 'type' => 'koran', 'stock' => 10, 'cover_color' => '#333333',
                'sample_content' => [
                    ['chapter' => 'Berita Contoh — Taman Kota Baru', 'text' => 'Pemerintah kota membuka taman baru di pusat kota. Warga sudah bisa berkunjung sejak akhir pekan ini, dengan area bermain anak dan jalur sepeda yang baru.'],
                    ['chapter' => 'Berita Contoh — Tim Sepak Bola Lokal Menang', 'text' => 'Tim sepak bola kota menang 2-0 pada laga kandang semalam. Dua gol dicetak pada babak kedua, disambut sorakan penonton yang memadati stadion.'],
                ],
            ],
        ];

        foreach ($books as $b) {
            $b['total_stock'] = $b['stock'];
            Book::create($b);
        }
    }
}
