-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 18 Des 2026 pada 07.30
-- Versi server: 8.0.30
-- Versi PHP: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cvsattva`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `berandas`
--

CREATE TABLE `berandas` (
  `id` bigint UNSIGNED NOT NULL,
  `slogan_utama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_slogan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar_hero` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `berandas`
--

INSERT INTO `berandas` (`id`, `slogan_utama`, `sub_slogan`, `gambar_hero`, `created_at`, `updated_at`) VALUES
(1, 'Membangun Presisi, Mewujudkan Ambisi.', 'Solusi Konstruksi Modern dari Fondasi hingga Mahakarya', 'beranda/nb7hDk2mClMxFZ2HOztLX7y7bONvPnxxYi5Oa9Lh.jpg', '2026-06-24 09:48:00', '2026-09-25 07:31:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `faqproyeks`
--

CREATE TABLE `faqproyeks` (
  `id` bigint UNSIGNED NOT NULL,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `faqproyeks`
--

INSERT INTO `faqproyeks` (`id`, `pertanyaan`, `jawaban`, `created_at`, `updated_at`) VALUES
(6, 'Berapa lama waktu yang dibutuhkan untuk menyelesaikan satu desain proyek?', 'Tergantung pada kompleksitas dan luas bangunan. Untuk desain rumah tinggal standar, biasanya memakan waktu 2 hingga 4 minggu, mencakup konsep awal hingga gambar teknis (DED).', '2026-06-25 01:49:26', '2026-06-25 01:49:26'),
(7, 'Apakah SATTVA melayani jasa konstruksi saja atau desain saja?', 'Kami melayani keduanya. Anda bisa memesan jasa desain saja, atau paket lengkap (design & build) di mana kami bertanggung jawab dari tahap gambar hingga bangunan berdiri serah terima kunci.', '2026-06-25 01:49:43', '2026-06-25 01:49:43'),
(8, 'Bagaimana SATTVA mengelola anggaran agar tidak terjadi pembengkakan biaya?', 'Kami menyusun Rencana Anggaran Biaya (RAB) secara mendetail dan transparan di awal. Setiap pemilihan material akan disesuaikan dengan pagu anggaran yang telah disepakati tanpa mengurangi standar keamanan struktur.', '2026-06-25 01:50:00', '2026-06-25 01:50:00'),
(9, 'Apakah klien bisa menentukan material bangunan sendiri?', 'Tentu. Kami sangat terbuka untuk diskusi material. Tim arsitek kami akan memberikan rekomendasi material terbaik yang sesuai dengan konsep estetika cokelat-emas dan ketahanan jangka panjang bangunan Anda.', '2026-06-25 01:50:23', '2026-06-25 01:50:23'),
(10, 'Apakah SATTVA membantu dalam pengurusan izin bangunan (PBG/IMB)?1', 'Ya, untuk layanan design & build, kami dapat membantu menyiapkan dokumen teknis arsitektur yang diperlukan sebagai syarat pengajuan Persetujuan Bangunan Gedung (PBG) kepada pemerintah setempat.1', '2026-06-25 01:50:37', '2026-07-02 22:03:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `faqs`
--

CREATE TABLE `faqs` (
  `id` bigint UNSIGNED NOT NULL,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `faqs`
--

INSERT INTO `faqs` (`id`, `pertanyaan`, `jawaban`, `created_at`, `updated_at`) VALUES
(1, 'Apa spesialisasi utama dari CV SATTVA?', 'Kami adalah konsultan arsitektur dan konstruksi yang berfokus pada penggabungan estetika mewah dengan struktur linier yang presisi. Kami menangani proyek residensial eksklusif, kafe modern, hingga tata kelola interior perkantoran.', '2026-06-25 01:46:31', '2026-06-25 01:46:31'),
(3, 'Di mana area jangkauan layanan SATTVA?', 'Kantor utama kami berada di Sukabumi, Jawa Barat. Namun, kami melayani jasa desain arsitektur untuk seluruh wilayah Indonesia secara daring (online) dan melayani jasa konstruksi fisik untuk area Jawa Barat dan sekitarnya.', '2026-06-25 01:54:22', '2026-06-25 01:54:22'),
(4, 'Apakah konsultasi awal dikenakan biaya?', 'Kami menyediakan layanan konsultasi awal secara gratis untuk mendiskusikan visi, kebutuhan ruang, dan estimasi anggaran proyek Anda.', '2026-06-25 01:54:53', '2026-06-25 01:54:53'),
(5, 'Apakah konsultasi awal dikenakan biaya?', 'Kami menyediakan layanan konsultasi awal secara gratis untuk mendiskusikan visi, kebutuhan ruang, dan estimasi anggaran proyek Anda.', '2026-06-25 01:54:57', '2026-06-25 01:54:57'),
(6, 'Apakah konsultasi awal dikenakan biaya?', 'Kami menyediakan layanan konsultasi awal secara gratis untuk mendiskusikan visi, kebutuhan ruang, dan estimasi anggaran proyek Anda.1', '2026-06-25 01:55:01', '2026-07-02 22:04:15');

-- --------------------------------------------------------

--
-- Struktur dari tabel `galeri_karyawan`
--

CREATE TABLE `galeri_karyawan` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text,
  `foto` varchar(255) NOT NULL,
  `kategori` enum('Foto Utama','Foto Kegiatan') NOT NULL DEFAULT 'Foto Kegiatan',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `galeri_karyawan`
--

INSERT INTO `galeri_karyawan` (`id`, `judul`, `deskripsi`, `foto`, `kategori`, `created_at`, `updated_at`) VALUES
(1, 'Photo Studio', '-', 'galeri-karyawan/4jzZyzO3xhgAGO2YuX29QotjzhnAvQE2wBcq17mC.jpg', 'Foto Utama', '2026-09-29 03:13:39', '2026-09-29 04:18:08'),
(2, 'Kegiatan di Lapangan', '-', 'galeri-karyawan/V82kAEYU2jTuMimYQpKCm2S1bmKdehZlUGail3cQ.jpg', 'Foto Kegiatan', '2026-09-29 03:16:19', '2026-09-29 04:24:19'),
(3, 'Kegiatan di Lapangan', '-', 'galeri-karyawan/nbvAQFaQ5zmkpTPOWfeOquFcROX2koGJZ5WeGwQX.jpg', 'Foto Kegiatan', '2026-09-29 04:25:06', '2026-09-29 04:25:06'),
(4, 'Kegiatan di Lapangan', '-', 'galeri-karyawan/iJipsvzhOMMoyR0iE6ntGiwGD4ufKz9yy5Ererco.jpg', 'Foto Kegiatan', '2026-09-29 04:25:24', '2026-09-29 04:25:24'),
(5, 'Kegiatan di Lapangan', '-', 'galeri-karyawan/xub0ULY5FNa6KQgdmDry6GGoN4SiG1faWW3i434g.jpg', 'Foto Kegiatan', '2026-09-29 04:25:43', '2026-09-29 04:25:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `informasi_perusahaan`
--

CREATE TABLE `informasi_perusahaan` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `informasi_perusahaan`
--

INSERT INTO `informasi_perusahaan` (`id`, `judul`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Berpengalaman Lebih Dari 10 Tahun', 'Kami memiliki pengalaman dalam menangani berbagai proyek konstruksi dengan standar kualitas yang tinggi.', '2026-09-23 19:29:02', '2026-09-25 07:29:59'),
(3, 'Tim Solid & Berpengalaman', 'Didukung oleh tenaga ahli yang profesional dan berpengalaman di bidangnya.', '2026-09-25 07:10:02', '2026-09-25 07:10:02'),
(4, 'Inovatif & Berkualitas', 'Menggabungkan desain, teknologi dan metode konstruksi modern untuk menghasilkan karya terbaik.', '2026-09-25 07:10:15', '2026-09-25 07:10:15'),
(5, 'Komitmen Terhadap Klien', 'Kami berkomitmen memberikan pelayanan terbaik dari tahap konsultasi hingga proyek selesai dan diserahterimakan.', '2026-09-25 07:10:27', '2026-09-25 07:10:27');

-- --------------------------------------------------------

--
-- Struktur dari tabel `jadwal`
--

CREATE TABLE `jadwal` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `karyawan`
--

CREATE TABLE `karyawan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tim` enum('CEO','Perancangan dan Desain','Pelaksanaan Proyek','Pemasaran dan Pelayanan','Administrasi dan Keuangan','Manajemen') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notelepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `pengalaman` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `instagram` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `karyawan`
--

INSERT INTO `karyawan` (`id`, `nama`, `jabatan`, `tim`, `email`, `notelepon`, `alamat`, `deskripsi`, `pengalaman`, `instagram`, `linkedin`, `foto`, `created_at`, `updated_at`) VALUES
(7, 'Aditya Pratama, S.Ars.', 'Arsitek Utama / Principal Architect', 'CEO', 'aditya.pratama@cvsattva.com', '081234567890', 'Jl. Bhayangkara No. 42, Kel. Sriwidari, Kec. Gunungpuyuh, Kota Sukabumi', 'Arsitek utama yang berdedikasi tinggi dengan spesialisasi pada pendekatan desain struktural linear modern, denah ruang efisien, dan estetika minimalis mewah.', '6 Tahun di Bidang Arsitektur Residensial Mewah. Proyek Utama: Vila Eksklusif Selabintana & Revitalisasi Fasad Komersial Cikole.', 'aditya.ars_sattva', 'https://linkedin.com/in/adityapratama-architecture', 'karyawan/b6Dnajv8zYMxo7dYCbNE6z4LPHu8ml7U5XXfxRNr.jpg', '2026-07-03 01:26:49', '2026-09-04 00:45:05'),
(8, 'Fitri Handayani, S.P.', 'Senior Landscape Designer', 'Perancangan dan Desain', 'fitri.handayani@cvsattva.com', 'fitri.handayani@cvsattva.com', 'Perumahan Kebonjati Indah Blok C No. 12, Kec. Cikole, Kota Sukabumi', 'Perancang lanskap yang berfokus pada integrasi vegetasi tropis terstruktur untuk menciptakan harmoni alami yang menenangkan antara ruang luar dan bangunan induk', '4 Tahun di Bidang Arsitektur Lanskap. Proyek Utama: Penataan Taman Terbuka Hijau Komunal & Lanskap Rumah Privat Ciaul.', 'fitri.landscape', 'https://linkedin.com/in/fitrihandayani-landscape', 'karyawan/EYova9f9tGSWVQgXHpOFm9zA7RNqH5Dzb0tvgXbJ.jpg', '2026-07-03 01:29:11', '2026-07-03 01:29:11'),
(9, 'Rian Kurniawan, S.Ds.', 'Interior & Furniture Designer', 'Pelaksanaan Proyek', 'rian.kurniawan@cvsattva.com', '081955554321', 'Jl. RE. Martadinata No. 15, Kel. Cikole, Kec. Cikole, Kota Sukabumi', 'Desainer interior yang ahli dalam merancang tata ruang dalam eksklusif serta pembuatan furnitur kustom premium yang memadukan material kayu alami dengan aksen logam kuningan.', '5 Tahun di Bidang Desain Interior & Custom Furniture. Proyek Utama: Interior Kafe Modern di Pusat Kota Sukabumi & Walk-in Closet Hunian Mewah.', 'rian.interior_sattva', 'https://linkedin.com/in/riankurniawan-interior', 'karyawan/6YaWIVD3wvkYVd3qLN6IJuSIKQCJXyJbqHFIzyCP.jpg', '2026-07-03 01:30:27', '2026-07-03 01:30:27'),
(10, 'Hendra Wijaya, S.T.', 'Project Manager & Site Engineer', 'Pelaksanaan Proyek', 'hendra.wijaya@cvsattva.com', '082122228899', 'Jl. Kadudampit Km. 3, Kec. Kadudampit, Kabupaten Sukabumi', 'Pengawas lapangan profesional yang memastikan setiap detail cetak biru arsitektur dieksekusi dengan presisi tinggi, aman, serta didukung manajemen material yang transparan.', '7 Tahun di Bidang Manajemen Konstruksi Bangunan Baru & Renovasi Total. Proyek Utama: Konstruksi Struktur Linear Perkantoran Sukabumi.', 'hendra.build_sattva', 'https://linkedin.com/in/hendrawijaya-project', 'karyawan/cyi14BVRL7knyiABXPaIhZCjl6bM9AXa9n4GOyDo.jpg', '2026-07-03 01:32:43', '2026-07-03 01:32:43'),
(11, 'Siti Nurhaliza, A.Md.Ak.', 'Project Financial Administrator', 'Pelaksanaan Proyek', 'siti.nurhaliza@cvsattva.com', '085812345678', 'Jl. Suryakencana No. 88, Kel. Selabatu, Kec. Cikole, Kota Sukabumi', 'Staf administrasi keuangan yang bertanggung jawab atas penyusunan Rencana Anggaran Biaya (RAB) proyek, manajemen arus kas operasional, serta memastikan pelaporan keuangan berjalan dengan transparan dan akurat', '3 Tahun di Bidang Administrasi Konstruksi. Proyek Utama: Pengelolaan Anggaran Material Terpadu untuk Kluster Perumahan di Baros.', 'siti.admin_sattva', 'https://linkedin.com/in/sitinurhaliza-finance', 'karyawan/eXrATvyRXYtYhvXsRUFKHVpLBUVleR4gVqj3cMrL.jpg', '2026-07-03 01:35:12', '2026-07-03 01:35:12'),
(12, 'Fajar Ramadhan, S.T', 'Quality Control & Material Specialist', 'Pelaksanaan Proyek', 'fajar.ramadhan@cvsattva.com', '081399887766', 'Jl. Raya Sukabumi - Cianjur Km. 6, Kec. Sukaraja, Kabupaten Sukabumi', 'Spesialis kendali mutu material yang bertugas memastikan seluruh bahan bangunan—mulai dari kayu premium hingga aksen logam kuningan—memenuhi standar kelayakan tertinggi sebelum diaplikasikan di lapangan.', '5 Tahun di Bidang Quality Control Bahan Bangunan. Proyek Utama: Inspeksi Struktur dan Finishing Interior Premium untuk Proyek Komersial di Sukaraja.', 'fajar.qc_sattva', 'https://linkedin.com/in/fajarramadhan-qc', 'karyawan/jGbPjgpBGbQL0Q1NGoWWq4C25mTC17dKjI9Bn6xk.jpg', '2026-07-03 01:36:23', '2026-07-03 01:36:23'),
(13, 'Raka Aditya Pratama', 'Senior Architect', 'Perancangan dan Desain', 'rizky.ramadhan@dummy-sattva.test', '0812-3456-7801', 'Jl. Pelabuhan II No. 45, Kecamatan Warudoyong, Sukabumi', 'Arsitek yang berfokus pada perancangan bangunan hunian dan komersial dengan pendekatan modern, fungsional, dan memperhatikan kebutuhan pengguna.', 'Berpengalaman dalam perancangan rumah tinggal, renovasi bangunan komersial, serta penyusunan gambar kerja dan koordinasi desain dengan tim konstruksi.', '@raka.arch', 'https://linkedin.com/in/raka-aditya-pratama', 'karyawan/fBXWV5SsEahv8dSFxrmzIKjtS53FfucbDPgufGtx.jpg', '2026-09-06 00:21:25', '2026-09-08 09:31:30'),
(14, 'Nabila Putri Ramadhani', 'Architect', 'Perancangan dan Desain', 'nabila.putri@cvsattva.test', '0813-7002-2402', 'Jl. Ciaul Pasir No. 18, Kecamatan Cikole, Sukabumi', 'Arsitek yang memiliki minat pada desain hunian modern dan pengembangan konsep ruang yang nyaman serta efisien.', 'Terlibat dalam beberapa proyek desain rumah tinggal, pengembangan fasad bangunan, dan pembuatan gambar kerja arsitektur.', '@nabilap.arch', 'https://linkedin.com/in/nabila-putri-ramadhani', 'karyawan/QSv80K0VvgYWXUwINMiKVVvqGeXBH6PB4615CXp6.jpg', '2026-09-06 00:22:56', '2026-09-08 09:33:05'),
(15, 'Fajar Maulana', 'Interior Designer', 'Perancangan dan Desain', 'fajar.maulana@cvsattva.test', '0821-7003-2403', 'Jl. Bhayangkara No. 27, Kecamatan Gunungpuyuh, Sukabumi', 'Desainer yang berfokus pada interior dan visualisasi ruang dengan perpaduan antara estetika, fungsi, dan karakter pengguna.', 'Menangani desain interior rumah tinggal, ruang kerja, dan area komersial serta membuat visualisasi 3D untuk kebutuhan presentasi proyek.', '@fajarmaulana.design', 'https://linkedin.com/in/fajar-maulana', 'karyawan/iJWwYI2smPxuR5caCnxRtuOiZ0etYXC0cwFWPhBI.jpg', '2026-09-06 00:24:29', '2026-09-08 09:32:08'),
(16, 'Aulia Rahmawati', 'Graphic & 3D Designer', 'Perancangan dan Desain', 'aulia.rahmawati@cvsattva.test', '0857-7004-2404', 'Jl. Selabintana No. 62, Kecamatan Sukabumi, Sukabumi', 'Desainer yang menangani kebutuhan visual perusahaan, presentasi proyek, serta visualisasi tiga dimensi untuk mendukung proses perancangan.', 'Berpengalaman membuat materi presentasi proyek, konsep visual, rendering 3D, serta kebutuhan desain digital perusahaan.', '@auliar.design', 'https://linkedin.com/in/aulia-rahmawati', 'karyawan/Y9QxmYrYl3M0pecrsMqh4yTEyvmagNk5KqMgVxbn.jpg', '2026-09-06 00:25:52', '2026-09-08 09:33:28'),
(18, 'Andri Setiawan', 'Construction Supervisor', 'Pelaksanaan Proyek', 'andri.setiawan@cvsattva.test', '0819-7006-2406', 'Jl. Raya Sukaraja No. 76, Kecamatan Sukaraja, Sukabumi', 'upervisor konstruksi yang berfokus pada koordinasi pekerjaan lapangan, pengawasan tenaga kerja, dan pemantauan progres pembangunan', 'Berpengalaman dalam pengawasan pembangunan rumah tinggal dan bangunan komersial serta koordinasi pekerjaan struktur, arsitektur, dan finishing.', '@andri.construction', 'https://linkedin.com/in/andri-setiawan', 'karyawan/l3Cp3EUov8ushg9rskCBI2CLdESOQqtsHvtb0TiA.jpg', '2026-09-06 00:28:48', '2026-09-08 09:36:09'),
(19, 'Siti Nurhaliza', 'Administration Staff', 'Administrasi dan Keuangan', 'siti.nurhaliza@cvsattva.test', '0812-7007-2407', 'Jl. Veteran No. 22, Kecamatan Cikole, Sukabumi', 'Staf administrasi yang menangani pengelolaan dokumen, arsip perusahaan, surat-menyurat, dan kebutuhan administrasi proyek.', 'Mengelola administrasi dokumen proyek, pengarsipan kontrak, surat masuk dan keluar, serta membantu kebutuhan administrasi internal perusahaan.', '@sitinurhaliza', 'https://linkedin.com/in/siti-nurhaliza', 'karyawan/LF0AcSpzOn14JKplu3wHmlUL3eHoS5YUOohW1rgw.jpg', '2026-09-06 00:30:23', '2026-09-29 01:50:44'),
(20, 'Rizky Firmansyah', 'Administration Officer', 'Administrasi dan Keuangan', 'rizky.firmansyah@cvsattva.test', '0822-7008-2408', 'Jl. Pabuaran No. 15, Kecamatan Cibadak, Sukabumi', 'Administrasi yang bertanggung jawab terhadap pencatatan data, pengelolaan dokumen, dan mendukung kelancaran operasional', 'Menangani pendataan proyek, administrasi vendor, dokumentasi pekerjaan, serta pengelolaan arsip perusahaan.', '@rizky.firmansyah', 'https://linkedin.com/in/rizky-firmansyah', 'karyawan/x9waN1BnlSYHoZzTBn2mCXz8xFWnsaIfTKeeiAQ9.jpg', '2026-09-06 00:31:42', '2026-09-29 01:51:00'),
(21, 'Maya Puspitasari', 'Accounting Staff', 'Administrasi dan Keuangan', 'maya.puspitasari@cvsattva.test', '0856-7009-2409', 'Jl. Benteng No. 39, Kecamatan Warudoyong, Sukabumi', 'Staf accounting yang menangani pencatatan transaksi, pengelolaan data keuangan, dan membantu penyusunan laporan keuangan perusahaan.', 'Menangani pencatatan pemasukan dan pengeluaran, pengarsipan bukti transaksi, serta membantu proses rekonsiliasi dan laporan keuangan.', '@maya.puspita', 'https://linkedin.com/in/maya-puspitasari', 'karyawan/FfWwzLQQU6CidcP9JjZBlySxZwHKuPVG270WRC8S.jpg', '2026-09-06 00:32:47', '2026-09-29 01:51:23'),
(22, 'Ilham Ramadhan', 'Accounting Officer', 'Administrasi dan Keuangan', 'ilham.ramadhan@cvsattva.test', '0813-7010-2410', 'Jl. Nanggeleng No. 54, Kecamatan Citamiang, Sukabumi', 'Accounting Officer yang membantu pengelolaan administrasi keuangan, pencatatan transaksi, dan monitoring keuangan proyek.', 'Berpengalaman dalam pencatatan transaksi proyek, pengelolaan invoice, monitoring pembayaran, dan penyusunan rekapitulasi keuangan.', '@ilham.ramadhan', 'https://linkedin.com/in/ilham-ramadhan', 'karyawan/MwS3IZGh88BRwkocn5rtllK7cR2d6reLo7ftUA2w.jpg', '2026-09-06 00:34:30', '2026-09-29 01:51:41');

-- --------------------------------------------------------

--
-- Struktur dari tabel `klien`
--

CREATE TABLE `klien` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `klien`
--

INSERT INTO `klien` (`id`, `nama`, `logo`, `created_at`, `updated_at`) VALUES
(1, 'KSOP Marunda', 'klien/styynBnObhWQ9UyNVFI0I2lm3ecka8vldigcH3SP.png', '2026-09-25 02:57:46', '2026-10-03 01:33:54'),
(3, 'UPTD Tahura kota Depok', 'klien/gkHGsZonfidh6HG7F3tZwWsv3v7LIsQ367Yv5yAv.png', '2026-10-03 01:33:19', '2026-10-03 01:40:17'),
(4, 'Pemerintahan Kota Depok', 'klien/TKgIvmvs2EnaHirQ7kLSLs8GWdhi9juRKKbGzy8f.jpg', '2026-10-03 01:38:47', '2026-10-03 01:38:47'),
(5, 'PLN', 'klien/mpgEGkFcMCMqpo68TbGZBIt3sqexmQVNUJTElDq1.png', '2026-10-03 01:45:56', '2026-10-03 01:45:56'),
(6, 'Indihome', 'klien/k9KQo5iyH6fNO5haVYnIXMxbgfjUFykQ7fJK2fXg.png', '2026-10-03 01:49:19', '2026-10-03 01:49:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komen`
--

CREATE TABLE `komen` (
  `komen_id` bigint UNSIGNED NOT NULL,
  `proyek_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint DEFAULT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `komen`
--

INSERT INTO `komen` (`komen_id`, `proyek_id`, `nama`, `email`, `rating`, `isi`, `created_at`, `updated_at`) VALUES
(2, 5, 'fauzan yapping', 'logitechsport@gmail.com', 4, 'Wah bagus sekali rumah nya', '2026-06-25 01:35:18', '2026-06-25 01:35:18'),
(4, 14, 'Andi Firmansyah', 'andi.firmansyah@example.com', 5, 'Hasil desain rumahnya sangat sesuai dengan konsep Japandi yang kami inginkan. Tim juga cukup responsif saat melakukan revisi.', '2026-09-07 09:45:15', '2026-09-07 09:45:15'),
(5, 49, 'Rina Amelia', 'rina.amelia@example.com', 5, 'Apakah CV Sattva Abqary juga melayani jasa desain sekaligus pembangunan rumah sampai tahap finishing?', '2026-09-07 09:46:06', '2026-09-07 09:46:06'),
(6, 14, 'Fajar Nugraha', 'fajar.nugraha@example.com', 5, 'Konsep desain kafenya terlihat modern dan tetap nyaman. Penataan ruang dan area outdoor juga sangat menarik.', '2026-09-07 09:47:33', '2026-09-07 09:47:33'),
(7, 47, 'Nadia Putr', 'nadia@gmail.com', 4, 'Saya tertarik menggunakan jasa desain interior. Apakah bisa menyesuaikan desain dengan budget yang sudah ditentukan?', '2026-09-07 09:48:23', '2026-09-07 09:48:23'),
(8, 46, 'Dimas Kurniawan', 'dimaskurniawan@gmail.com', 4, 'Komunikasi dengan tim berjalan dengan baik dan revisi desain ditangani dengan cukup cepat. Hasil akhirnya juga sesuai dengan kebutuhan kami.', '2026-09-07 09:49:37', '2026-09-07 09:49:37'),
(9, 30, 'Gilang Ramadhan', 'gilang.ramadhan@example.com', 5, 'Saya suka dengan hasil desain interior yang ditampilkan. Detail material dan pencahayaan membuat konsep ruang terlihat lebih jelas.', '2026-09-07 09:51:04', '2026-09-07 09:51:04'),
(10, 46, 'Hendra Setiawan', 'hendrasetiawan@gmail.com', 5, 'Apakah tersedia layanan konsultasi untuk renivasi bagunan lama? saya ingin mempertahankan sebagian struktur sebagian struktur bangunan tetapi mengubah taampilan fasadnya', '2026-09-07 09:52:46', '2026-09-07 09:52:46'),
(11, 61, 'Dwi Anggraini', 'dwianggreni@gmail.com', 4, 'Area bermain terlihat jauh lebih cerah dan terawat setelah dilakukan pemeliharaan. Pagar pembatasnya juga terlihat lebih rapi sehingga memberikan rasa aman bagi pengunjung.', '2026-09-08 09:41:03', '2026-09-08 09:41:03'),
(12, 61, 'Rudi Hermawan', 'udi.hermawan@example.com', 5, 'Hasil perawatan arena bermain cukup memuaskan. Warna area bermain menjadi lebih menarik dan fasilitasnya terlihat lebih bersih serta nyaman digunakan oleh anak-anak.', '2026-09-08 09:41:55', '2026-09-08 09:41:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `komen_admin`
--

CREATE TABLE `komen_admin` (
  `id` bigint UNSIGNED NOT NULL,
  `komen_id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `balasan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `komen_admin`
--

INSERT INTO `komen_admin` (`id`, `komen_id`, `nama`, `balasan`, `created_at`, `updated_at`) VALUES
(1, 2, 'Super Admin', 'woww terimakasi semoga ini membantu kamua yaa!!', '2026-07-02 10:33:06', '2026-07-02 22:03:44');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kontak`
--

CREATE TABLE `kontak` (
  `id` bigint UNSIGNED NOT NULL,
  `kantor` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notelepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `linkwa` text COLLATE utf8mb4_unicode_ci,
  `linkmaps` text COLLATE utf8mb4_unicode_ci,
  `fotoqr` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kontak`
--

INSERT INTO `kontak` (`id`, `kantor`, `email`, `notelepon`, `linkwa`, `linkmaps`, `fotoqr`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Sukabumi, Jawa Barat', 'sattvaabqarycontract@gmail.com', '085723108497', 'https://www.emporioarchitect.com/desain-bangunan-komersial', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d262.11359765859254!2d106.95619094979936!3d-6.923605067051201!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sPCP%20II%20Jl.Kaliandra%202%20blok%20J%20No.07.%20Desa%2F%20Kelurahan%20Babakan%20Kecamatan%20Cibeureum%2C%20Kota%20Sukabumi%20!5e0!3m2!1sid!2sid!4v1788507477616!5m2!1sid!2sid\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"strict-origin-when-cross-origin\"></iframe>', 'kontak/jigfDoYnzOWpiovYrLBLnW1oOZCOQLBtZdMmrevZ.png', 'kontak/HjghnmvTDwcfOKXvOjc6VQSPpmGLVBT9DWO0S08N.jpg', '2026-06-22 02:40:22', '2026-09-04 00:43:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `layanan`
--

CREATE TABLE `layanan` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `layanan`
--

INSERT INTO `layanan` (`id`, `judul`, `deskripsi`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'Desain Arsitektur', 'Perancangan arsitektur yang mengutamakan fungsi, estetika, dan kebutuhan setiap proyek.', 'beranda/GgWi26IRV57rIMxFiTOC9egD60JY1RAJlrWXyuK3.jpg', '2026-09-23 23:19:05', '2026-10-03 00:01:22'),
(2, 'Interior', 'Perancangan interior yang memadukan fungsi, kenyamanan,material, dan estetika ruang.', 'beranda/G9HXVEcMWvzAFHJj8E5IWUrxOSY0McUQwLPIUmKz.jpg', '2026-09-24 20:56:49', '2026-10-03 00:01:44'),
(3, 'Exterior & Landscape', 'Penataan area luar bangunan dan lanskap yang selaras dengan karakter serta lingkungan proyek.', 'beranda/pGPTxCZXgz2qTrImbNxpyhQ86evfnPu8CtrD7W7P.jpg', '2026-09-25 08:13:37', '2026-10-03 00:02:00'),
(4, 'Konstruksi', 'Pelaksanaan pembangunan dan renovasi dengan memperhatikan kualitas, ketepatan, dan kebutuhan proyek.', 'beranda/MaXgQjawYOlt3IGItjmP7yzVNdQWGdW0initlbJT.jpg', '2026-09-25 08:14:19', '2026-10-03 00:02:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_12_12_061947_create_proyek_table', 1),
(6, '2025_12_21_050411_create_penghargaan_table', 1),
(7, '2025_12_21_051019_create_karyawan_table', 1),
(8, '2025_12_21_051649_create_perusahaan_table', 1),
(9, '2025_12_23_170707_create_komen_table', 1),
(10, '2025_12_23_173526_create_komen_admin_table', 1),
(11, '2025_12_25_123814_create_kontak_table', 1),
(12, '2025_12_25_140114_create_order_table', 1),
(13, '2025_12_27_005944_create_proyek_likes_table', 1),
(14, '2025_12_27_050438_create_proyek_detail_table', 1),
(15, '2025_12_27_051057_create_proyek_karyawan_table', 1),
(16, '2026_01_11_091812_create_jadwal_table', 1),
(17, '2026_06_20_053215_add_layanan_to_perusahaan_table', 1),
(18, '2026_06_20_065602_add_karyawan_table', 1),
(19, '2026_06_21_131250_create_proyek_galeris_table', 1),
(20, '2026_06_21_134303_add_video_to_proyek_table', 1),
(21, '2026_06_22_070457_add_pengalaman_to_karyawan_table', 2),
(22, '2026_06_22_095906_create_berandas_table', 3),
(23, '2026_06_22_154412_create_faqs_table', 4),
(24, '2026_06_22_163008_create_faqproyeks_table', 5),
(25, '2026_07_02_085207_add_persentase_and_modify_status_in_proyek_table', 6),
(26, '2026_07_02_085219_add_tingkat_urgensi_to_order_table', 6),
(27, '2026_09_23_114210_create_informasi_perusahaan_table', 7),
(28, '2026_09_23_123449_create_layanan_table', 8),
(29, '2026_09_23_124057_create_proses_kerja_table', 9),
(30, '2026_09_23_164001_make_informasi_perusahaan_fields_nullable', 10),
(31, '2026_09_24_032641_create_slogan_perusahaan_table', 11),
(32, '2026_09_23_124057_create_proseskerja_table', 11),
(33, '2026_09_23_124057_create_proseskerja_table', 11),
(34, '2026_09_25_083813_create_testimoni_table', 12),
(35, 'migration = 2026_09_25_083829_create_klien_table', 11),
(36, 'migration = 2026_09_25_083829_create_klien_table', 11);

-- --------------------------------------------------------

--
-- Struktur dari tabel `order`
--

CREATE TABLE `order` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notelepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Kontruksi','Desain Arsitektur') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` enum('Rumah','Kantor','Kafe','Taman','Interior','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','diproses','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tingkat_urgensi` enum('Low','Medium','High') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Low',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `order`
--

INSERT INTO `order` (`id`, `nama`, `email`, `notelepon`, `kategori`, `jenis`, `status`, `tingkat_urgensi`, `created_at`, `updated_at`) VALUES
(1, 'Alya Sekar Dwinurama', 'logitechsport@gmail.com', '08123345677', 'Kontruksi', 'Kantor', 'selesai', 'Low', '2026-06-24 00:50:52', '2026-07-02 10:40:36'),
(2, 'Anisa fadill', 'logitechsport@gmail.com', '081233456799', 'Kontruksi', 'Interior', 'diproses', 'Medium', '2026-07-02 11:56:09', '2026-09-02 01:35:20'),
(3, 'apiw', 'dwisekaralya168@gmail.com', '081233456799', 'Kontruksi', 'Kafe', 'selesai', 'High', '2026-07-02 12:09:27', '2026-09-10 23:28:00'),
(4, 'Andi Firmansyah', 'andi.firmansyah@example.com', '0812-3456-7811', 'Kontruksi', 'Rumah', 'pending', 'Low', '2026-09-07 09:35:48', '2026-09-07 09:35:48'),
(5, 'Rina Amelia', 'rina.amelia@example.com', '0813-4521-6792', 'Desain Arsitektur', 'Rumah', 'pending', 'Medium', '2026-09-07 09:36:31', '2026-09-07 09:36:31'),
(6, 'Fajar Maulana', 'fajar.nugraha@example.com', '0821-6743-2185', 'Kontruksi', 'Kafe', 'pending', 'High', '2026-09-07 09:37:24', '2026-09-07 09:37:24'),
(7, 'Sinta Maharani', 'sinta.maharani@example.com', '0857-3214-9086', 'Desain Arsitektur', 'Kantor', 'pending', 'Medium', '2026-09-07 09:38:02', '2026-09-07 09:38:02'),
(8, 'Reza Pratama', 'reza.pratama@example.com', '0812-8965-4371', 'Kontruksi', 'Taman', 'pending', 'Low', '2026-09-07 09:38:43', '2026-09-07 09:38:43'),
(9, 'Nadia Putri', 'nadia.putri@example.com', '0819-5678-2340', 'Desain Arsitektur', 'Interior', 'pending', 'Medium', '2026-09-07 09:39:18', '2026-09-07 09:39:18'),
(10, 'Dimas Kurniawan', 'dimas.kurniawan@example.com', '0822-4387-6519', 'Kontruksi', 'Kantor', 'pending', 'High', '2026-09-07 09:40:05', '2026-09-07 09:40:05'),
(11, 'Maya Sari', 'maya.sari@example.com', '0856-7192-3458', 'Desain Arsitektur', 'Kafe', 'pending', 'Low', '2026-09-07 09:40:40', '2026-09-07 09:40:40'),
(12, 'Gilang Ramadhan', 'gilangramachan@gmail.com', '0813-7854-2196', 'Kontruksi', 'Interior', 'pending', 'Medium', '2026-09-07 09:41:26', '2026-09-07 09:41:26'),
(13, 'Hendra Setiawan', 'hendrasetiawan@gmail.com', '0821-9345-7628', 'Desain Arsitektur', 'Lainnya', 'pending', 'Low', '2026-09-07 09:42:12', '2026-09-07 09:42:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `penghargaan`
--

CREATE TABLE `penghargaan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tahun` year NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `penghargaan`
--

INSERT INTO `penghargaan` (`id`, `nama`, `tahun`, `deskripsi`, `foto`, `created_at`, `updated_at`) VALUES
(3, 'Inovasi Desain Tebaik Japandi Modern Nasional', '2025', 'Penghargaan tingkat regional yang diberikan atas pencapaian arsitektur CV Sattva dalam merancang hunian konsep \'Japandi Modern\' yang memaksimalkan efisiensi sirkulasi udara alami dan pencahayaan ramah energi pada lahan terbatas di area urban.', '[\"penghargaan\\/l32dEKD8P70jXbTk2PveBvlDXEz4VV6d3CvXPQdq.jpg\",\"penghargaan\\/4U57XLpaOsrBEThihEYqVqFpJoSvhfER3M2EwVYt.jpg\",\"penghargaan\\/qaJZIGIMOqtal9V2HHY2uQBTVBB6fFbtByE827WG.jpg\"]', '2026-07-02 10:22:15', '2026-07-03 01:18:47'),
(5, 'Penghargaan Karya Arsitektur Terbaik Eksklusif Nasional', '2024', 'Dianugerahkan atas keberhasilan perancangan hunian privat berkonsep struktural linear modern yang mengutamakan efisiensi spasial tinggi tanpa mengorbankan nilai kemewahan material lokal.', '[\"penghargaan\\/io89Od09X6A9m7BaVm2A1GD899R7KtPtV8b9Yfh4.jpg\",\"penghargaan\\/F2KByMRZKAp14TSQ8izNhyxvHNryWyt6swFyh5eE.jpg\"]', '2026-07-03 01:15:41', '2026-07-03 01:15:41'),
(6, 'Pelopor Desain Lanskap Berkelanjutan & Hijau', '2025', 'Apresiasi tertinggi untuk integrasi tata ruang luar yang harmonis antara struktur bangunan utama dan vegetasi alami, menciptakan keselarasan ekologis yang menenangkan.', '[\"penghargaan\\/N9dqqyq5ZNysbnqnNsukNDKbTsJiTza0tKq1N24d.jpg\",\"penghargaan\\/pRUSGJ9KUgCJcbKyal6mtJHxQvzSXtUHPVpMX3Gx.jpg\"]', '2026-07-03 01:16:15', '2026-07-03 01:16:15'),
(7, 'Desain Interior Premium & Kustom Terbaik', '2025', 'Penghargaan atas keahlian eksekusi ruang dalam, memadukan estetika material kayu premium dengan aksen logam kuningan keemasan yang presisi, mewah, dan berkarakter kuat.', '[\"penghargaan\\/L2SLFuvCgxe2IMp9mxoP5ayPl8iDe56JpX0ea60P.jpg\",\"penghargaan\\/0U2beXwBKzBMQ7bjhISETLljda3cIJmMrxWehyoS.jpg\"]', '2026-07-03 01:16:54', '2026-07-03 01:16:54'),
(8, 'Studio Arsitektur Berbakat & Inovatif Tahun Ini', '2026', 'Diberikan kepada CV SATTVA sebagai studio arsitektur terdepan yang konsisten mewujudkan mimpi konstruksi klien lewat pendekatan profesionalisme tinggi dan visualisasi rancangan yang visioner.', '[\"penghargaan\\/w4jUBt8olQUsc1seJkZsRTCCKEC0XnKWybWh35uS.jpg\",\"penghargaan\\/hdTK1VpQmWxfFNMmtAU5mdSmJXOb1Erw5Yd7AfT8.jpg\"]', '2026-07-03 01:17:29', '2026-07-03 01:17:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `perusahaan`
--

CREATE TABLE `perusahaan` (
  `id` bigint UNSIGNED NOT NULL,
  `visimisi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `sejarah` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `maknalogo` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `layanan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto_sejarah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `perusahaan`
--

INSERT INTO `perusahaan` (`id`, `visimisi`, `sejarah`, `maknalogo`, `layanan`, `foto_sejarah`, `foto_logo`, `created_at`, `updated_at`) VALUES
(3, 'VISI:\r\nMenjadi studio arsitektur dan konstruksi terkemuka yang memadukan kemewahan struktural linear dengan efisiensi spasial, guna mewujudkan hunian yang berkarakter, estetis, dan bernilai investasi tinggi.\r\n\r\nMISI:\r\n1. Menyediakan layanan perancangan arsitektur premium dengan pendekatan detail yang presisi dan personal.\r\n2. Menjamin kualitas pelaksanaan konstruksi dan renovasi melalui standarisasi material terbaik serta manajemen proyek yang transparan.\r\n3. Menciptakan keselarasan antara estetika bangunan modern dengan elemen lanskap hijau terstruktur di setiap karya.', 'Didirikan dengan semangat untuk merespons kebutuhan pasar akan ruang hidup yang lebih bermakna, CV SATTVA tumbuh sebagai studio arsitektur yang berfokus pada kualitas dibanding kuantitas. Memulai perjalanannya dari proyek residensial privat, kini CV SATTVA telah dipercaya untuk menangani berbagai perancangan bangunan komersial, kantor, hingga manajemen konstruksi terpadu. Dedikasi kami pada garis desain yang tegas, jujur, dan mewah membawa perusahaan terus berkembang dalam melahirkan mahakarya yang fungsional dan abadi.', 'diambil dari filosofi bahasa Sanskerta yang berarti kemurnian, kebenaran, dan energi positif. Hal ini direpresentasikan dalam bentuk logo geometris linear yang kokoh namun tetap dinamis. Garis-garis tegas yang menyatu melambangkan komitmen profesionalisme, integritas struktural, serta sinergi yang harmonis antara arsitek, klien, dan alam sekitar demi menciptakan ruang hidup yang membawa ketenangan.', '[{\"judul\":\"PERANCANGAN ARSITEKTUR\",\"deskripsi\":\"Perancangan arsitektur premium dengan fokus pada garis geometris tegas, konsep denah ruang yang efisien, serta visualisasi 3D eksterior yang mewah dan modern.\",\"icon\":\"fa-solid fa-building\"},{\"judul\":\"ARSITEKTUR LANSKAP\",\"deskripsi\":\"Penyusunan tata ruang luar, pemilihan vegetasi, dan perancangan lanskap hijau terstruktur yang menyatu secara harmonis dengan bangunan induk.\",\"icon\":\"fa-solid fa-tree\"},{\"judul\":\"EKSEKUSI INTERIOR PREMIUM\",\"deskripsi\":\"Desain interior eksklusif dan pembuatan furnitur kustom yang memadukan material kayu pilihan dengan aksen logam kuningan atau emas yang elegan.\",\"icon\":\"fa-solid fa-couch\"}]', 'perusahaan/bHV9aKOevo7RFU7WlkdSC5tQoF8SNRFaeDskxjPm.jpg', 'perusahaan/6eRjdCIXrbzX4ricgAj4xwIDmnNdFWmSnHGap8O8.png', '2026-07-03 01:06:58', '2026-09-04 01:05:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proseskerja`
--

CREATE TABLE `proseskerja` (
  `id` bigint UNSIGNED NOT NULL,
  `nomor_step` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proseskerja`
--

INSERT INTO `proseskerja` (`id`, `nomor_step`, `judul`, `deskripsi`, `created_at`, `updated_at`) VALUES
(3, 'Step 1', 'Konsultasi', 'Kami memahami kebutuhan, keinginan, dan konsep awal yang Anda inginkan untuk proyek.', '2026-09-25 08:51:51', '2026-09-25 08:51:51'),
(4, 'Step 2', 'Survey', 'Tim melakukan survey lokasi untuk mengetahui kondisi dan kebutuhan proyek secara langsung.', '2026-09-25 08:52:45', '2026-09-25 08:52:45'),
(5, 'Step 3', 'Perencanaan & Desain', 'Konsep dikembangkan menjadi perencanaan dan desain yang sesuai dengan kebutuhan proyek.', '2026-09-25 08:53:44', '2026-09-25 08:53:44'),
(6, 'Step 4', 'Penawaran', 'Kami menyusun penawaran berdasarkan kebutuhan, desain, material, dan lingkup pekerjaan.', '2026-09-25 08:54:35', '2026-09-25 08:54:35'),
(7, 'Step 5', 'Pelaksanaan', 'Proyek mulai dilaksanakan sesuai perencanaan dengan proses yang terkoordinasi.', '2026-09-25 08:55:09', '2026-09-25 08:55:09'),
(8, 'Step 6', 'Penyelesaian', 'Setelah pekerjaan selesai, dilakukan pemeriksaan dan serah terima hasil proyek kepada klien.', '2026-09-25 08:55:55', '2026-09-25 09:03:13');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek`
--

CREATE TABLE `proyek` (
  `proyek_id` bigint UNSIGNED NOT NULL,
  `namaproyek` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategoriproyek` enum('Kontruksi','Desain Arsitektur') COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenisproyek` enum('Rumah','Kantor','Kafe','Taman','Interior','Lainnya') COLLATE utf8mb4_unicode_ci NOT NULL,
  `lokasi` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `klien` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggalmulai` date NOT NULL,
  `tanggalselesai` date NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Perencanaan',
  `persentase` int NOT NULL DEFAULT '0',
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `gambarproyek` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proyek`
--

INSERT INTO `proyek` (`proyek_id`, `namaproyek`, `kategoriproyek`, `jenisproyek`, `lokasi`, `klien`, `tanggalmulai`, `tanggalselesai`, `status`, `persentase`, `deskripsi`, `gambarproyek`, `video`, `created_at`, `updated_at`) VALUES
(4, 'Villa Modern Minimalis Cigadung', 'Kontruksi', 'Rumah', 'Cigadung, Bandung, Jawa Barat', ': Bpk. Aditya Nugraha', '2026-06-01', '2026-07-11', 'Serah Terima Kunci', 100, 'Pembangunan villa keluarga 3 lantai yang mengusung konsep ramah lingkungan dengan pendekatan material lokal. Desain bangunan memaksimalkan bukaan besar untuk sirkulasi udara alami khas dataran tinggi Bandung, dipadukan dengan aksen kayu eksterior dan dinding beton ekspos yang memberikan kesan modern sekaligus hangat.', 'gambarproyek/46tqDOt4S3DFdTI6ObbVuZMXO4gU9H3U5qTRh0vb.jpg', NULL, '2026-06-24 00:42:59', '2026-07-02 10:32:17'),
(5, 'Classic Luxury House Permata Hijau', 'Desain Arsitektur', 'Rumah', 'Permata Hijau, Kebayoran Lama, Jakarta Selatan', 'Ibu Sofia Wijaya', '2025-11-06', '2026-06-24', 'Selesai Dokumen', 100, 'yek renovasi total hunian mewah berkonsep klasik eropa abad pertengahan yang dimodernisasi. Menampilkan pilar-pilar megah pada fasad depan, pengerjaan detail cetakan dinding (molding) interior yang presisi, serta pemilihan material marmer kualitas premium pada seluruh lantai utama.', 'gambarproyek/1iPsvPOqkIIt6kmWTTRHZo529afJyJDvE1saVRoZ.jpg', NULL, '2026-06-24 00:45:29', '2026-09-08 09:06:42'),
(7, 'Perancangan Cetak Biru Rumah Tinggal Linear Ciaul', 'Desain Arsitektur', 'Rumah', 'Jl. Ciaul Pasir, Kel. Cisarua, Kec. Cikole, Kota Sukabumi', 'Ibu Citra Lestari', '2026-01-05', '2026-05-20', 'Selesai Dokumen', 100, 'Proyek pembuatan konsep visual dan denah teknis 2D/3D untuk hunian keluarga muda dengan pendekatan arsitektur modern linear yang memaksimalkan sirkulasi udara bersih.', 'gambarproyek/2A5LZUUuAZBAKIdFLwacm8qg2H3T8iWfme6ZzX2l.jpg', NULL, '2026-07-03 01:47:58', '2026-07-03 01:47:58'),
(8, 'Pembangunan Fisik Rumah Tropis Modern Selabintana', 'Kontruksi', 'Rumah', 'Jl. Selabintana Km. 5, Kp. Sudajaya, Kabupaten Sukabumi', 'Bapak Dr. Gunawan', '2026-02-04', '2026-10-15', 'Serah Terima Kunci', 100, 'Pelaksanaan konstruksi fisik bangunan baru dari pondasi awal hingga struktur atap baja ringan, menggunakan material dinding premium tahan lembap khas area pegunungan.', 'gambarproyek/I4Fi1X52QyrLstkYV1NlLaeBOYG60lL37viIbTYj.jpg', NULL, '2026-07-03 01:50:45', '2026-09-08 09:39:12'),
(9, 'Rancang Bangun (Design & Build) Vila Privat Kadudampit', 'Kontruksi', 'Rumah', 'Kawasan Dekat Pondok Halimun, Kec. Kadudampit, Kabupaten Sukabumi', 'Bapak Irwan Setiawan', '2026-04-01', '2026-12-12', 'Struktur Utama Bangunan', 50, 'Proyek menyeluruh mulai dari fase penggalian ide arsitektur hingga pembangunan fisik vila peristirahatan akhir pekan dengan material ekspos bata dan semen halus.', 'gambarproyek/dnKGIL4CxGqbev23jV6CUL7xJ5DqnFldqj2qD8Sv.jpg', NULL, '2026-07-03 01:53:21', '2026-07-03 01:53:21'),
(10, 'Konsep Desain Fasad & Denah Kantor Notaris Bhayangkara', 'Desain Arsitektur', 'Kantor', 'Jl. Bhayangkara No. 110, Kec. Gunungpuyuh, Kota Sukabumi', 'Ibu Linda Herawati, S.H., M.Kn.', '2025-04-01', '2025-12-12', 'Selesai Dokumen', 100, 'Perancangan ulang fasad eksterior bangunan agar terlihat lebih formal, megah, dan berwibawa dengan pilar-pilar linear beraksen emas tipis.', 'gambarproyek/snOyrWSH7zkMCOZjy8FZlbex8lOlGPon7EoDROah.jpg', NULL, '2026-07-03 01:56:38', '2026-09-08 09:07:45'),
(11, 'Renovasi Struktur & Perluasan Gedung Operasional Baros', 'Kontruksi', 'Kantor', 'Jl. Raya Baros, Kec. Baros, Kota Sukabumi', 'PT Sukabumi Maju Sejahtera', '2026-02-04', '2026-07-27', 'Finishing & Utilitas', 80, 'Pekerjaan sipil pembongkaran dinding sekat lama, peninggian plafon, serta penambahan struktur beton bertulang untuk ruangan rapat baru berkapasitas 30 orang', 'gambarproyek/ruEpg3h9UZL56ZTiFvx1SKGnQkcqtUT1B5eNdWnh.jpg', NULL, '2026-07-03 01:58:52', '2026-07-03 01:58:52'),
(12, 'Pembangunan Gedung Studio Kreatif Digital Cikole', 'Kontruksi', 'Kantor', 'Jl. Suryakencana, Kec. Cikole, Kota Sukabumi', 'Bapak Kevin Sanjaya (CEO Satelit Media)', '2026-05-15', '2027-01-05', 'Pematangan Lahan & Fondasi', 20, 'Pembangunan gedung perkantoran baru berkonsep open-space untuk perusahaan teknologi lokal, mengutamakan pencahayaan alami kaca masif.', 'gambarproyek/d11eZE25PCzLrEq8zmnzuf6pjvgFywcNiIoDiE2O.jpg', NULL, '2026-07-03 02:00:48', '2026-07-03 02:00:48'),
(13, 'Perancangan Visual 3D Kafe Estetik Kebonjati', 'Desain Arsitektur', 'Kafe', 'Jl. Kebonjati, Kec. Cikole, Kota Sukabumi', 'Bapak Roni Wijaya', '2026-04-02', '2026-05-03', 'Selesai Dokumen', 100, 'Desain arsitektur kedai kopi berkonsep ramah foto (instagramable) yang memadukan sudut lengkung dinding semen ekspos dengan furnitur kayu minimalis.', 'gambarproyek/sPSFAUUbOdYGlxTuP9wcUyi5jFoIfq9f6tL545FM.jpg', NULL, '2026-07-03 02:12:43', '2026-07-03 02:12:43'),
(14, 'Pembangunan Fisik Coffee Shop Rumah Kaca Sukaraja', 'Kontruksi', 'Kafe', 'Jl. Raya Sukabumi - Cianjur, Kec. Sukaraja, Kabupaten Sukabumi', 'Ibu Amelia Putri', '2026-04-10', '2026-09-20', 'Struktur Utama Bangunan', 50, 'Konstruksi kafe berstruktur rangka besi hitam dipadukan dengan dinding partisi kaca tempered tebal untuk memberikan pemandangan lepas 360 derajat.', 'gambarproyek/WNlnZWBrK6UjhlCQqOmshZZDN7OxWqmoELQjXI1l.jpg', NULL, '2026-07-03 02:14:52', '2026-07-03 03:38:07'),
(15, 'Pembuatan Resto & Lounge Semi-Terbuka Cisarua', 'Kontruksi', 'Kafe', 'Kawasan perbukitan Cisarua Sukabumi, Kota Sukabum', 'CV Kuliner Sukabumi Berkah', '2025-10-01', '2026-07-30', 'Serah Terima Kunci', 100, 'Rancang bangun area restoran keluarga dengan struktur atap pelana tinggi tanpa dinding sekat guna menangkap angin sejuk perbukitan secara maksimal.', 'gambarproyek/BKAmDWqRKZ1iqiZaQigd4wJazMFfoe9yDLt2ePOM.jpg', NULL, '2026-07-03 02:16:34', '2026-07-03 03:36:59'),
(16, 'Penataan Lanskap Area Terbuka Hijau Pujasera Sukabumi', 'Kontruksi', 'Taman', 'Pusat Kuliner Jl. Ahmad Yani, Kec. Cikole, Kota Sukabumi', 'Paguyuban UMKM Sukabumi', '2026-06-01', '2026-09-15', 'Pematangan Lahan & Fondasi', 20, 'Rancang bangun taman publik komunal terintegrasi yang menyediakan tempat duduk beton melingkar, pohon peneduh jenis Ketapang Kencana, dan pencahayaan taman bawah.', 'gambarproyek/bxLZZAoMP9dry1NKD31YdyjlLGnifXlWfHeqgbNI.jpg', NULL, '2026-07-03 02:18:36', '2026-09-03 01:41:25'),
(17, 'Desain Interior Kamar Tidur Utama Premium Selabintana', 'Desain Arsitektur', 'Interior', 'Vila Bukit Selabintana Blok D, Kabupaten Sukabumi', 'Bapak Randy Permana', '2026-04-13', '2026-05-05', 'Selesai Dokumen', 100, 'Pembuatan visualisasi detail 3D interior kamar utama bergaya hotel bintang lima, menggunakan panel dinding kayu (wood paneling) bergaris emas elegan.', 'gambarproyek/NuaInHLqHbbQXn9ELk9BW3E4qOmfCwtnf5SLo4vX.jpg', NULL, '2026-07-03 02:20:34', '2026-09-08 09:09:28'),
(18, 'Pemasangan (Fit-out) Interior Dapur & Kitchen Set Minimalis Baros', 'Desain Arsitektur', 'Interior', 'Perumahan Baros Kencana, Kec. Baros, Kota Sukabumi', 'Ibu Siti Aminah', '2026-01-05', '2026-03-20', 'Konsep & Layout', 20, 'Pemasangan kabinet dapur kustom menggunakan bahan dasar plywood kelautan (anti-air) dilapisi HPL abu-abu matang dengan meja konter batu granit hitam asli.', 'gambarproyek/BeskKM6yjTTlT7j12Nf8ww7qrEXSdMb5xjssRP78.jpg', NULL, '2026-07-03 02:22:30', '2026-09-03 01:43:14'),
(19, 'Desain & Konstruksi (Kategori Utama: Konstruksi)', 'Kontruksi', 'Interior', 'Rancang Bangun Interior Ruang Tamu & Ruang Keluarga Sriwidari', 'Bapak Dr. Agung Baskoro', '2026-05-10', '2026-08-20', 'Serah Terima Kunci', 100, 'Transformasi menyeluruh ruang tengah keluarga mencakup pembuatan backdrop TV setinggi plafon, pemasangan lantai parket kayu solid, dan pemilihan sofa kustom.', 'gambarproyek/CdDLpebxCLSqiPmWVKNDPR3VJRxi7Oiu72GrItIn.jpg', 'videos/G9LHFnpJ9zp6SctM4tR7p0REN8yZO7I50ToJOKbn.mov', '2026-07-03 02:24:12', '2026-09-05 23:57:44'),
(20, 'Rumah Modern Japandi Sukabumi', 'Kontruksi', 'Rumah', 'Jl. Selabintana, Sukabumi', 'Bapak Andi Setiawan', '2026-01-10', '2026-07-30', 'Finishing & Utilitas', 80, 'Pembangunan rumah tinggal dengan konsep modern Japandi yang mengutamakan kesederhanaan, pencahayaan alami, dan pemanfaatan ruang secara efisien.', 'gambarproyek/sODgCfXPpHBM56sdZwSmxvd478eVJn4JTWzgoy3W.jpg', NULL, '2026-09-06 01:07:01', '2026-09-06 01:07:01'),
(21, 'Rumah Tropis Modern Cibadak', 'Kontruksi', 'Rumah', 'Cibadak, Sukabumi', 'Ibu Rina Kurniawati', '2026-02-03', '2026-08-31', 'Struktur Utama Bangunan', 50, 'Pembangunan rumah tinggal bergaya tropis modern dengan fokus pada sirkulasi udara, pencahayaan alami, serta hubungan ruang dalam dan luar.', 'gambarproyek/J7WAm4w4QrozcSjRfCh9WdWqBeC1SkqpyKtMXqZU.jpg', NULL, '2026-09-06 01:15:44', '2026-09-06 01:15:44'),
(22, 'Rumah Minimalis Cikole', 'Kontruksi', 'Rumah', 'Cikole, Sukabumi', 'Bapak Reza Firmansyah', '2026-03-15', '2026-09-15', 'Pematangan Lahan & Fondasi', 20, 'Pembangunan rumah minimalis dua lantai dengan tata ruang sederhana dan fungsional untuk keluarga muda.', 'gambarproyek/n1UqTUpv7cqesTd4hiZhN5pADsDvKR3LJLsdtQCM.jpg', NULL, '2026-09-06 01:19:06', '2026-09-06 01:19:06'),
(23, 'Rumah Contemporary Warudoyong', 'Kontruksi', 'Rumah', 'Warudoyong, Sukabumi', 'Bapak Deni Permana', '2025-08-05', '2026-01-20', 'Serah Terima Kunci', 100, 'Hunian contemporary dengan permainan bentuk geometris, material natural, dan bukaan lebar untuk menciptakan suasana rumah yang modern dan nyaman.', 'gambarproyek/KrLqRa68F5J3RblPtkQkoRnwXZffZ6XF7gSst4fL.jpg', NULL, '2026-09-06 01:23:10', '2026-09-06 01:23:10'),
(24, 'Rumah Modern Klasik Sukaraja', 'Kontruksi', 'Rumah', 'Sukaraja, Sukabumi', 'Ibu Maya Puspitasari', '2025-11-12', '2026-04-30', 'Proyek Mandek / Stagnan', 0, 'Proyek pembangunan rumah bergaya modern klasik yang menggabungkan elemen klasik dengan kebutuhan hunian modern.', 'gambarproyek/ykkWIFpb5k9DfYpG4GDnLwannIeM2M4tFeZl1dCh.jpg', NULL, '2026-09-06 01:26:35', '2026-09-06 01:26:35'),
(25, 'Kantor CV Sattva Creative Hub', 'Kontruksi', 'Kantor', 'Cikole, Sukabumi', 'CV Sattva Abqary Contract', '2026-01-08', '2026-05-30', 'Finishing & Utilitas', 80, 'Pembangunan kantor dengan konsep modern terbuka yang dirancang untuk mendukung kolaborasi antar tim dan aktivitas operasional perusahaan.', 'gambarproyek/VwmBnHm7Hb3lDmuqPtvtGyUswq2JLh4epCpgSZj7.jpg', NULL, '2026-09-06 01:33:56', '2026-09-06 01:33:56'),
(26, 'Kantor Konsultan Sukabumi', 'Kontruksi', 'Kantor', 'Warudoyong, Sukabumi', 'PT Arunika Konsultan', '2026-02-20', '2026-09-20', 'Struktur Utama Bangunan', 50, 'Pembangunan gedung kantor konsultan dengan ruang kerja fleksibel dan fasilitas pendukung untuk kegiatan profesional.', 'gambarproyek/VQ4eJYEqpSTQtpbyZeJAersdllVZRYcDPZPpYYCF.jpg', NULL, '2026-09-06 01:49:53', '2026-09-06 01:49:53'),
(27, 'Kantor Startup Cibadak', 'Kontruksi', 'Kantor', 'Cibadak, Sukabumi', 'PT Kreasi Digital Nusantara', '2026-04-01', '2026-10-31', 'Pematangan Lahan & Fondasi', 20, 'Pembangunan kantor startup dengan konsep fleksibel yang mendukung aktivitas kerja kolaboratif dan kreatif.', 'gambarproyek/dmQU6cVWLTzvnci2aMF2V7kCzrWRQNB15z9dJFnm.jpg', NULL, '2026-09-06 01:58:15', '2026-09-06 01:58:15'),
(28, 'Kantor Administrasi Sukaraja', 'Kontruksi', 'Kantor', 'Sukaraja, Sukabumi', 'PT Mandiri Karya Utama', '2025-07-10', '2025-12-15', 'Serah Terima Kunci', 100, 'Pembangunan kantor administrasi yang mengutamakan efisiensi ruang dan kenyamanan aktivitas pegawai.', 'gambarproyek/3AUYh9SJ4kNwBA974vDvtu6yRjpgwQkqn9VI8Hwp.jpg', NULL, '2026-09-06 02:01:07', '2026-09-06 02:01:07'),
(29, 'Kantor Showroom Interior', 'Kontruksi', 'Kantor', 'Kota Sukabumi', 'Bapak Arief Nugraha', '2026-01-12', '2026-07-25', 'Finishing & Utilitas', 80, 'Pembangunan kantor sekaligus showroom yang digunakan untuk menampilkan produk interior dan material bangunan.', 'gambarproyek/8wcVWPQG39nZcUuG1DHzSBGz7vb273bu8ueox8g1.jpg', NULL, '2026-09-06 02:05:33', '2026-09-06 02:05:33'),
(30, 'Kopi Selabintana', 'Kontruksi', 'Kafe', 'Selabintana, Sukabumi', 'Bapak Galih Pratama', '2026-01-15', '2026-06-15', 'Finishing & Utilitas', 80, 'Pembangunan kafe dengan konsep tropical modern yang memanfaatkan area outdoor dan lingkungan hijau di sekitar lokasi.', 'gambarproyek/PGVbpNGluF37sWreMuWfw49AwhOQcv0YNudI3SXL.jpg', NULL, '2026-09-06 02:08:49', '2026-09-06 02:08:49'),
(31, 'Kedai Kopi Cikole', 'Kontruksi', 'Kafe', 'Cikole, Sukabumi', 'Ibu Nadia Maharani', '2026-03-05', '2026-08-30', 'Struktur Utama Bangunan', 50, 'Pembangunan kedai kopi dengan suasana hangat dan sederhana yang ditujukan untuk pelanggan lokal dan komunitas.', 'gambarproyek/AQuaCLLfhLsKP5BnFCD292c9ZQyW5bCaCrA1Jeek.jpg', NULL, '2026-09-06 02:13:26', '2026-09-06 02:13:26'),
(32, 'Garden Coffee House', 'Kontruksi', 'Kafe', 'Sukaraja, Sukabumi', 'Bapak Rian Hidayat', '2025-04-10', '2025-11-30', 'Serah Terima Kunci', 100, 'Pembangunan kafe yang menggabungkan area makan dengan taman terbuka sebagai daya tarik utama bagi pengunjung.', 'gambarproyek/ILNrxgLdCHyxMvIVLOjkqhKHkex36uhPddGmSrjI.jpg', NULL, '2026-09-06 02:18:06', '2026-09-06 02:18:06'),
(33, 'Kopi Kota Sukabumi', 'Kontruksi', 'Kafe', 'Citamiang, Sukabumi', 'Bapak Yoga Ramadhan', '2024-08-01', '2024-12-20', 'Serah Terima Kunci', 100, 'Renovasi dan pembangunan ulang bangunan menjadi kafe modern dengan konsep urban minimalis.', 'gambarproyek/N5doxr1ZFLUChl84j9ITjG14I6ftfReV6siQaY0Y.jpg', NULL, '2026-09-06 02:24:42', '2026-09-06 02:24:42'),
(34, 'Rumah Kopi Pabuaran', 'Kontruksi', 'Kafe', 'Pabuaran, Sukabumi', 'Ibu Salsabila Putri', '2025-09-20', '2026-03-30', 'Serah Terima Kunci', 100, 'Pembangunan kafe bernuansa homey dengan kombinasi material kayu dan batu alam yang memberikan suasana nyaman bagi pengunjung.', 'gambarproyek/Z0HZXGnPkrATaaGyC36Y2QWvxTqiN0RDGfEqTShW.jpg', NULL, '2026-09-06 02:34:00', '2026-09-06 02:34:00'),
(35, 'Taman Tropis Cikole', 'Kontruksi', 'Taman', 'Cikole, Sukabumi', 'Bapak Hendra Wijaya', '2026-01-15', '2026-06-30', 'Finishing & Utilitas', 80, 'Pembangunan taman tropis pada area hunian dengan konsep hijau yang memadukan tanaman tropis, area duduk, jalur pedestrian, dan elemen hardscape untuk menciptakan ruang luar yang nyaman dan asri.', 'gambarproyek/ErWy4eHFKszqTnq7AycHhSP6DirxJcHcigypoIjA.jpg', NULL, '2026-09-06 02:44:13', '2026-09-06 02:44:13'),
(36, 'Taman Minimalis Sukaraja', 'Kontruksi', 'Taman', 'Sukaraja, Sukabumi', 'Ibu Diah Lestari', '2025-02-05', '2025-07-06', 'Serah Terima Kunci', 100, 'Penataan taman rumah dengan konsep minimalis yang mengutamakan komposisi sederhana, ruang terbuka, tanaman berukuran rendah, serta penggunaan material hardscape yang modern.', 'gambarproyek/eI9USlh9cLmyKWS1pBppRkM6XCxMlqNCuC8jMDqN.jpg', NULL, '2026-09-06 02:48:13', '2026-09-06 02:48:13'),
(37, 'Taman Rumah Selabintana', 'Kontruksi', 'Taman', 'Selabintana, Sukabumi', 'Bapak Fikri Ramadhan', '2025-08-10', '2025-11-20', 'Serah Terima Kunci', 100, 'Pembangunan taman rumah dengan suasana alami yang memanfaatkan karakter lingkungan Selabintana melalui penggunaan tanaman hijau, batu alam, dan area terbuka untuk kegiatan keluarga.', 'gambarproyek/tj8lEKTQWC6wviPOyCssdgtsTZfK3yvqOLT2qR2y.jpg', NULL, '2026-09-06 02:52:40', '2026-09-06 02:52:40'),
(38, 'Garden Area Villa Sukabumi', 'Kontruksi', 'Taman', 'Selabintana, Sukabumi', 'PT Alam Sejahtera', '2026-08-01', '2026-11-30', 'Pematangan Lahan & Fondasi', 20, 'Pengembangan area taman villa yang dirancang sebagai ruang luar untuk relaksasi dengan perpaduan vegetasi, area bersantai, dan elemen lanskap yang menyatu dengan lingkungan sekitar.', 'gambarproyek/2Ss3Incv59TEO50HYabOC1EVQSelKe2SDbHlpCaY.jpg', NULL, '2026-09-06 03:08:35', '2026-09-06 03:08:35'),
(39, 'Taman Komunal Perumahan', 'Kontruksi', 'Taman', 'Cibadak, Sukabumi', 'PT Karya Properti', '2026-09-01', '2026-11-06', 'Pematangan Lahan & Fondasi', 20, 'Pembangunan taman komunal pada kawasan perumahan sebagai ruang terbuka bersama yang dapat digunakan oleh penghuni untuk bersantai, berinteraksi, dan melakukan aktivitas luar ruangan', 'gambarproyek/qtxqYfh4K8zF7veS8YiuuMxaozBPGlh0supCWrg1.jpg', NULL, '2026-09-06 08:17:29', '2026-09-06 08:17:29'),
(40, 'Interior Rumah Japandi', 'Kontruksi', 'Interior', 'Cikole, Sukabumi', 'Ibu Anissa Putri', '2024-05-30', '2024-10-10', 'Proyek Mandek / Stagnan', 0, 'Pengerjaan interior rumah dengan konsep Japandi yang menggabungkan kesederhanaan desain Jepang dengan kenyamanan gaya Scandinavian melalui penggunaan material kayu, warna natural, dan tata ruang yang fungsional.', 'gambarproyek/VDqSdSD3YakmZEiSrL3RqUUXq1Id3EEmFzGeYaor.jpg', NULL, '2026-09-06 08:25:06', '2026-09-06 08:25:06'),
(41, 'Interior Kantor Sattva', 'Kontruksi', 'Interior', 'Cibereum, Sukabumi', 'CV Sattva Abqary Contract', '2024-07-05', '2024-12-15', 'Serah Terima Kunci', 100, 'Pengerjaan interior kantor dengan konsep modern profesional yang dirancang untuk menciptakan lingkungan kerja yang nyaman, produktif, dan mendukung kolaborasi antar karyawan.', 'gambarproyek/CUTvxoogsvZcfu68puh2tLVSgiSFlPaU0qwyw4wq.jpg', NULL, '2026-09-06 08:30:03', '2026-09-06 08:30:03'),
(42, 'Interior Kafe Selabintana', 'Kontruksi', 'Interior', 'Selabintana, Sukabumi', 'Bapak Aldi Nugraha', '2026-09-04', '2027-01-08', 'Pematangan Lahan & Fondasi', 20, 'Pengerjaan interior kafe dengan konsep tropical modern yang menghadirkan suasana santai melalui perpaduan material kayu, tanaman indoor, pencahayaan hangat, dan bukaan yang mengarah ke area luar', 'gambarproyek/LfAqXUvxiG9pr2QHWWOhWinTGIJRT2fB5myXERbu.jpg', NULL, '2026-09-06 08:35:04', '2026-09-06 08:35:04'),
(43, 'Interior Rumah Modern', 'Kontruksi', 'Interior', 'Sukaraja, Sukabumi', 'Bapak Rendy Saputra', '2025-04-01', '2025-08-31', 'Serah Terima Kunci', 100, 'Pengerjaan interior rumah dengan gaya modern yang menekankan garis sederhana, penggunaan warna netral, furnitur fungsional, dan pemanfaatan ruang secara optimal', 'gambarproyek/gsu7ebKIiIXg2t4vJ4v6uQ3BlCTPIUnVLqxELJFe.jpg', NULL, '2026-09-06 08:44:42', '2026-09-06 08:44:42'),
(44, 'Interior Showroom Sukabumi', 'Kontruksi', 'Interior', 'Cikole, Sukabumi', 'PT Arunika Properti', '2024-02-10', '2024-07-30', 'Serah Terima Kunci', 100, 'Pengerjaan interior showroom dengan konsep modern elegan yang dirancang untuk menampilkan produk secara menarik sekaligus memberikan pengalaman konsultasi yang nyaman kepada pelanggan.', 'gambarproyek/WiL2DyEh7e7ObmffU8b8wjTgcgPZ2xPGyBla2PAU.jpg', NULL, '2026-09-06 08:48:35', '2026-09-06 08:48:35'),
(45, 'Renovasi Fasad Ruko Cibadak', 'Kontruksi', 'Lainnya', 'Cibadak, Sukabumi', 'Bapak Irfan Maulana', '2026-01-05', '2026-03-30', 'Serah Terima Kunci', 100, 'Renovasi tampilan depan ruko untuk memberikan kesan modern dan profesional serta meningkatkan daya tarik visual bangunan.', 'gambarproyek/F4eRaNmLH47H8awSc0rlZKjgnnG53HrSEfMNdMyA.jpg', NULL, '2026-09-06 08:56:13', '2026-09-06 08:56:13'),
(46, 'Pembangunan Gazebo Villa', 'Kontruksi', 'Interior', 'Selabintana, Sukabumi', 'PT Alam Sukabumi', '2025-02-10', '2025-05-20', 'Serah Terima Kunci', 100, 'Pembangunan gazebo sebagai fasilitas outdoor villa untuk area bersantai dan menikmati lingkungan sekitar.', 'gambarproyek/5f5zKk9XL4GLzrapA6ESeyVYi216Gc4sRpyAC40J.jpg', NULL, '2026-09-06 09:01:27', '2026-09-06 09:01:27'),
(47, 'Renovasi  Area Komersial', 'Kontruksi', 'Lainnya', 'Cikole, Sukabumi', 'Pt Karya Mandiri', '2025-08-01', '2025-11-30', 'Serah Terima Kunci', 100, 'Renovasi area komersial untuk meningkatkan fungsi ruang dan memperbarui tampilan bangunan agar lebih menarik bagi pelanggan.', 'gambarproyek/T0KG7sNWzJCkNsLadqhoSbCOGM2zQ27C8t5Iot1z.jpg', NULL, '2026-09-06 09:07:23', '2026-09-06 09:07:23'),
(48, 'Pembangunan Pos Keamanan', 'Kontruksi', 'Lainnya', 'Sukaraja, Sukabumi', 'PT Bumi Sejahtera', '2026-08-17', '2026-10-16', 'Pematangan Lahan & Fondasi', 20, 'Pembangunan pos keamanan untuk mendukung sistem keamanan pada kawasan perumahan.', 'gambarproyek/RcYTsFbfmgoWJrt0E4v8Mu2hvMSgzvn40NUCZ7m4.jpg', NULL, '2026-09-06 09:12:09', '2026-09-06 09:12:09'),
(49, 'Desain Rumah Japandi Cikole', 'Desain Arsitektur', 'Rumah', 'Cikole, Sukabumi', 'Bapak Andi Setiawan', '2024-01-15', '2024-03-28', 'Selesai Dokumen', 100, 'Perancangan rumah tinggal dua lantai dengan konsep tropical modern yang memaksimalkan pencahayaan alami, sirkulasi udara, serta hubungan ruang dalam dan ruang luar.', 'gambarproyek/WfjuQkhQprDH3CirElS1nONtGbFcEGen1cSs2fvf.jpg', NULL, '2026-09-06 12:21:05', '2026-09-06 12:21:05'),
(50, 'Rumah Minimalis Sukaraja', 'Desain Arsitektur', 'Rumah', 'Sukaraja, Sukabumi', 'Ibu Rina Amelia', '2024-05-10', '2024-09-30', 'Gambar Teknis DED & RAB', 80, 'Perencanaan rumah minimalis untuk keluarga muda dengan tata ruang sederhana dan kebutuhan ruang yang efisien.', 'gambarproyek/AXvDNpJ6cuPkFNA0W5WbRiqLfBfIcczV1JzOtA0r.jpg', NULL, '2026-09-06 12:29:11', '2026-09-06 12:29:11'),
(51, 'Rumah Tropis Modern Selabintana', 'Desain Arsitektur', 'Rumah', 'Selabintana, Sukabumi', 'Bapak Reza Pratama', '2025-02-05', '2025-06-30', '3D Render & Modeling', 50, 'Perancangan rumah tinggal dengan pendekatan tropis modern yang memaksimalkan bukaan, ventilasi silang, dan hubungan ruang dalam dengan taman.', 'gambarproyek/2HVXbtaQhlLwnkXQA6yDIQ3cSkLNx10ccK0MPf80.jpg', NULL, '2026-09-06 12:34:28', '2026-09-06 12:34:28'),
(52, 'Rumah Modern Kontemporer Cibadak', 'Desain Arsitektur', 'Rumah', 'Cibadak, Sukabumi', 'Bapak Dimas Kurniawan', '2025-03-12', '2025-08-30', 'Selesai Dokumen', 100, 'Perancangan awal rumah dua lantai dengan karakter modern kontemporer dan fokus pada kebutuhan ruang keluarga serta area privat.', 'gambarproyek/wafqhPLLmf1SHq3wnDm0eFMqlviKVJJgAaxY2zpJ.jpg', NULL, '2026-09-06 12:42:07', '2026-09-06 12:42:07'),
(53, 'Rumah Scandinavian Warudoyong', 'Desain Arsitektur', 'Rumah', 'Warudoyong, Sukabumi', 'Ibu Maya Sari', '2025-07-08', '2025-12-14', 'Proyek Mandek / Stagnan', 0, 'Perencanaan rumah dengan gaya Scandinavian yang menggunakan warna netral, material kayu, dan pencahayaan alami. Proyek sementara dihentikan karena penyesuaian anggaran klien.', 'gambarproyek/7iPTxj7iiTbqLMrrhxZWmIEenidUCukMQIG8kUze.jpg', NULL, '2026-09-06 12:45:23', '2026-09-06 12:45:23'),
(54, 'Kantor CV Arunika Sukabumi', 'Desain Arsitektur', 'Kantor', 'Cikole, Sukabumi', 'CV Arunika Properti', '2024-02-10', '2024-06-30', 'Selesai Dokumen', 100, 'Perancangan gedung kantor dua lantai yang mengutamakan area kerja terbuka, ruang meeting, ruang pimpinan, dan area penerimaan tamu.', 'gambarproyek/px4cYbXluQarFa0JMXKpCQnuZJVuUdHB2ndnT7c9.jpg', NULL, '2026-09-06 12:48:59', '2026-09-06 12:48:59'),
(55, 'Kantor Konsultan Cibadak', 'Desain Arsitektur', 'Kantor', 'Cibadak, Sukabumi', 'PT Konsulindo Jaya', '2026-07-08', '2026-09-30', 'Gambar Teknis DED & RAB', 80, 'Desain kantor konsultan dengan pendekatan profesional dan modern untuk mendukung aktivitas administrasi, konsultasi, dan pertemuan klien.', 'gambarproyek/0XDEKugkTGHvJOfnKgnzdybcFkutRJU8kbvEFVv8.jpg', NULL, '2026-09-06 12:51:58', '2026-09-06 12:51:58'),
(56, 'Kantor Startup Sukabumi', 'Desain Arsitektur', 'Kantor', 'Cisaat Sukabumi', 'PT Kreasi Digital Nusantara', '2026-07-16', '2026-10-01', '3D Render & Modeling', 50, 'Perancangan kantor startup dengan konsep fleksibel dan kolaboratif yang menyediakan open workspace, ruang diskusi, serta area santai karyawan.', 'gambarproyek/QpVdUMKDOJf1Fh29InPKEKzrQyM4bTpXoTpjGUW2.jpg', NULL, '2026-09-06 12:55:18', '2026-09-06 12:55:18'),
(57, 'Kopi Selabintana Indah', 'Desain Arsitektur', 'Kafe', 'Selabintana, Sukabumi', 'Bapak Fajar Nugaraha', '2024-12-02', '2024-03-05', 'Selesai Dokumen', 100, 'Desain kafe dengan konsep tropical modern yang memanfaatkan pemandangan dan udara sejuk kawasan Selabintana.', 'gambarproyek/f5i1AMr791Pms6iwUrXkRzpldEGu6iPSG4IadBdO.jpg', NULL, '2026-09-06 12:58:35', '2026-09-06 12:58:35'),
(58, 'Kafe Industrial Cibadak', 'Desain Arsitektur', 'Kafe', 'Karang Tengah, Sukabumi', 'Ibu Sinta Mailany', '2026-06-01', '2026-10-30', 'Gambar Teknis DED & RAB', 80, '-', 'gambarproyek/u3tUyxD2MCBjsLne5Buo9iQeH0DukHsVjvapv2t4.jpg', NULL, '2026-09-06 13:01:31', '2026-09-08 09:12:06'),
(59, 'Kafe Japandi Jampang Tengah', 'Desain Arsitektur', 'Kafe', 'Jampang  Tengah', 'PT ruang Kopi Nusantara', '2026-09-01', '2026-11-20', 'Konsep & Layout', 20, '-', 'gambarproyek/04gfhhmHxm78OjMeRRayi3ezpiVqWtXTCVtpDDl2.jpg', NULL, '2026-09-06 13:04:46', '2026-09-06 13:04:46'),
(60, 'Renovasi Interior Ruang VIP Alun Alun', 'Kontruksi', 'Interior', 'Kota Depok', '-', '2026-01-09', '2026-03-05', 'Serah Terima Kunci', 100, 'Proyek renovasi interior ruang PIV Alun-Alun Kota Depok merupakan pekerjaan penataan dan pembaruan interior ruang pelayanan agar memiliki tampilan yang lebih modern, nyaman, dan representatif. Renovasi mencakup pembaruan elemen dinding, plafon, lantai, kabinet built-in, serta area backdrop sebagai identitas visual ruangan. Konsep desain memadukan warna netral dengan aksen kayu dan elemen dekoratif bernuansa alam sehingga menciptakan suasana yang hangat namun tetap profesional.', 'gambarproyek/2iL9gBnUfegwcle7Ip5lYImxz6a8s7wDusAnjYPk.jpg', NULL, '2026-09-08 09:19:35', '2026-09-08 09:19:35'),
(61, 'Rehabilitasi dan Perluasan Gedung Kantor KSOP Marunda', 'Kontruksi', 'Kantor', 'Jakarta Utara', '-', '2026-05-08', '2026-07-11', 'Serah Terima Kunci', 100, 'Proyek rehabilitasi dan perluasan Gedung Kantor KSOP Marunda, Jakarta Utara, merupakan pekerjaan pembaruan dan penataan ruang kantor untuk menciptakan lingkungan kerja yang lebih nyaman, fungsional, dan representatif. Pekerjaan meliputi pembaruan elemen interior seperti dinding, partisi, kabinet penyimpanan, plafon, lantai, serta sistem pencahayaan. Konsep interior menggunakan perpaduan warna netral dengan aksen motif kayu sehingga memberikan kesan modern, profesional, dan hangat. Penataan ruang juga disesuaikan dengan kebutuhan aktivitas kerja dan penyimpanan dokumen perkantoran.', 'gambarproyek/ohAxM3nW4o3QizXRoTgDqxmcdseWedorJ6b0ydvc.jpg', NULL, '2026-09-08 09:24:40', '2026-09-08 09:24:58'),
(62, 'Pemeliharaan dan Perawatan Arena Bermain Alun-Alun', 'Kontruksi', 'Taman', 'Kota Depok', '-', '2026-07-09', '2026-08-08', 'Serah Terima Kunci', 100, 'Proyek pemeliharaan dan perawatan arena bermain Alun-Alun Kota Depok merupakan pekerjaan perbaikan dan pembaruan fasilitas area bermain untuk menjaga kondisi lingkungan agar tetap aman, nyaman, dan menarik bagi pengunjung. Pekerjaan meliputi perawatan elemen pembatas arena, pengecatan ulang area beton dengan warna yang lebih cerah, perbaikan pagar pengaman, serta penataan elemen pendukung dan fasilitas bermain anak. Pemilihan warna biru dan kuning memberikan tampilan yang ceria sekaligus memperkuat karakter area bermain sebagai ruang publik yang ramah bagi anak dan keluarga.', 'gambarproyek/d0Wrlrl4xHqhHs41NogV4OBtbzv8XW6YGQtuY2K5.jpg', NULL, '2026-09-08 09:28:45', '2026-09-08 09:28:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_detail`
--

CREATE TABLE `proyek_detail` (
  `id` bigint UNSIGNED NOT NULL,
  `proyek_id` bigint UNSIGNED NOT NULL,
  `style` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ukuran_tanah` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `luas_bangunan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_kamar_tidur` int DEFAULT NULL,
  `jumlah_kamar_mandi` int DEFAULT NULL,
  `jumlah_powder_room` int DEFAULT NULL,
  `jumlah_maid_room` int DEFAULT NULL,
  `jumlah_mobil` int DEFAULT NULL,
  `jumlah_lantai` int DEFAULT NULL,
  `daya_listrik` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sumber_air` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `material_utama` text COLLATE utf8mb4_unicode_ci,
  `keterangan_lain` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proyek_detail`
--

INSERT INTO `proyek_detail` (`id`, `proyek_id`, `style`, `ukuran_tanah`, `luas_bangunan`, `jumlah_kamar_tidur`, `jumlah_kamar_mandi`, `jumlah_powder_room`, `jumlah_maid_room`, `jumlah_mobil`, `jumlah_lantai`, `daya_listrik`, `sumber_air`, `material_utama`, `keterangan_lain`, `created_at`, `updated_at`) VALUES
(4, 4, 'Modern Minimalis / Industrial', '15M x 25M', '350 M²', 8, 4, 2, 2, 2, 3, NULL, NULL, NULL, '-', '2026-06-24 00:42:59', '2026-06-24 00:42:59'),
(5, 5, 'Classic Modern', '20M x 30M', '580 M²', 5, 5, 3, 4, 4, 2, NULL, NULL, NULL, 'Fasilitas mencakup private home theater, kolam renang outdoor ukuran 4x10 meter, walk-in closet luas di kamar utama, dan pos keamanan pribadi di gerbang depan.', '2026-06-24 00:45:29', '2026-06-24 00:45:29'),
(7, 7, 'Modern Linear', '12M x 20M', '180 M²', 5, 3, 2, 2, 2, 2, NULL, NULL, NULL, 'Desain mencakup area koridor semi-terbuka di lantai dasar dan ruang cuci jemur tersembunyi.', '2026-07-03 01:47:58', '2026-07-03 01:47:58'),
(8, 8, 'Tropis Modern', '15M x 25M', '260 M²', 5, 4, 2, 2, 3, 2, NULL, NULL, NULL, 'Pekerjaan mencakup pembetonan tanggul penahan tanah (TPT) karena kontur lahan kemiringan ringan.', '2026-07-03 01:50:45', '2026-07-03 01:50:45'),
(9, 9, 'Industrial Kontemporer', '18M x 30M', '310 M²', 5, 2, 1, 1, 4, 1, NULL, NULL, NULL, 'Dilengkapi kolam renang rendam privat kecil (plunge pool) di halaman belakang', '2026-07-03 01:53:21', '2026-07-03 01:53:21'),
(10, 10, 'Klasik Modern', '10M x 18M', '150 M²', NULL, NULL, NULL, NULL, NULL, 2, '3500', 'PDAM', 'baja', 'Area parkir depan dimaksimalkan untuk area tunggu kendaraan klien VIP.', '2026-07-03 01:56:38', '2026-07-03 01:56:38'),
(11, 11, 'Minimalis Modern', '15M x 20M', '280 M²', NULL, NULL, NULL, NULL, NULL, 2, '3500', 'PDAM', 'baja', 'Termasuk instalasi jalur kabel internet bawah lantai (underfloor trunking).', '2026-07-03 01:58:52', '2026-07-03 01:58:52'),
(12, 12, 'Futuristik Minimalis', '20M x 20M', '500 M²', NULL, NULL, NULL, NULL, NULL, 3, '3500', 'PDAM', '-', ': Menggunakan struktur baja komposit untuk mempercepat durasi pengerjaan di lapangan.', '2026-07-03 02:00:48', '2026-07-03 02:00:48'),
(13, 13, 'Scandinavian Minimalist', '8M x 15M', '110 M²', NULL, NULL, NULL, NULL, NULL, 1, '3500', 'PDAM', '-', 'Desain area bar espresso diletakkan di bagian depan sebagai titik vokal utama fasad.', '2026-07-03 02:12:43', '2026-07-03 02:12:43'),
(14, 14, 'Modern Glass House', '12M x 22M', '160 M²', NULL, NULL, NULL, NULL, NULL, 2, '3500', 'PDAM', '-', 'Area lantai atas (mezzanine) difungsikan khusus sebagai ruang kerja komunal (coworking space).', '2026-07-03 02:14:52', '2026-07-03 02:14:52'),
(15, 15, 'Etnik Kontemporer', '25M x 40M', '400 M²', NULL, NULL, NULL, NULL, NULL, 1, '3500', 'PDAM', '-', 'Pengerjaan lantai menggunakan teknik semen poles manual (terrazzo look) untuk kesan natural berkelas.', '2026-07-03 02:16:34', '2026-07-03 02:16:34'),
(16, 16, 'Urban Park Landscape', '15M x 30M', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '3500', 'PDAM', '-', 'Area trotoar pedestrian menggunakan susunan paving block berpola geometris monokrom.', '2026-07-03 02:18:36', '2026-07-03 02:18:36'),
(17, 17, 'Modern Luxury Interior', '-', '45 M²', NULL, NULL, NULL, NULL, NULL, 1, '-', '-', '-', 'Termasuk perencanaan tata letak lampu hias gantung dan lampu tersembunyi (drop ceiling LED).', '2026-07-03 02:20:34', '2026-07-03 02:20:34'),
(18, 18, 'Urban Minimalist Kitchen', '-', '18 M', NULL, NULL, NULL, NULL, NULL, 1, '-', '-', '-', 'Dilengkapi laci sistem rel redam tarikan halus (soft-closing hinges) merek premium.', '2026-07-03 02:22:30', '2026-07-03 02:22:30'),
(19, 19, 'Warm Modern Contemporary', '-', '64 M²', NULL, NULL, NULL, NULL, NULL, 1, '-', '-', '-', 'Backdrop TV dirancang menggunakan selipan lempeng batuan marmer putih sintetis dengan urat abu-abu lembut.', '2026-07-03 02:24:12', '2026-07-03 02:24:12'),
(20, 20, 'Modern Japandi', '10M x 20M', '180 M²', 3, 1, 1, 1, 2, 2, NULL, NULL, NULL, 'Area keluarga terbuka, taman belakang, bukaan kaca besar dan ruang servis terpisah.', '2026-09-06 01:07:01', '2026-09-06 01:07:01'),
(21, 21, 'Tropis Modern', '12M x 18M', '192 M2', 4, 2, 0, 1, 2, 2, NULL, NULL, NULL, 'Terdapat taman tengah, area keluarga dan ruang makan menyatu.', '2026-09-06 01:15:44', '2026-09-06 01:15:44'),
(22, 22, 'Minimalis Modern', '8M x 15M', '120 M²', 3, 2, 0, 0, 1, 2, NULL, NULL, NULL, 'Memiliki ruang kerja kecil dan taman depan.', '2026-09-06 01:19:06', '2026-09-06 01:19:06'),
(23, 23, 'Contemporary', '10M x 17M', '160 M²', 4, 3, 1, 0, 2, 2, NULL, NULL, NULL, 'Terdapat balkon lantai dua dan area taman belakang.', '2026-09-06 01:23:10', '2026-09-06 01:23:10'),
(24, 24, 'Modern Classic', '12M x 20M', '210 M²', 4, 3, 1, 1, 2, 2, NULL, NULL, NULL, 'Pengerjaan sementara dihentikan karena penyesuaian anggaran proyek.', '2026-09-06 01:26:35', '2026-09-06 01:26:35'),
(25, 25, 'Modern Industrial', '15M x 25M', '300 M²', NULL, NULL, NULL, NULL, NULL, 2, '10.600 VA', 'PDAM', 'Struktur beton, baja ringan dan kaca', 'Open workspace, ruang meeting, ruang direktur, pantry dan area penerima tamu.', '2026-09-06 01:33:56', '2026-09-06 01:33:56'),
(26, 26, 'Minimalis Modern', '12M x 20M', '240 M²', NULL, NULL, NULL, NULL, NULL, 2, '7.700 VA', 'PDAM', 'Beton bertulang dan kaca', 'Ruang meeting besar, ruang kerja terbuka dan ruang arsip.', '2026-09-06 01:49:53', '2026-09-06 01:49:53'),
(27, 27, 'Contemporary', '10M x 20M', '200 M²', NULL, NULL, NULL, NULL, NULL, 2, '10.600 VA', 'Sumur Bor', 'Baja, beton dan kaca', 'Dilengkapi ruang diskusi, pantry, lounge dan area kerja bersama.', '2026-09-06 01:58:15', '2026-09-06 01:58:15'),
(28, 28, 'Modern', '10M x 18M', '170 M²', NULL, NULL, NULL, NULL, NULL, 2, '7.700 VA', 'PDAM', 'Beton bertulang dan bata ringan', 'Ruang administrasi, ruang pimpinan, ruang meeting dan ruang pelayanan.', '2026-09-06 02:01:07', '2026-09-06 02:01:07'),
(29, 29, 'Industrial Modern', '14M x 20M', '260 M²', NULL, NULL, NULL, NULL, NULL, 2, '13.200 VA', 'PDAM', 'Baja, beton, kaca dan kayu', 'Memiliki area display material, ruang konsultasi dan ruang administrasi.', '2026-09-06 02:05:33', '2026-09-06 02:05:33'),
(30, 30, 'Tropical Modern', '12M x 20M', '180 M²', NULL, NULL, NULL, NULL, NULL, 0, '10.600 VA', 'PDAM', 'Beton, kayu, baja dan kaca', 'indoor, outdoor, bar kopi, dapur, toilet dan taman kecil.', '2026-09-06 02:08:49', '2026-09-06 02:08:49'),
(31, 31, 'Scandinavian', '10M x 18M', '140 M²', NULL, NULL, NULL, NULL, NULL, 1, ': 7.700 VA', 'PDAM', 'Kayu, bata ekspos dan baja', 'Area bar, dapur, ruang duduk indoor dan teras outdoor.', '2026-09-06 02:13:26', '2026-09-06 02:13:26'),
(32, 32, 'Tropical Contemporary', '15M x 25M', '220 M²', NULL, NULL, NULL, NULL, NULL, 1, '13.200 VA', 'Sumur Bor', 'Beton, kayu dan kaca', 'Area taman luas, outdoor seating, indoor dining dan area bermain anak.', '2026-09-06 02:18:06', '2026-09-06 02:18:06'),
(33, 33, 'Urban Minimalist', '8M x 16M', '120 M²', NULL, NULL, NULL, NULL, NULL, 2, '7.700 VA', 'PDAM', 'Baja, beton, kaca dan kayu', 'Area rooftop, coffee bar dan ruang kerja bersama.', '2026-09-06 02:24:42', '2026-09-06 02:24:42'),
(34, 34, 'Rustic Modern', '12M x 18M', '160 M²', NULL, NULL, NULL, NULL, NULL, 1, '7.700 VA', 'Sumur Bor', 'Kayu, batu alam dan beton', 'Proyek sementara terhenti karena perubahan desain dan penyesuaian anggaran.', '2026-09-06 02:34:00', '2026-09-06 02:34:00'),
(35, 35, 'Tropical Modern', '12M x 18M', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '-', '-', '-', 'Taman menggunakan kombinasi tanaman tropis, rumput, batu alam, area duduk outdoor, jalur pedestrian, lampu taman, dan sistem drainase sederhana.', '2026-09-06 02:44:13', '2026-09-06 02:44:13'),
(36, 36, 'Minimalis Modern', '10M x 15M', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '-', '-', '-', 'Menggunakan rumput sintetis, tanaman hias, batu koral, stepping stone, area duduk kecil, dan pencahayaan taman.', '2026-09-06 02:48:13', '2026-09-06 02:48:13'),
(37, 37, 'Natural Tropical', '14M x 20M', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '-', '-', '-', 'Taman dilengkapi kolam ikan kecil, area duduk, tanaman tropis, batu alam, rumput hijau, jalur pedestrian, dan lampu taman.', '2026-09-06 02:52:40', '2026-09-06 02:52:40'),
(38, 38, 'Resort Tropical', '20M x 30M', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '-', '-', '-', 'Area terdiri dari taman utama, gazebo, jalur batu alam, tanaman tropis, area duduk, kolam refleksi, sistem drainase, dan pencahayaan outdoor.', '2026-09-06 03:08:35', '2026-09-06 03:08:35'),
(39, 39, 'Modern Landscape', '18M x 25M', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '-', '-', '-', 'Terdapat area bermain anak, bangku taman, jogging track pendek, area rumput, tanaman peneduh, lampu taman, dan jalur pedestrian.', '2026-09-06 08:17:29', '2026-09-06 08:17:29'),
(40, 40, 'Japandi', '10M x 18M', '160 M²', NULL, NULL, NULL, NULL, NULL, 2, '-', '-', 'kayu', 'nterior menggunakan material kayu natural, warna netral, furnitur minimalis, pencahayaan warm white, storage built-in, dan ruang keluarga terbuka.', '2026-09-06 08:25:06', '2026-09-06 08:25:06'),
(41, 41, 'Modern Industrial', '12M x 20M', '240 M²', NULL, NULL, NULL, NULL, NULL, 2, '-', '-', '-', 'Interior terdiri dari open workspace, ruang meeting, ruang direktur, reception area, pantry, storage, dan area diskusi dengan kombinasi material kayu dan metal.', '2026-09-06 08:30:03', '2026-09-06 08:30:03'),
(42, 42, 'Tropical Modern', '10M x 20M', '180 M²', NULL, NULL, NULL, NULL, NULL, 1, '-', '-', '-', 'Interior dilengkapi coffee bar, area dining, sofa lounge, tanaman indoor, meja kayu, lampu gantung, dan bukaan kaca menuju area outdoor.', '2026-09-06 08:35:04', '2026-09-06 08:35:04'),
(43, 43, 'Modern Minimalist', '10M x 20M', '180 M²', NULL, NULL, NULL, NULL, NULL, 2, '-', '-', '-', 'Interior menggunakan dominasi warna putih dan abu-abu, panel kayu, built-in cabinet, pencahayaan indirect, dan furnitur multifungsi.', '2026-09-06 08:44:42', '2026-09-06 08:44:42'),
(44, 44, 'Modern Contemporary', '15M x 25M', '250 M²', NULL, NULL, NULL, NULL, NULL, 2, '-', '-', '-', 'Terdapat area display produk, ruang konsultasi, reception area, meeting room, storage, pencahayaan display, dan material finishing premium.', '2026-09-06 08:48:35', '2026-09-06 08:48:35'),
(45, 45, 'Modern Minimalist', '6M x 15M', '90 M²', NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, NULL, 'Renovasi meliputi fasad, kanopi, signage, pengecatan, pencahayaan eksterior, dan penggantian beberapa elemen finishing.', '2026-09-06 08:56:13', '2026-09-06 08:56:13'),
(46, 46, 'Tropical Resort', '6M x 8M', '48 M²', NULL, NULL, NULL, NULL, NULL, 1, '-', '-', '-', 'Gazebo menggunakan struktur kayu, atap limasan, lantai batu alam, area duduk, pencahayaan outdoor, dan taman di sekelilingnya.', '2026-09-06 09:01:27', '2026-09-06 09:01:27'),
(47, 47, 'Contemporary', '10M x 20M', '180 M²', NULL, NULL, NULL, NULL, NULL, 2, NULL, NULL, NULL, 'Renovasi meliputi fasad, lantai, plafon, pencahayaan, area pelayanan, ruang penyimpanan, dan sistem kelistrikan.', '2026-09-06 09:07:23', '2026-09-06 09:07:23'),
(48, 48, 'Minimalis Modern', '4', '24 M²', NULL, NULL, NULL, NULL, NULL, 1, NULL, NULL, NULL, 'Dilengkapi ruang petugas, area pemeriksaan, kanopi, toilet kecil, meja pelayanan, dan pencahayaan luar.', '2026-09-06 09:12:09', '2026-09-06 09:12:09'),
(49, 49, 'Japandi', '10M x 20M', '180 M²', 5, 3, 2, 2, 2, 2, NULL, NULL, NULL, 'Terdapat taman depan, ruang keluarga terbuka, skylight, balkon, dan area servis di belakang.', '2026-09-06 12:21:05', '2026-09-06 12:21:05'),
(50, 50, 'Minimalis Modern', '8M x 15M', '120 M²', 4, 3, 2, 1, 1, 2, NULL, NULL, NULL, '-', '2026-09-06 12:29:11', '2026-09-06 12:29:11'),
(51, 51, 'Tropical Modern', '12M x 20M', '210 M²', 4, 3, 2, 1, 2, 2, NULL, NULL, NULL, 'Memiliki inner court, taman belakang, ruang keluarga double-height, balkon, dan area BBQ', '2026-09-06 12:34:28', '2026-09-06 12:34:28'),
(52, 52, 'Contemporary Modern', '10M x 18M', '175 M²', 4, 2, 2, 2, 2, 2, NULL, NULL, NULL, 'Terdiri dari 4 kamar tidur, ruang kerja, ruang keluarga, pantry, taman depan, dan area servis.', '2026-09-06 12:42:07', '2026-09-06 12:42:07'),
(53, 53, 'Scandinavian', '9M x 18M', '140 M²', 5, 2, 0, 3, 1, 2, NULL, NULL, NULL, 'Rencana 3 kamar tidur, ruang keluarga, pantry, taman belakang, carport, dan balkon.', '2026-09-06 12:45:23', '2026-09-06 12:45:23'),
(54, 54, 'Modern Industrial', '15M x 25M', '420 M²', NULL, NULL, NULL, NULL, NULL, 1, '13.200 VA', 'PDAM', '-', 'Open workspace, ruang direktur, meeting room, pantry, ruang arsip, dan area resepsionis.', '2026-09-06 12:48:59', '2026-09-06 12:48:59'),
(55, 55, 'Modern Minimalist', '12M x 20M', '300 M²', NULL, NULL, NULL, NULL, NULL, 2, '10.600 VA', 'PDAM', '-', 'Ruang konsultasi, ruang meeting, ruang staf, ruang direktur, pantry, dan ruang server.', '2026-09-06 12:51:58', '2026-09-06 12:51:58'),
(56, 56, 'Contemporary Industrial', '10M x 20M', '350 M²', NULL, NULL, NULL, NULL, NULL, 2, '13.200 VA', 'PDAM', 'Beton bertulang dan bata ringan', 'Open workspace, ruang meeting, lounge, pantry, ruang server, dan rooftop area.', '2026-09-06 12:55:18', '2026-09-06 12:55:18'),
(57, 57, 'Tropical Modern', '12M x 20M', '180 M²', NULL, NULL, NULL, NULL, NULL, 1, '13.200 VA', 'Sumur Bor', 'Kayu, beton kaca, batu alam', 'Coffee bar, dining area, outdoor seating, taman, area kasir, kitchen, dan gudang.', '2026-09-06 12:58:35', '2026-09-06 12:58:35'),
(58, 58, 'Industrial', '10M x 18M', '160 M²', NULL, NULL, NULL, NULL, NULL, 2, '10.600 VA', 'PDAM', 'Baja, Beton ekspos, kayu', 'Area bar, dining, rooftop seating, kitchen, toilet, storage, dan tangga industrial.', '2026-09-06 13:01:31', '2026-09-06 13:01:31'),
(59, 59, 'Japandi', '12M x 18M', '135 M²', NULL, NULL, NULL, NULL, NULL, 1, '7.700 VA', 'PDAM', 'Kayu, Beton , kaca', 'Area dine-in, bar, kitchen, outdoor seating, storage, dan taman depan.', '2026-09-06 13:04:46', '2026-09-06 13:04:46'),
(60, 60, 'Modern Minimalis dengan sentuhan Natural', '8 m × 12 m', '96 m²', NULL, NULL, NULL, NULL, NULL, 0, '-', '-', 'Multipleks/MDF finishing HPL, panel dinding, kayu dekoratif, kaca, gypsum, vinyl flooring, cat interior', 'Renovasi difokuskan pada ruang interior PIV dengan penataan ulang dinding, backdrop identitas, kabinet penyimpanan, area duduk, plafon, pencahayaan, dan elemen dekoratif.', '2026-09-08 09:19:35', '2026-09-08 09:19:35'),
(61, 61, 'Modern Minimalis dengan sentuhan Natural dan Profesional', '20 m × 30 m', '600 m²', NULL, NULL, NULL, NULL, NULL, 0, '-', '-', 'Multipleks/MDF finishing HPL motif kayu, gypsum board, kaca, aluminium, vinyl flooring, cat interior, dan material dekoratif', 'Rehabilitasi dan perluasan gedung meliputi penataan ruang kerja, pembuatan kabinet built-in, pembaruan partisi dan dinding, penataan plafon bertingkat, pemasangan pencahayaan LED, serta pembaruan lantai dan elemen interior untuk meningkatkan kenyamanan dan fungsi ruang kantor.', '2026-09-08 09:24:40', '2026-09-08 09:24:40'),
(62, 62, 'Fun, Colorful & Public Space', '15 m × 25 m', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '-', '-', 'Beton, besi hollow, pagar metal, cat eksterior, paving block, dan material fasilitas bermain anak', 'Pemeliharaan arena bermain meliputi pengecatan ulang dinding dan pembatas area, perawatan pagar pengaman, perbaikan elemen fasilitas bermain, serta penataan area sekitar untuk meningkatkan keamanan, kenyamanan, dan tampilan visual ruang bermain.', '2026-09-08 09:28:45', '2026-09-08 09:28:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_galeri`
--

CREATE TABLE `proyek_galeri` (
  `id` bigint UNSIGNED NOT NULL,
  `proyek_id` bigint UNSIGNED NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proyek_galeri`
--

INSERT INTO `proyek_galeri` (`id`, `proyek_id`, `foto`, `created_at`, `updated_at`) VALUES
(10, 4, 'proyek_galeri/lPklUBhP7KBN2IPGpwc6FfNNpVblJ4Vdy6RkDX2H.jpg', '2026-06-24 00:42:59', '2026-06-24 00:42:59'),
(14, 5, 'proyek_galeri/kpt0XOAiOsUVxT6p6Qki62JX2cO4kEWlKzksxh5j.png', '2026-07-02 23:01:07', '2026-07-02 23:01:07'),
(15, 5, 'proyek_galeri/g7t7i6Cqgt5coRe2jYrRpEp8Jund2xn69bEnN9Y4.jpg', '2026-07-02 23:01:07', '2026-07-02 23:01:07'),
(16, 25, 'proyek_galeri/DNGt8P95DtBV3pS77dOTRhRXFqO3pTh0AVFkHFVZ.jpg', '2026-09-06 01:33:56', '2026-09-06 01:33:56'),
(17, 26, 'proyek_galeri/oaY7U1wHnVW0Kk1nEGvkYcTntFhShoMVGgFVfQFE.jpg', '2026-09-06 01:49:53', '2026-09-06 01:49:53'),
(18, 27, 'proyek_galeri/H8JtO6QS6qlmd94G6ZN0j1tHB7wRqBHDs6AII15O.jpg', '2026-09-06 01:58:15', '2026-09-06 01:58:15'),
(19, 32, 'proyek_galeri/c4uVUdCAEiBq4vE9weXbToCuhRV1J6sWMRZnrL6u.jpg', '2026-09-06 02:18:06', '2026-09-06 02:18:06'),
(20, 33, 'proyek_galeri/qTtTqcHXOdSdJ4BHFamGdhd0EfZwdMIrJzJaxOnA.jpg', '2026-09-06 02:24:42', '2026-09-06 02:24:42'),
(21, 34, 'proyek_galeri/golc8hqaM76xBJrdR1z2DElXPIU30GSlYnYL6BF8.jpg', '2026-09-06 02:34:00', '2026-09-06 02:34:00'),
(22, 35, 'proyek_galeri/A6YPlmFZ1thZU54jGxue3NkKQVNon5c95zollVUH.jpg', '2026-09-06 02:44:13', '2026-09-06 02:44:13'),
(23, 36, 'proyek_galeri/sVqaReAN28qLcYlDgyTqwlz23wZ2IiUdH2jU8mMY.jpg', '2026-09-06 02:48:13', '2026-09-06 02:48:13'),
(24, 37, 'proyek_galeri/k7OH5NgqndYeVZyRj27lg7fHWvlsjEpANNGV9Z6O.jpg', '2026-09-06 02:52:40', '2026-09-06 02:52:40'),
(25, 37, 'proyek_galeri/1Tt8f5KkNcseduK4nJ7I6UWak7s1zqmM3uaB24d1.jpg', '2026-09-06 02:52:40', '2026-09-06 02:52:40'),
(26, 38, 'proyek_galeri/PqvCcbNtdBbgA1GpeBhevbWCahLz7jtQdCbddSYF.jpg', '2026-09-06 03:08:35', '2026-09-06 03:08:35'),
(27, 38, 'proyek_galeri/GERVElV6VnelxprrMuKEcKeOw7h7a7W4Rs1Gar98.jpg', '2026-09-06 03:08:35', '2026-09-06 03:08:35'),
(28, 39, 'proyek_galeri/CXwp9fcaAFcGghMB1Bl975KKZnCq3vVarQTcCAmS.jpg', '2026-09-06 08:17:29', '2026-09-06 08:17:29'),
(29, 39, 'proyek_galeri/n8C5Veb7blMB9M0xhZ1aaHJdc13KRQudX2XXP3uM.jpg', '2026-09-06 08:17:29', '2026-09-06 08:17:29'),
(30, 40, 'proyek_galeri/MEEHU4RZ7OHSKFItFc9gaFJEZ7Ur34WI9Dpkavgg.jpg', '2026-09-06 08:25:06', '2026-09-06 08:25:06'),
(31, 40, 'proyek_galeri/UZaSFcwPwuIG39OaTiWCqymgYblkUiZ8uFjR6lNK.jpg', '2026-09-06 08:25:06', '2026-09-06 08:25:06'),
(32, 40, 'proyek_galeri/gIEgQlyjxD54BZdTwmC2k2MQuCM9zAhpKaIPDKD4.jpg', '2026-09-06 08:25:06', '2026-09-06 08:25:06'),
(33, 41, 'proyek_galeri/3EkzhEdhTlRXpcOOMIWKuvVbPoE2aqRm6qYasxvu.jpg', '2026-09-06 08:30:03', '2026-09-06 08:30:03'),
(34, 41, 'proyek_galeri/yVnZi0vIsRQuAxG7FNcIOAneq5U9uuHdeVn6iMHO.jpg', '2026-09-06 08:30:03', '2026-09-06 08:30:03'),
(35, 42, 'proyek_galeri/haDhvAm4RZAC2cOH6Dl08SxsOmXRGmAYr2GKVmYV.jpg', '2026-09-06 08:35:04', '2026-09-06 08:35:04'),
(36, 43, 'proyek_galeri/FAcyFvtwcwKekM7iaE6Qd5XqbIZig9qp1sMs2Ech.jpg', '2026-09-06 08:44:42', '2026-09-06 08:44:42'),
(37, 43, 'proyek_galeri/ZVlvOX8dGrB0xQL5QODdcKwgZ7HE06kN7JDDhE78.jpg', '2026-09-06 08:44:42', '2026-09-06 08:44:42'),
(38, 44, 'proyek_galeri/kZ0IhtCvLyN7nqjmZKQHoHIZvEBnl3kIJ42bY8rd.jpg', '2026-09-06 08:48:35', '2026-09-06 08:48:35'),
(39, 45, 'proyek_galeri/68qral3SZX4O0p6jD6nK8wZi2f8dQE30VqmK2jai.jpg', '2026-09-06 08:56:13', '2026-09-06 08:56:13'),
(40, 46, 'proyek_galeri/kKkFcAd4F0iknrKueETPcIfTdS15vjsKOWtsAmvc.jpg', '2026-09-06 09:01:27', '2026-09-06 09:01:27'),
(41, 47, 'proyek_galeri/qZSCVlfpj4gDeX3Zq2V2FwOIf1Wiae0F7LUptBPQ.jpg', '2026-09-06 09:07:23', '2026-09-06 09:07:23'),
(42, 48, 'proyek_galeri/Go0HJTcdplutBSNPHZfQbxAT0U0T5iVTBiheJODz.jpg', '2026-09-06 09:12:09', '2026-09-06 09:12:09'),
(43, 49, 'proyek_galeri/gJjCc6cUEbl4pLSHLJ6o2wCvm0jeVJhzoxQjAYLg.jpg', '2026-09-06 12:21:05', '2026-09-06 12:21:05'),
(44, 49, 'proyek_galeri/B5nPbyvbyWKRSD66jhgZv17XKcz30oEx0sUbJAmc.jpg', '2026-09-06 12:21:05', '2026-09-06 12:21:05'),
(45, 50, 'proyek_galeri/05oLecjPxBuxbzrEze6uuBXynD10Hava4nbMU71D.jpg', '2026-09-06 12:29:11', '2026-09-06 12:29:11'),
(46, 50, 'proyek_galeri/ozwlyjK0f5wQSRGUr9po4x8xyrCb2Isz6zczQqto.jpg', '2026-09-06 12:29:11', '2026-09-06 12:29:11'),
(47, 51, 'proyek_galeri/3FlccfVTtwXMVbNglYgOhaoTJL3FIKlM6Tvgl3l9.jpg', '2026-09-06 12:34:28', '2026-09-06 12:34:28'),
(48, 51, 'proyek_galeri/NcppxMAyNOZMVwOSl9n5gzNnqZW6NGVUJEoXAyYt.jpg', '2026-09-06 12:34:28', '2026-09-06 12:34:28'),
(49, 52, 'proyek_galeri/qMDTm7HGVHJQkQKa1XhY2FqeoprlFVrkMz2QXP2I.jpg', '2026-09-06 12:42:07', '2026-09-06 12:42:07'),
(50, 52, 'proyek_galeri/7tLQTdmE4OK8nycfjMZyPSlFO0WtXGzKxsGYyu9t.jpg', '2026-09-06 12:42:07', '2026-09-06 12:42:07'),
(51, 53, 'proyek_galeri/WzrK5mlYyRO22sGzqILqZTshxNNyvtyLJDRtHL9U.jpg', '2026-09-06 12:45:23', '2026-09-06 12:45:23'),
(52, 55, 'proyek_galeri/OC3MuEADeimprPSec0hWT1YrAgKQHlCDEV19cpOT.jpg', '2026-09-06 12:51:58', '2026-09-06 12:51:58'),
(53, 56, 'proyek_galeri/ynX3X6TAWOE4jCGcABOVIMitAMPNTC68qiOyz9P5.jpg', '2026-09-06 12:55:18', '2026-09-06 12:55:18'),
(54, 57, 'proyek_galeri/khazV0uli0fWdMF2zFrE010MmDhGIoJ4mTjNXOuf.jpg', '2026-09-06 12:58:35', '2026-09-06 12:58:35'),
(55, 58, 'proyek_galeri/jgczU3A8Od5mMIBwPNMVYcFCKB30bq938y8ATjhD.jpg', '2026-09-06 13:01:31', '2026-09-06 13:01:31'),
(56, 60, 'proyek_galeri/GfG3ocPSsL2RfzD7kMFMKmrcS4fkIIdZfPZRl3px.jpg', '2026-09-08 09:19:35', '2026-09-08 09:19:35'),
(57, 60, 'proyek_galeri/sCi8uY6fNJDquhEa9itRXUGYO5hVuPv4IU4diUuZ.jpg', '2026-09-08 09:19:35', '2026-09-08 09:19:35'),
(58, 61, 'proyek_galeri/4KOcg4IEhwYY3sxlAA8Pd4wntu7VWKqy3LLPKam5.jpg', '2026-09-08 09:24:40', '2026-09-08 09:24:40'),
(59, 61, 'proyek_galeri/dejf5NKZeo0Z5mtI0vmCb0cXNZdxIuRpG3iIjha3.jpg', '2026-09-08 09:24:40', '2026-09-08 09:24:40'),
(60, 62, 'proyek_galeri/9XHBQsh4BoCcNLgSifQPwQ4WUMR1DikE4GK0y0gK.jpg', '2026-09-08 09:28:45', '2026-09-08 09:28:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_karyawan`
--

CREATE TABLE `proyek_karyawan` (
  `id` bigint UNSIGNED NOT NULL,
  `proyek_id` bigint UNSIGNED NOT NULL,
  `karyawan_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proyek_karyawan`
--

INSERT INTO `proyek_karyawan` (`id`, `proyek_id`, `karyawan_id`, `created_at`, `updated_at`) VALUES
(8, 7, 7, NULL, NULL),
(9, 7, 10, NULL, NULL),
(10, 7, 11, NULL, NULL),
(11, 8, 7, NULL, NULL),
(12, 8, 8, NULL, NULL),
(13, 8, 10, NULL, NULL),
(14, 9, 9, NULL, NULL),
(15, 9, 10, NULL, NULL),
(16, 9, 12, NULL, NULL),
(17, 10, 8, NULL, NULL),
(18, 10, 10, NULL, NULL),
(19, 10, 12, NULL, NULL),
(20, 11, 7, NULL, NULL),
(21, 11, 10, NULL, NULL),
(22, 11, 12, NULL, NULL),
(23, 12, 7, NULL, NULL),
(24, 12, 8, NULL, NULL),
(25, 12, 9, NULL, NULL),
(26, 12, 10, NULL, NULL),
(27, 12, 11, NULL, NULL),
(28, 12, 12, NULL, NULL),
(29, 13, 7, NULL, NULL),
(30, 13, 9, NULL, NULL),
(31, 13, 11, NULL, NULL),
(32, 14, 7, NULL, NULL),
(33, 14, 8, NULL, NULL),
(34, 14, 10, NULL, NULL),
(35, 14, 12, NULL, NULL),
(36, 15, 7, NULL, NULL),
(37, 15, 8, NULL, NULL),
(38, 15, 9, NULL, NULL),
(39, 16, 7, NULL, NULL),
(40, 16, 10, NULL, NULL),
(41, 16, 12, NULL, NULL),
(42, 17, 7, NULL, NULL),
(43, 17, 8, NULL, NULL),
(44, 17, 11, NULL, NULL),
(45, 18, 8, NULL, NULL),
(46, 18, 10, NULL, NULL),
(47, 18, 11, NULL, NULL),
(48, 19, 7, NULL, NULL),
(49, 19, 8, NULL, NULL),
(50, 19, 10, NULL, NULL),
(51, 19, 9, NULL, NULL),
(52, 20, 7, NULL, NULL),
(53, 20, 11, NULL, NULL),
(54, 20, 13, NULL, NULL),
(56, 20, 18, NULL, NULL),
(57, 20, 19, NULL, NULL),
(58, 21, 7, NULL, NULL),
(59, 21, 9, NULL, NULL),
(60, 21, 10, NULL, NULL),
(61, 21, 11, NULL, NULL),
(62, 21, 12, NULL, NULL),
(63, 21, 16, NULL, NULL),
(64, 22, 8, NULL, NULL),
(65, 22, 9, NULL, NULL),
(66, 22, 10, NULL, NULL),
(67, 22, 12, NULL, NULL),
(68, 22, 13, NULL, NULL),
(69, 22, 19, NULL, NULL),
(70, 22, 20, NULL, NULL),
(71, 23, 11, NULL, NULL),
(72, 23, 12, NULL, NULL),
(73, 23, 16, NULL, NULL),
(74, 23, 19, NULL, NULL),
(75, 23, 22, NULL, NULL),
(76, 24, 9, NULL, NULL),
(77, 24, 12, NULL, NULL),
(78, 24, 14, NULL, NULL),
(80, 24, 20, NULL, NULL),
(81, 25, 7, NULL, NULL),
(82, 25, 9, NULL, NULL),
(83, 25, 11, NULL, NULL),
(84, 25, 14, NULL, NULL),
(86, 25, 18, NULL, NULL),
(87, 26, 9, NULL, NULL),
(88, 26, 12, NULL, NULL),
(90, 26, 20, NULL, NULL),
(91, 27, 8, NULL, NULL),
(92, 27, 9, NULL, NULL),
(93, 27, 12, NULL, NULL),
(94, 27, 13, NULL, NULL),
(95, 27, 16, NULL, NULL),
(96, 28, 9, NULL, NULL),
(97, 28, 11, NULL, NULL),
(98, 28, 13, NULL, NULL),
(100, 28, 19, NULL, NULL),
(101, 29, 9, NULL, NULL),
(102, 29, 10, NULL, NULL),
(103, 29, 12, NULL, NULL),
(104, 29, 19, NULL, NULL),
(105, 29, 22, NULL, NULL),
(106, 30, 8, NULL, NULL),
(107, 30, 10, NULL, NULL),
(108, 30, 12, NULL, NULL),
(109, 30, 14, NULL, NULL),
(110, 30, 16, NULL, NULL),
(111, 30, 18, NULL, NULL),
(112, 31, 9, NULL, NULL),
(113, 31, 10, NULL, NULL),
(114, 31, 12, NULL, NULL),
(115, 31, 18, NULL, NULL),
(116, 31, 21, NULL, NULL),
(117, 32, 7, NULL, NULL),
(118, 32, 8, NULL, NULL),
(119, 32, 10, NULL, NULL),
(120, 32, 11, NULL, NULL),
(121, 32, 19, NULL, NULL),
(122, 32, 20, NULL, NULL),
(123, 33, 7, NULL, NULL),
(124, 33, 9, NULL, NULL),
(125, 33, 10, NULL, NULL),
(126, 33, 11, NULL, NULL),
(127, 33, 12, NULL, NULL),
(128, 33, 22, NULL, NULL),
(129, 34, 7, NULL, NULL),
(130, 34, 9, NULL, NULL),
(131, 34, 12, NULL, NULL),
(133, 34, 18, NULL, NULL),
(134, 34, 19, NULL, NULL),
(135, 35, 9, NULL, NULL),
(136, 35, 14, NULL, NULL),
(137, 35, 15, NULL, NULL),
(138, 35, 18, NULL, NULL),
(139, 35, 19, NULL, NULL),
(140, 36, 9, NULL, NULL),
(141, 36, 10, NULL, NULL),
(142, 36, 20, NULL, NULL),
(143, 36, 21, NULL, NULL),
(144, 37, 8, NULL, NULL),
(145, 37, 9, NULL, NULL),
(146, 37, 15, NULL, NULL),
(147, 37, 16, NULL, NULL),
(148, 38, 7, NULL, NULL),
(149, 38, 9, NULL, NULL),
(150, 38, 12, NULL, NULL),
(151, 38, 15, NULL, NULL),
(152, 38, 22, NULL, NULL),
(153, 39, 7, NULL, NULL),
(154, 39, 9, NULL, NULL),
(155, 39, 16, NULL, NULL),
(157, 39, 20, NULL, NULL),
(158, 39, 21, NULL, NULL),
(159, 40, 10, NULL, NULL),
(160, 40, 11, NULL, NULL),
(161, 40, 12, NULL, NULL),
(162, 40, 16, NULL, NULL),
(164, 41, 7, NULL, NULL),
(165, 41, 11, NULL, NULL),
(166, 41, 12, NULL, NULL),
(167, 41, 15, NULL, NULL),
(168, 41, 18, NULL, NULL),
(169, 41, 22, NULL, NULL),
(170, 42, 8, NULL, NULL),
(171, 42, 9, NULL, NULL),
(172, 42, 12, NULL, NULL),
(174, 42, 21, NULL, NULL),
(175, 43, 9, NULL, NULL),
(176, 43, 13, NULL, NULL),
(177, 43, 14, NULL, NULL),
(179, 43, 20, NULL, NULL),
(180, 44, 7, NULL, NULL),
(181, 44, 10, NULL, NULL),
(182, 44, 13, NULL, NULL),
(184, 44, 22, NULL, NULL),
(185, 45, 7, NULL, NULL),
(186, 45, 10, NULL, NULL),
(187, 45, 13, NULL, NULL),
(188, 45, 14, NULL, NULL),
(190, 45, 18, NULL, NULL),
(191, 46, 10, NULL, NULL),
(192, 46, 12, NULL, NULL),
(193, 46, 14, NULL, NULL),
(194, 46, 16, NULL, NULL),
(195, 46, 18, NULL, NULL),
(196, 47, 9, NULL, NULL),
(197, 47, 11, NULL, NULL),
(198, 47, 13, NULL, NULL),
(199, 47, 15, NULL, NULL),
(201, 48, 9, NULL, NULL),
(202, 48, 14, NULL, NULL),
(203, 48, 15, NULL, NULL),
(204, 48, 18, NULL, NULL),
(205, 48, 19, NULL, NULL),
(206, 49, 7, NULL, NULL),
(207, 49, 10, NULL, NULL),
(209, 49, 19, NULL, NULL),
(210, 49, 22, NULL, NULL),
(211, 50, 7, NULL, NULL),
(212, 50, 15, NULL, NULL),
(213, 50, 16, NULL, NULL),
(214, 50, 18, NULL, NULL),
(215, 50, 19, NULL, NULL),
(216, 52, 7, NULL, NULL),
(217, 52, 14, NULL, NULL),
(218, 52, 15, NULL, NULL),
(219, 52, 18, NULL, NULL),
(220, 52, 21, NULL, NULL),
(221, 53, 7, NULL, NULL),
(222, 53, 8, NULL, NULL),
(223, 53, 9, NULL, NULL),
(224, 53, 10, NULL, NULL),
(226, 53, 20, NULL, NULL),
(227, 54, 9, NULL, NULL),
(228, 54, 10, NULL, NULL),
(229, 54, 12, NULL, NULL),
(230, 54, 13, NULL, NULL),
(231, 54, 14, NULL, NULL),
(232, 55, 10, NULL, NULL),
(233, 55, 13, NULL, NULL),
(235, 55, 18, NULL, NULL),
(236, 56, 7, NULL, NULL),
(237, 56, 10, NULL, NULL),
(238, 56, 12, NULL, NULL),
(239, 56, 20, NULL, NULL),
(240, 56, 22, NULL, NULL),
(241, 57, 7, NULL, NULL),
(242, 57, 10, NULL, NULL),
(243, 57, 11, NULL, NULL),
(244, 57, 18, NULL, NULL),
(245, 57, 19, NULL, NULL),
(246, 58, 7, NULL, NULL),
(247, 58, 8, NULL, NULL),
(248, 58, 9, NULL, NULL),
(249, 58, 19, NULL, NULL),
(250, 58, 20, NULL, NULL),
(251, 59, 9, NULL, NULL),
(252, 59, 12, NULL, NULL),
(253, 59, 13, NULL, NULL),
(254, 5, 7, NULL, NULL),
(255, 5, 12, NULL, NULL),
(256, 5, 15, NULL, NULL),
(258, 5, 18, NULL, NULL),
(259, 5, 21, NULL, NULL),
(261, 17, 21, NULL, NULL),
(262, 60, 7, NULL, NULL),
(263, 60, 10, NULL, NULL),
(264, 60, 13, NULL, NULL),
(266, 60, 18, NULL, NULL),
(267, 61, 7, NULL, NULL),
(268, 61, 10, NULL, NULL),
(269, 61, 11, NULL, NULL),
(270, 61, 15, NULL, NULL),
(271, 61, 16, NULL, NULL),
(273, 62, 11, NULL, NULL),
(274, 62, 14, NULL, NULL),
(275, 62, 15, NULL, NULL),
(276, 62, 18, NULL, NULL),
(277, 62, 19, NULL, NULL),
(278, 62, 22, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `proyek_likes`
--

CREATE TABLE `proyek_likes` (
  `id` bigint UNSIGNED NOT NULL,
  `proyek_id` bigint UNSIGNED NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `proyek_likes`
--

INSERT INTO `proyek_likes` (`id`, `proyek_id`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 5, '127.0.0.1', '2026-06-24 08:03:02', '2026-06-24 08:03:02'),
(2, 19, '127.0.0.1', '2026-09-01 01:28:55', '2026-09-01 01:28:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `slogan_perusahaan`
--

CREATE TABLE `slogan_perusahaan` (
  `id` bigint UNSIGNED NOT NULL,
  `slogan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sub_slogan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `slogan_perusahaan`
--

INSERT INTO `slogan_perusahaan` (`id`, `slogan`, `sub_slogan`, `gambar`, `created_at`, `updated_at`) VALUES
(1, 'KONTRUKSI BERKUALITAS', 'Membangun dengan kualitas dan integritas', 'beranda/VlE76yOmccxHnRZy1bsqIaE3K2KA9kggwYZhVb04.jpg', '2026-09-23 21:11:22', '2026-09-25 07:08:45');

-- --------------------------------------------------------

--
-- Struktur dari tabel `statistik`
--

CREATE TABLE `statistik` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(50) NOT NULL,
  `nilai` varchar(50) NOT NULL,
  `create_at` timestamp NULL DEFAULT NULL,
  `update_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `statistik`
--

INSERT INTO `statistik` (`id`, `nama`, `nilai`, `create_at`, `update_at`) VALUES
(1, 'Tahun Pengalaman', '4 +++', NULL, NULL),
(2, 'Proyek Terselesaikan', '50++', NULL, NULL),
(3, 'Kepuasan Klien', '98 %', NULL, NULL),
(4, 'Tim Ahli', '20 ++', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `testimoni`
--

CREATE TABLE `testimoni` (
  `id` bigint UNSIGNED NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `testimoni`
--

INSERT INTO `testimoni` (`id`, `gambar`, `created_at`, `updated_at`) VALUES
(2, 'beranda/RNfVjzswmexImvHQA0woaCRfCataWPbqyJLFeqsx.jpg', '2026-09-25 02:30:08', '2026-10-03 01:10:00'),
(3, 'beranda/9yGeHfZCfWGT16gcHBJ8ZEHW9LcOY9QYjlkMPACn.jpg', '2026-09-25 22:12:58', '2026-10-03 01:13:34'),
(4, 'beranda/7hVr1g6LlWF7hYppRtqDuITsr43YSqoQXPyus1uj.jpg', '2026-09-25 22:13:18', '2026-10-03 01:15:55'),
(5, 'beranda/xXgO2IQPw1kgQCowGNalazeqmmwVXAs7CTTwuYee.jpg', '2026-09-25 22:13:45', '2026-10-03 01:15:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@demo.app', NULL, '$2y$12$TqIcVIJKVrNZBe7G8NbMa.w7d03sEvFDVxP8OX4V4Uf98fHnNZpbu', NULL, '2026-06-21 22:44:03', '2026-07-02 02:04:19');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `berandas`
--
ALTER TABLE `berandas`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `faqproyeks`
--
ALTER TABLE `faqproyeks`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `galeri_karyawan`
--
ALTER TABLE `galeri_karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `informasi_perusahaan`
--
ALTER TABLE `informasi_perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `klien`
--
ALTER TABLE `klien`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `komen`
--
ALTER TABLE `komen`
  ADD PRIMARY KEY (`komen_id`),
  ADD KEY `komen_proyek_id_foreign` (`proyek_id`);

--
-- Indeks untuk tabel `komen_admin`
--
ALTER TABLE `komen_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `komen_admin_komen_id_foreign` (`komen_id`);

--
-- Indeks untuk tabel `kontak`
--
ALTER TABLE `kontak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `penghargaan`
--
ALTER TABLE `penghargaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `perusahaan`
--
ALTER TABLE `perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `proseskerja`
--
ALTER TABLE `proseskerja`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `proyek`
--
ALTER TABLE `proyek`
  ADD PRIMARY KEY (`proyek_id`);

--
-- Indeks untuk tabel `proyek_detail`
--
ALTER TABLE `proyek_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proyek_detail_proyek_id_foreign` (`proyek_id`);

--
-- Indeks untuk tabel `proyek_galeri`
--
ALTER TABLE `proyek_galeri`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proyek_galeri_proyek_id_foreign` (`proyek_id`);

--
-- Indeks untuk tabel `proyek_karyawan`
--
ALTER TABLE `proyek_karyawan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `proyek_karyawan_proyek_id_foreign` (`proyek_id`),
  ADD KEY `proyek_karyawan_karyawan_id_foreign` (`karyawan_id`);

--
-- Indeks untuk tabel `proyek_likes`
--
ALTER TABLE `proyek_likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `proyek_likes_proyek_id_ip_address_unique` (`proyek_id`,`ip_address`);

--
-- Indeks untuk tabel `slogan_perusahaan`
--
ALTER TABLE `slogan_perusahaan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `statistik`
--
ALTER TABLE `statistik`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `berandas`
--
ALTER TABLE `berandas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `faqproyeks`
--
ALTER TABLE `faqproyeks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `galeri_karyawan`
--
ALTER TABLE `galeri_karyawan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `informasi_perusahaan`
--
ALTER TABLE `informasi_perusahaan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `jadwal`
--
ALTER TABLE `jadwal`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `klien`
--
ALTER TABLE `klien`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `komen`
--
ALTER TABLE `komen`
  MODIFY `komen_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `komen_admin`
--
ALTER TABLE `komen_admin`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `kontak`
--
ALTER TABLE `kontak`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `order`
--
ALTER TABLE `order`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `penghargaan`
--
ALTER TABLE `penghargaan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `perusahaan`
--
ALTER TABLE `perusahaan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `proseskerja`
--
ALTER TABLE `proseskerja`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `proyek`
--
ALTER TABLE `proyek`
  MODIFY `proyek_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT untuk tabel `proyek_detail`
--
ALTER TABLE `proyek_detail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT untuk tabel `proyek_galeri`
--
ALTER TABLE `proyek_galeri`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT untuk tabel `proyek_karyawan`
--
ALTER TABLE `proyek_karyawan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=279;

--
-- AUTO_INCREMENT untuk tabel `proyek_likes`
--
ALTER TABLE `proyek_likes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `slogan_perusahaan`
--
ALTER TABLE `slogan_perusahaan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `statistik`
--
ALTER TABLE `statistik`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `testimoni`
--
ALTER TABLE `testimoni`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `komen`
--
ALTER TABLE `komen`
  ADD CONSTRAINT `komen_proyek_id_foreign` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`proyek_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `komen_admin`
--
ALTER TABLE `komen_admin`
  ADD CONSTRAINT `komen_admin_komen_id_foreign` FOREIGN KEY (`komen_id`) REFERENCES `komen` (`komen_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `proyek_detail`
--
ALTER TABLE `proyek_detail`
  ADD CONSTRAINT `proyek_detail_proyek_id_foreign` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`proyek_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `proyek_galeri`
--
ALTER TABLE `proyek_galeri`
  ADD CONSTRAINT `proyek_galeri_proyek_id_foreign` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`proyek_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `proyek_karyawan`
--
ALTER TABLE `proyek_karyawan`
  ADD CONSTRAINT `proyek_karyawan_karyawan_id_foreign` FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `proyek_karyawan_proyek_id_foreign` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`proyek_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `proyek_likes`
--
ALTER TABLE `proyek_likes`
  ADD CONSTRAINT `proyek_likes_proyek_id_foreign` FOREIGN KEY (`proyek_id`) REFERENCES `proyek` (`proyek_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
