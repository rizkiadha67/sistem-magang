<?php

namespace Database\Seeders;

use App\Models\Bimbingan;
use App\Models\Lamaran;
use App\Models\Logbook;
use App\Models\Lowongan;
use App\Models\Mahasiswa;
use App\Models\Mitra;
use App\Models\Penilaian;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        // ============================================================
        // 1. USERS — Dosen Pembimbing (3 orang)
        // ============================================================
        $dosenData = [
            ['name' => 'Dr. Budi Santoso, M.Kom.', 'email' => 'budi.santoso@kampus.com'],
            ['name' => 'Dr. Siti Nurhaliza, M.T.', 'email' => 'siti.nurhaliza@kampus.com'],
            ['name' => 'Prof. Agus Wijaya, Ph.D.', 'email' => 'agus.wijaya@kampus.com'],
        ];

        $dosens = [];
        foreach ($dosenData as $d) {
            $user = User::firstOrCreate(
            ['email' => $d['email']],
            ['name' => $d['name'], 'password' => Hash::make('password')]
            );
            $user->assignRole('dosen_pembimbing');
            $dosens[] = $user;
        }

        // ============================================================
        // 2. USERS + MITRA — Perusahaan Mitra (4 perusahaan)
        // ============================================================
        $mitraData = [
            [
                'user' => ['name' => 'PT Teknologi Nusantara', 'email' => 'hr@teknusantara.co.id'],
                'mitra' => [
                    'nama_perusahaan' => 'PT Teknologi Nusantara',
                    'nama_pic' => 'Rina Marlina',
                    'jabatan_pic' => 'HR Manager',
                    'email_pic' => 'rina@teknusantara.co.id',
                    'telepon_pic' => '081234567890',
                    'website' => 'https://teknusantara.co.id',
                    'bidang_usaha' => 'Teknologi Informasi',
                    'deskripsi' => 'Perusahaan teknologi yang bergerak di bidang pengembangan software enterprise dan solusi digital untuk industri.',
                    'alamat' => 'Jl. Sudirman No. 45, Jakarta Selatan, DKI Jakarta 12190',
                    'is_verified' => true,
                ],
            ],
            [
                'user' => ['name' => 'CV Kreatif Digital', 'email' => 'info@kreatifdigital.id'],
                'mitra' => [
                    'nama_perusahaan' => 'CV Kreatif Digital',
                    'nama_pic' => 'Dimas Prasetyo',
                    'jabatan_pic' => 'CEO',
                    'email_pic' => 'dimas@kreatifdigital.id',
                    'telepon_pic' => '082345678901',
                    'website' => 'https://kreatifdigital.id',
                    'bidang_usaha' => 'Digital Agency',
                    'deskripsi' => 'Agensi digital yang fokus pada pembuatan website, aplikasi mobile, dan strategi pemasaran digital.',
                    'alamat' => 'Jl. Braga No. 12, Bandung, Jawa Barat 40111',
                    'is_verified' => true,
                ],
            ],
            [
                'user' => ['name' => 'PT Data Cerdas Indonesia', 'email' => 'contact@datacerdas.com'],
                'mitra' => [
                    'nama_perusahaan' => 'PT Data Cerdas Indonesia',
                    'nama_pic' => 'Anisa Rahma',
                    'jabatan_pic' => 'Head of Talent',
                    'email_pic' => 'anisa@datacerdas.com',
                    'telepon_pic' => '083456789012',
                    'website' => 'https://datacerdas.com',
                    'bidang_usaha' => 'Data Analytics & AI',
                    'deskripsi' => 'Perusahaan yang menyediakan layanan analisis data, machine learning, dan kecerdasan buatan untuk berbagai sektor.',
                    'alamat' => 'Jl. Gatot Subroto Kav. 72, Jakarta Selatan, DKI Jakarta 12780',
                    'is_verified' => true,
                ],
            ],
            [
                'user' => ['name' => 'PT Infrastruktur Maju', 'email' => 'admin@inframaju.co.id'],
                'mitra' => [
                    'nama_perusahaan' => 'PT Infrastruktur Maju',
                    'nama_pic' => 'Herman Tanjung',
                    'jabatan_pic' => 'General Manager',
                    'email_pic' => 'herman@inframaju.co.id',
                    'telepon_pic' => '084567890123',
                    'website' => null,
                    'bidang_usaha' => 'Konstruksi & Infrastruktur',
                    'deskripsi' => 'Perusahaan konstruksi dan infrastruktur yang menangani proyek pembangunan jalan, jembatan, dan gedung perkantoran.',
                    'alamat' => 'Jl. Ahmad Yani No. 88, Surabaya, Jawa Timur 60234',
                    'is_verified' => false,
                ],
            ],
        ];

        $mitras = [];
        foreach ($mitraData as $md) {
            $user = User::firstOrCreate(
            ['email' => $md['user']['email']],
            ['name' => $md['user']['name'], 'password' => Hash::make('password')]
            );
            $user->assignRole('mitra');
            $mitra = Mitra::firstOrCreate(
            ['user_id' => $user->id],
                $md['mitra']
            );
            $mitras[] = $mitra;
        }

        // ============================================================
        // 3. USERS + MAHASISWA — 10 mahasiswa
        // ============================================================
        $mahasiswaData = [
            ['name' => 'Ahmad Fauzi', 'email' => 'ahmad.fauzi@student.kampus.com', 'nim' => '2023010001', 'prodi' => 'Teknik Informatika', 'ipk' => 3.75, 'semester' => 6],
            ['name' => 'Dewi Anggraeni', 'email' => 'dewi.anggraeni@student.kampus.com', 'nim' => '2023010002', 'prodi' => 'Teknik Informatika', 'ipk' => 3.82, 'semester' => 6],
            ['name' => 'Rizki Ramadhan', 'email' => 'rizki.ramadhan@student.kampus.com', 'nim' => '2023020001', 'prodi' => 'Sistem Informasi', 'ipk' => 3.45, 'semester' => 6],
            ['name' => 'Putri Ayu Lestari', 'email' => 'putri.ayu@student.kampus.com', 'nim' => '2023020002', 'prodi' => 'Sistem Informasi', 'ipk' => 3.91, 'semester' => 6],
            ['name' => 'Muhammad Ilham', 'email' => 'muhammad.ilham@student.kampus.com', 'nim' => '2023010003', 'prodi' => 'Teknik Informatika', 'ipk' => 3.20, 'semester' => 4],
            ['name' => 'Sari Indah Permata', 'email' => 'sari.indah@student.kampus.com', 'nim' => '2023030001', 'prodi' => 'Teknik Komputer', 'ipk' => 3.65, 'semester' => 6],
            ['name' => 'Bayu Aji Pratama', 'email' => 'bayu.aji@student.kampus.com', 'nim' => '2023010004', 'prodi' => 'Teknik Informatika', 'ipk' => 3.50, 'semester' => 8],
            ['name' => 'Nadia Safitri', 'email' => 'nadia.safitri@student.kampus.com', 'nim' => '2023020003', 'prodi' => 'Sistem Informasi', 'ipk' => 3.88, 'semester' => 6],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar.nugroho@student.kampus.com', 'nim' => '2023030002', 'prodi' => 'Teknik Komputer', 'ipk' => 3.10, 'semester' => 4],
            ['name' => 'Aulia Zahra', 'email' => 'aulia.zahra@student.kampus.com', 'nim' => '2023010005', 'prodi' => 'Teknik Informatika', 'ipk' => 3.72, 'semester' => 6],
        ];

        $mahasiswas = [];
        foreach ($mahasiswaData as $md) {
            $user = User::firstOrCreate(
            ['email' => $md['email']],
            ['name' => $md['name'], 'password' => Hash::make('password')]
            );
            $user->assignRole('mahasiswa');
            $mhs = Mahasiswa::firstOrCreate(
            ['nim' => $md['nim']],
            [
                'user_id' => $user->id,
                'prodi' => $md['prodi'],
                'ipk' => $md['ipk'],
                'semester' => $md['semester'],
                'is_validated' => true,
            ]
            );
            $mahasiswas[] = $mhs;
        }

        // ============================================================
        // 4. LOWONGAN MAGANG — 6 lowongan dari berbagai mitra
        // ============================================================
        $lowonganData = [
            ['mitra_idx' => 0, 'posisi' => 'Backend Developer Intern', 'deskripsi' => "Bergabung dengan tim backend untuk mengembangkan API menggunakan Laravel dan PostgreSQL. Akan terlibat dalam pengembangan fitur baru, code review, dan unit testing.", 'kuota' => 3, 'lokasi' => 'Jakarta Selatan', 'tipe_kerja' => 'Hybrid', 'kategori' => 'magang', 'status' => 'buka'],
            ['mitra_idx' => 0, 'posisi' => 'DevOps Engineer Intern', 'deskripsi' => "Membantu tim DevOps dalam mengelola infrastruktur cloud (AWS/GCP), CI/CD pipeline, dan monitoring sistem produksi.", 'kuota' => 1, 'lokasi' => 'Jakarta Selatan', 'tipe_kerja' => 'WFO', 'kategori' => 'magang', 'status' => 'buka'],
            ['mitra_idx' => 1, 'posisi' => 'UI/UX Designer Intern', 'deskripsi' => "Merancang antarmuka pengguna untuk proyek web dan mobile. Menggunakan Figma, melakukan user research, dan membuat prototype interaktif.", 'kuota' => 2, 'lokasi' => 'Bandung', 'tipe_kerja' => 'WFH', 'kategori' => 'magang', 'status' => 'buka'],
            ['mitra_idx' => 1, 'posisi' => 'Frontend Developer (Full-time)', 'deskripsi' => "Mengembangkan antarmuka web menggunakan React.js/Next.js. Kolaborasi dengan tim desain untuk implementasi pixel-perfect UI.", 'kuota' => 2, 'lokasi' => 'Bandung', 'tipe_kerja' => 'Hybrid', 'kategori' => 'kerja', 'status' => 'buka'],
            ['mitra_idx' => 2, 'posisi' => 'Senior Data Analyst', 'deskripsi' => "Melakukan analisis data menggunakan Python, SQL, dan tools visualisasi (Metabase/Tableau). Membuat laporan insight untuk stakeholder.", 'kuota' => 2, 'lokasi' => 'Jakarta Selatan', 'tipe_kerja' => 'WFO', 'kategori' => 'kerja', 'status' => 'buka'],
            ['mitra_idx' => 3, 'posisi' => 'IT Support Specialist', 'deskripsi' => "Memberikan dukungan teknis untuk infrastruktur IT perusahaan, termasuk jaringan, server, dan perangkat pengguna.", 'kuota' => 1, 'lokasi' => 'Surabaya', 'tipe_kerja' => 'WFO', 'kategori' => 'kerja', 'status' => 'tutup'],
        ];

        $lowongans = [];
        foreach ($lowonganData as $ld) {
            $low = Lowongan::firstOrCreate(
            ['mitra_id' => $mitras[$ld['mitra_idx']]->id, 'posisi' => $ld['posisi']],
            [
                'deskripsi' => $ld['deskripsi'],
                'kuota' => $ld['kuota'],
                'lokasi' => $ld['lokasi'],
                'tipe_kerja' => $ld['tipe_kerja'],
                'kategori' => $ld['kategori'],
                'status' => $ld['status'],
            ]
            );
            $lowongans[] = $low;
        }

        // ============================================================
        // 5. LAMARAN — Beberapa mahasiswa melamar ke lowongan
        // ============================================================
        $lamaranData = [
            // Ahmad → Backend Dev (diterima)
            ['mhs_idx' => 0, 'low_idx' => 0, 'status' => 'diterima'],
            // Dewi → Backend Dev (diterima)
            ['mhs_idx' => 1, 'low_idx' => 0, 'status' => 'diterima'],
            // Rizki → Data Analyst (diterima)
            ['mhs_idx' => 2, 'low_idx' => 4, 'status' => 'diterima'],
            // Putri → UI/UX Designer (diterima)
            ['mhs_idx' => 3, 'low_idx' => 2, 'status' => 'diterima'],
            // Ilham → Frontend Dev (pending)
            ['mhs_idx' => 4, 'low_idx' => 3, 'status' => 'pending'],
            // Sari → DevOps (ditolak)
            ['mhs_idx' => 5, 'low_idx' => 1, 'status' => 'ditolak'],
            // Sari → Data Analyst (diterima)
            ['mhs_idx' => 5, 'low_idx' => 4, 'status' => 'diterima'],
            // Bayu → Backend Dev (diterima)
            ['mhs_idx' => 6, 'low_idx' => 0, 'status' => 'diterima'],
            // Nadia → Frontend Dev (pending)
            ['mhs_idx' => 7, 'low_idx' => 3, 'status' => 'pending'],
            // Fajar → IT Support (pending)
            ['mhs_idx' => 8, 'low_idx' => 5, 'status' => 'pending'],
            // Aulia → UI/UX Designer (diterima)
            ['mhs_idx' => 9, 'low_idx' => 2, 'status' => 'diterima'],
        ];

        foreach ($lamaranData as $la) {
            Lamaran::firstOrCreate(
            ['mahasiswa_nim' => $mahasiswas[$la['mhs_idx']]->nim, 'lowongan_id' => $lowongans[$la['low_idx']]->id],
            ['status' => $la['status']]
            );
        }

        // ============================================================
        // 6. BIMBINGAN — Assign dosen ke mahasiswa yang diterima
        // ============================================================
        $bimbinganData = [
            ['mhs_idx' => 0, 'dosen_idx' => 0, 'status' => 'aktif'], // Ahmad → Dr. Budi
            ['mhs_idx' => 1, 'dosen_idx' => 0, 'status' => 'aktif'], // Dewi → Dr. Budi
            ['mhs_idx' => 2, 'dosen_idx' => 1, 'status' => 'aktif'], // Rizki → Dr. Siti
            ['mhs_idx' => 3, 'dosen_idx' => 1, 'status' => 'aktif'], // Putri → Dr. Siti
            ['mhs_idx' => 5, 'dosen_idx' => 2, 'status' => 'aktif'], // Sari → Prof. Agus
            ['mhs_idx' => 6, 'dosen_idx' => 0, 'status' => 'selesai'], // Bayu → Dr. Budi (selesai)
            ['mhs_idx' => 9, 'dosen_idx' => 2, 'status' => 'aktif'], // Aulia → Prof. Agus
        ];

        foreach ($bimbinganData as $bd) {
            Bimbingan::firstOrCreate(
            ['mahasiswa_nim' => $mahasiswas[$bd['mhs_idx']]->nim, 'dosen_id' => $dosens[$bd['dosen_idx']]->id],
            ['status' => $bd['status']]
            );
        }

        // ============================================================
        // 7. LOGBOOK — Entri logbook dari beberapa mahasiswa
        // ============================================================
        $logbookEntries = [
            // Ahmad — 5 entri
            ['mhs_idx' => 0, 'tanggal' => '2026-02-17', 'aktivitas' => 'Orientasi dan pengenalan lingkungan kerja. Bertemu dengan tim backend dan mendapatkan akses ke repository kode.', 'status' => 'approved'],
            ['mhs_idx' => 0, 'tanggal' => '2026-02-18', 'aktivitas' => 'Setup development environment (Docker, Laravel, PostgreSQL). Membaca dokumentasi API yang sudah ada.', 'status' => 'approved'],
            ['mhs_idx' => 0, 'tanggal' => '2026-02-19', 'aktivitas' => 'Mengerjakan task pertama: membuat endpoint API untuk modul notifikasi. Berhasil menyelesaikan CRUD dasar.', 'status' => 'approved'],
            ['mhs_idx' => 0, 'tanggal' => '2026-02-20', 'aktivitas' => 'Code review dari senior developer. Melakukan perbaikan berdasarkan feedback terkait naming convention dan error handling.', 'status' => 'approved'],
            ['mhs_idx' => 0, 'tanggal' => '2026-02-21', 'aktivitas' => 'Menulis unit test untuk endpoint notifikasi. Belajar menggunakan PHPUnit dan database factory.', 'status' => 'pending'],

            // Dewi — 4 entri
            ['mhs_idx' => 1, 'tanggal' => '2026-02-17', 'aktivitas' => 'Orientasi bersama tim. Mendapat penjelasan tentang arsitektur microservice yang digunakan perusahaan.', 'status' => 'approved'],
            ['mhs_idx' => 1, 'tanggal' => '2026-02-18', 'aktivitas' => 'Mempelajari codebase authentication service. Membuat catatan tentang flow OAuth2 yang diimplementasikan.', 'status' => 'approved'],
            ['mhs_idx' => 1, 'tanggal' => '2026-02-19', 'aktivitas' => 'Mengerjakan bug fix pada validasi token refresh. Berhasil menyelesaikan dan membuat PR.', 'status' => 'approved'],
            ['mhs_idx' => 1, 'tanggal' => '2026-02-20', 'aktivitas' => 'PR diapprove dan di-merge. Mulai mengerjakan fitur rate limiting pada API gateway.', 'status' => 'pending'],

            // Rizki — 3 entri
            ['mhs_idx' => 2, 'tanggal' => '2026-02-24', 'aktivitas' => 'Pengenalan tools analisis data: Python, Jupyter Notebook, dan Metabase. Setup environment lokal.', 'status' => 'approved'],
            ['mhs_idx' => 2, 'tanggal' => '2026-02-25', 'aktivitas' => 'Belajar query SQL kompleks untuk mengekstrak data penjualan. Membuat visualisasi awal menggunakan Metabase.', 'status' => 'approved'],
            ['mhs_idx' => 2, 'tanggal' => '2026-02-26', 'aktivitas' => 'Membuat dashboard sederhana untuk monitoring KPI harian. Presentasi hasil ke supervisor.', 'status' => 'pending'],

            // Putri — 3 entri
            ['mhs_idx' => 3, 'tanggal' => '2026-02-24', 'aktivitas' => 'Berkenalan dengan tim desain. Mempelajari design system dan brand guideline perusahaan.', 'status' => 'approved'],
            ['mhs_idx' => 3, 'tanggal' => '2026-02-25', 'aktivitas' => 'Melakukan user research untuk redesign halaman landing page. Mewawancarai 5 pengguna.', 'status' => 'approved'],
            ['mhs_idx' => 3, 'tanggal' => '2026-02-26', 'aktivitas' => 'Membuat wireframe dan mockup berdasarkan hasil research. Review bersama Lead Designer.', 'status' => 'rejected'],

            // Bayu — 2 entri (sudah selesai magang)
            ['mhs_idx' => 6, 'tanggal' => '2025-12-01', 'aktivitas' => 'Hari terakhir magang. Presentasi akhir proyek API gateway yang telah selesai dikerjakan selama 6 bulan.', 'status' => 'approved'],
            ['mhs_idx' => 6, 'tanggal' => '2025-12-02', 'aktivitas' => 'Melakukan knowledge transfer ke tim. Menulis dokumentasi lengkap untuk proyek yang dikerjakan.', 'status' => 'approved'],
        ];

        foreach ($logbookEntries as $lb) {
            Logbook::firstOrCreate(
            ['mahasiswa_nim' => $mahasiswas[$lb['mhs_idx']]->nim, 'tanggal' => $lb['tanggal']],
            ['aktivitas' => $lb['aktivitas'], 'status' => $lb['status']]
            );
        }

        // ============================================================
        // 8. PENILAIAN — Untuk mahasiswa yang sudah selesai (Bayu)
        // ============================================================
        Penilaian::firstOrCreate(
        ['mahasiswa_nim' => $mahasiswas[6]->nim], // Bayu
        [
            'nilai_mitra' => 85.50,
            'nilai_dosen' => 88.00,
            'nilai_akhir' => 86.75,
        ]
        );
        // ============================================================
        // 9. TESTIMONIALS — Peserta Magang & Kerja
        // ============================================================
        $testimonials = [
            [
                'nama' => 'Aditya Wijaya',
                'nim' => '21010001',
                'perusahaan_magang' => 'PT. Telkom Indonesia',
                'posisi' => 'Software Engineer Intern',
                'kutipan' => 'Pengalaman magang di Telkom melalui Pusat Karir sangat luar biasa. Saya belajar banyak teknologi baru dan budaya kerja profesional.',
                'angkatan' => '2021',
            ],
            [
                'nama' => 'Siti Aminah',
                'nim' => '21010045',
                'perusahaan_magang' => 'Gojek (Goto Group)',
                'posisi' => 'Product Management Intern',
                'kutipan' => 'Sistem lamarannya sangat memudahkan mahasiswa. Saya berhasil mendapatkan posisi impian saya berkat bimbingan dari Pusat Karir.',
                'angkatan' => '2021',
            ],
            [
                'nama' => 'Budi Setiawan',
                'nim' => '20010012',
                'perusahaan_magang' => 'PT. Bank Central Asia Tbk.',
                'posisi' => 'Data Analyst Intern',
                'kutipan' => 'Banyak pilihan lowongan dari mitra-mitra besar. Proses konversi SKS magang juga dibantu sepenuhnya oleh tim Pusat Karir.',
                'angkatan' => '2020',
            ],
            [
                'nama' => 'Rina Putri',
                'nim' => '21010089',
                'perusahaan_magang' => 'Tokopedia',
                'posisi' => 'UI/UX Design Intern',
                'kutipan' => 'Sangat merekomendasikan portal ini untuk teman-teman yang mencari tempat magang berkualitas. Informasinya selalu update.',
                'angkatan' => '2021',
            ],
            [
                'nama' => 'Dedi Kurniawan',
                'nim' => '20010056',
                'perusahaan_magang' => 'Traveloka',
                'posisi' => 'Backend Developer Intern',
                'kutipan' => 'Pusat Karir membantu saya dari persiapan CV hingga simulasi interview. Hasilnya, saya diterima magang di Traveloka!',
                'angkatan' => '2020',
            ],
            [
                'nama' => 'Lestari Wahyuni',
                'nim' => '22010023',
                'perusahaan_magang' => 'Shopee Indonesia',
                'posisi' => 'Marketing Intern',
                'kutipan' => 'Membangun koneksi dengan industri jadi jauh lebih mudah. Terima kasih Global Institute Pusat Karir!',
                'angkatan' => '2022',
            ],
        ];

        foreach ($testimonials as $t) {
            Testimonial::firstOrCreate(['nim' => $t['nim']], $t);
        }
    }
}
