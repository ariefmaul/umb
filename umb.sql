-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Okt 2025 pada 10.35
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `umb`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `absen_records`
--

CREATE TABLE `absen_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `timestamp` varchar(100) NOT NULL,
  `tanggal` varchar(50) DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `location_status` varchar(50) DEFAULT NULL,
  `attendance_type` varchar(50) DEFAULT NULL,
  `selfie_path` varchar(255) DEFAULT NULL,
  `jam_kerja` varchar(50) DEFAULT NULL,
  `is_draft` tinyint(1) DEFAULT 0,
  `deskripsi_tugas` varchar(500) DEFAULT NULL,
  `nomor_surat` varchar(100) DEFAULT NULL,
  `surat_dinas_path` varchar(255) DEFAULT NULL,
  `izin_kepada` varchar(100) DEFAULT NULL,
  `alasan_izin` text DEFAULT NULL,
  `surat_sakit_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `foto_pulang` text DEFAULT NULL,
  `jam_pulang` text DEFAULT NULL,
  `lang_pulang` text DEFAULT NULL,
  `long_pulang` text DEFAULT NULL,
  `alasan_pulang` text DEFAULT NULL,
  `status_absen` varchar(50) DEFAULT NULL,
  `honor_status` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `absen_records`
--

INSERT INTO `absen_records` (`id`, `user_id`, `timestamp`, `tanggal`, `latitude`, `longitude`, `location_status`, `attendance_type`, `selfie_path`, `jam_kerja`, `is_draft`, `deskripsi_tugas`, `nomor_surat`, `surat_dinas_path`, `izin_kepada`, `alasan_izin`, `surat_sakit_path`, `created_at`, `foto_pulang`, `jam_pulang`, `lang_pulang`, `long_pulang`, `alasan_pulang`, `status_absen`, `honor_status`) VALUES
(1, 20, '07:38:43', '2025-08-20', -7.37524930, 108.23375040, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a51913d0d06_1755650323.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 00:38:43', '', '', '', '', '', 'Masuk', NULL),
(2, 158, '07:52:00', '2025-08-20', -7.37514540, 108.23382780, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a51c302e4a8_1755651120.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 00:52:00', '', '', '', '', '', 'Masuk', NULL),
(3, 157, '07:52:13', '2025-08-20', -7.37516670, 108.23388670, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a51c3d5bb84_1755651133.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 00:52:13', '', '', '', '', '', 'Masuk', NULL),
(5, 156, '07:52:24', '2025-08-20', -7.37510310, 108.23379830, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a51c48c3e33_1755651144.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 00:52:24', '', '', '', '', '', 'Masuk', NULL),
(6, 159, '07:54:24', '2025-08-20', -7.37516370, 108.23378480, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a51cc081eb1_1755651264.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 00:54:24', '', '', '', '', '', 'Masuk', NULL),
(8, 148, '08:17:14', '2025-08-20', -7.37518303, 108.23369709, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a5221a1db6a_1755652634.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 01:17:14', '', '', '', '', '', 'Masuk', NULL),
(9, 152, '08:18:56', '2025-08-20', -7.37511880, 108.23378960, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a52280ea1ad_1755652736.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 01:18:56', '', '', '', '', '', 'Masuk', NULL),
(10, 160, '08:21:58', '2025-08-20', -7.37520760, 108.23379920, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a52336066ac_1755652918.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 01:21:58', '', '', '', '', '', 'Masuk', NULL),
(11, 150, '08:22:57', '2025-08-20', -7.37523520, 108.23377540, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a52371f2bb5_1755652977.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 01:22:57', '', '', '', '', '', 'Masuk', NULL),
(12, 154, '08:25:06', '2025-08-20', -7.37523440, 108.23377510, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a523f2f2a88_1755653106.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 01:25:06', '', '', '', '', '', 'Masuk', NULL),
(13, 147, '08:25:11', '2025-08-20', -7.37523950, 108.23377490, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a523f74253a_1755653111.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 01:25:11', '', '', '', '', '', 'Masuk', NULL),
(16, 164, '12:12:06', '2025-08-20', -7.37522990, 108.23380600, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a55926500c8_1755666726.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-20 05:12:06', NULL, NULL, '15:00:00', NULL, NULL, 'Masuk', NULL),
(17, 20, '07:43:08', '2025-08-22', -7.37516850, 108.23379510, 'Dalam Kampus', 'Masuk', 'uploads/selfie_68a7bd1c57879_1755823388.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-08-22 00:43:08', 'uploads/selfie_68a7bd544477e_1755823444.jpg', '17:44:04', '-7.3751665', '108.2338041', '', 'Lengkap', NULL),
(20, 152, '08:50:05', '2025-08-22', -7.37515860, 108.23378550, 'Diluar Kampus', 'Izin', 'uploads/selfie_68a7cccd02b51_1755827405.jpg', '', 0, '', '', '', 'Rektor', 'Acara keluarga ', '', '2025-08-22 01:50:05', NULL, NULL, NULL, NULL, NULL, 'Masuk', NULL),
(21, 154, '08:51:23', '2025-08-22', -7.37517390, 108.23379510, 'Diluar Kampus', 'Sakit', 'uploads/selfie_68a7cd1b856ce_1755827483.jpg', '', 0, '', '', '', '', '', 'uploads/surat_sakit_68a7cd1b85bb8_1755827483.pdf', '2025-08-22 01:51:23', NULL, NULL, NULL, NULL, NULL, 'Masuk', NULL),
(23, 20, '08:00:52', '2025-09-02', -7.37527150, 108.23376850, 'Dalam Kampus', 'Dinas Di Luar', 'uploads/selfie_68b641c40e12e_1756774852.jpg', 'Di Dalam Jam Kerja', 0, '', '', '', '', '', '', '2025-09-02 01:00:52', NULL, NULL, NULL, NULL, NULL, 'Masuk', NULL),
(25, 158, '2025-09-23 10:37:00', '2025-09-23', -7.37515660, 108.23378450, 'Diluar Kampus', 'Dinas Di Luar', 'uploads/selfie_68d216077cfbf_1758598663.jpg', '', 0, 'Rapat', '08889', 'uploads/surat_dinas_68d216077da42_1758598663.pdf', '', '', '', '2025-09-23 03:37:43', NULL, NULL, NULL, NULL, NULL, 'Masuk', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `penulis` varchar(100) DEFAULT NULL,
  `tahun` int(11) DEFAULT NULL,
  `stok` int(11) DEFAULT 0,
  `kode_buku` varchar(50) NOT NULL,
  `penerbit` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `categories`
--

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'MOU'),
(2, 'MOA'),
(3, 'IA');

-- --------------------------------------------------------

--
-- Struktur dari tabel `divisi`
--

CREATE TABLE `divisi` (
  `id_divisi` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `divisi`
--

INSERT INTO `divisi` (`id_divisi`, `nama`) VALUES
(1, 'Humas'),
(6, 'Sekretaris'),
(7, 'Akademik'),
(8, 'LKA'),
(9, 'Marketing'),
(10, 'LPMP'),
(11, 'PAN'),
(12, 'PPMI FAKULTAS'),
(13, 'KEUANGAN'),
(14, 'SDM'),
(15, 'Perpus'),
(16, 'SDM');

-- --------------------------------------------------------

--
-- Struktur dari tabel `documents`
--

CREATE TABLE `documents` (
  `id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `region` varchar(50) DEFAULT NULL,
  `bidang` varchar(100) DEFAULT NULL,
  `no_kerjasama` varchar(100) DEFAULT NULL,
  `jenis` varchar(50) DEFAULT NULL,
  `unit` varchar(100) DEFAULT NULL,
  `subtansi` varchar(255) DEFAULT NULL,
  `tanggal_ttd` date DEFAULT NULL,
  `tanggal_berakhir` date DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp(),
  `id_upload` varchar(50) NOT NULL,
  `dasar` text DEFAULT NULL,
  `pihak_2` text DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `penanda_1` text DEFAULT NULL,
  `jabatan_1` text DEFAULT NULL,
  `penanda_2` text DEFAULT NULL,
  `jabatan_2` text DEFAULT NULL,
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `fakultas`
--

CREATE TABLE `fakultas` (
  `id_fakultas` int(11) NOT NULL,
  `nama` varchar(50) DEFAULT NULL,
  `terakreditasi` text DEFAULT NULL,
  `nomor` text DEFAULT NULL,
  `id_dekan` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `fakultas`
--

INSERT INTO `fakultas` (`id_fakultas`, `nama`, `terakreditasi`, `nomor`, `id_dekan`) VALUES
(9, 'Teknik', '', '', 7),
(10, 'Vokasi', '', '', 8),
(11, 'Hukum', '', '', 9),
(12, 'Ekonomi dan Bisnis', '', '', 10);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `nomor` varchar(20) DEFAULT NULL,
  `prodi` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `tujuan` varchar(20) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `nama`, `nim`, `nomor`, `prodi`, `status`, `tujuan`, `tanggal`, `created_at`) VALUES
(17, 'arief', '123', '08199070', 'Teknik Informatika', 'mahasiswa', 'Baca', '2025-08-20', '2025-08-20 11:41:50');

-- --------------------------------------------------------

--
-- Struktur dari tabel `lembur`
--

CREATE TABLE `lembur` (
  `id_lembur` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` datetime DEFAULT NULL,
  `jam_selesai` datetime DEFAULT NULL,
  `durasi` float DEFAULT NULL,
  `hak_honor` decimal(12,2) DEFAULT NULL,
  `total_jam_lembur` float DEFAULT NULL,
  `status_approval` enum('Pending','Approved','Rejected') DEFAULT 'Pending',
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `mahasiswa`
--

CREATE TABLE `mahasiswa` (
  `id` int(11) NOT NULL,
  `judul` text NOT NULL,
  `nomor_sk` varchar(50) NOT NULL,
  `nomor_ijazah_nasional` varchar(50) NOT NULL,
  `no_transkip` text NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `nik` bigint(20) NOT NULL,
  `nim` varchar(201) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `fakultas` varchar(100) NOT NULL,
  `program_studi` varchar(100) NOT NULL,
  `tanggal_ijazah` date NOT NULL,
  `tanggal_lulus` date NOT NULL,
  `status` int(11) DEFAULT NULL,
  `status_transkip` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `mahasiswa`
--

INSERT INTO `mahasiswa` (`id`, `judul`, `nomor_sk`, `nomor_ijazah_nasional`, `no_transkip`, `nama_lengkap`, `nik`, `nim`, `tempat_lahir`, `tanggal_lahir`, `fakultas`, `program_studi`, `tanggal_ijazah`, `tanggal_lulus`, `status`, `status_transkip`) VALUES
(335, 'Desain Rancangan Pengembangan Mesin Pengaduk Adonan Otomatis Menggunakan Dynamic Simulation Solidworks', '034/SK/UMB/VII/2025', '41125212042025100001', '034/SK/UMB/FT/IX/2025', 'Mochamad Fachry Ridwan', 3206391012970001, '21210001', 'Ciamis', '1997-12-10', 'Teknik', 'Teknik Mekatronika', '2025-07-07', '2025-07-28', NULL, NULL),
(336, 'Rancang Bangun Sistem Gantry Menggunakan Elektro Pneumatik berbasis Programmable Logic Control (PLC)', '034/SK/UMB/VII/2026', '41125212042025100002', '035/SK/UMB/FT/IX/2026', 'Rizki Muh Febrian', 3206241002020001, '21210003', 'Tasikmalaya', '2002-02-10', 'Teknik', 'Teknik Mekatronika', '2025-07-25', '2026-07-28', NULL, NULL),
(337, 'Sistem Monitoring kualitas Udara Berbasis Internet of Things (IoT) untuk deteksi PM 2.5 dan Gas Amonia di Sekitar Peternakan Ayam', '034/SK/UMB/VII/2027', '41125212042025100003', '036/SK/UMB/FT/IX/2027', 'Rika Rahmawati', 3206234505020001, '21210005', 'Tasikmalaya', '2002-05-05', 'Teknik', 'Teknik Mekatronika', '2025-07-10', '2027-07-28', 1, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pagu_anggaran`
--

CREATE TABLE `pagu_anggaran` (
  `id` int(11) NOT NULL,
  `tahun` int(11) NOT NULL,
  `program` varchar(100) NOT NULL,
  `kegiatan` varchar(255) NOT NULL,
  `total_anggaran` double NOT NULL,
  `sisa_anggaran` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pagu_anggaran`
--

INSERT INTO `pagu_anggaran` (`id`, `tahun`, `program`, `kegiatan`, `total_anggaran`, `sisa_anggaran`) VALUES
(8, 2025, 'efwf', 'wwefwef', 39423942, 4224),
(9, 2025, 'MPLs', 'duka', 2000, 100);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pegawai`
--

CREATE TABLE `pegawai` (
  `id_pegawai` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nomor` varchar(80) NOT NULL,
  `id` int(11) NOT NULL,
  `homebase` varchar(100) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pegawai`
--

INSERT INTO `pegawai` (`id_pegawai`, `nama`, `nomor`, `id`, `homebase`, `keterangan`, `foto`) VALUES
(7, 'Ir. Rachmanto Hadiputranto, S.T., M.Pd.', '32.0222.07121969', 0, NULL, NULL, NULL),
(8, 'dekan vokasi', '98769236', 0, NULL, NULL, NULL),
(9, 'dekan hukum ', '78236487', 0, NULL, NULL, NULL),
(10, 'dekan ekonomi dan bisnis', '234', 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `nim` varchar(20) DEFAULT NULL,
  `nomor` varchar(20) DEFAULT NULL,
  `prodi` varchar(50) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `buku` varchar(255) DEFAULT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status_pinjam` enum('pinjam','kembali') DEFAULT 'pinjam'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pencairan_anggaran`
--

CREATE TABLE `pencairan_anggaran` (
  `id` int(11) NOT NULL,
  `pengajuan_id` int(11) NOT NULL,
  `tanggal_pencairan` date NOT NULL,
  `jumlah` double NOT NULL,
  `catatan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pencairan_anggaran`
--

INSERT INTO `pencairan_anggaran` (`id`, `pengajuan_id`, `tanggal_pencairan`, `jumlah`, `catatan`) VALUES
(8, 8, '2025-08-30', 3523, 'fasfs');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengajuan_anggaran`
--

CREATE TABLE `pengajuan_anggaran` (
  `id` int(11) NOT NULL,
  `kode_ring` varchar(20) NOT NULL,
  `bidang` varchar(100) NOT NULL,
  `nama_kegiatan` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `harga_satuan` double NOT NULL,
  `jumlah` int(11) NOT NULL,
  `frekuensi` int(11) NOT NULL,
  `total` double NOT NULL,
  `status` enum('Diajukan','Disetujui','Ditolak') DEFAULT 'Diajukan',
  `keterangan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengajuan_anggaran`
--

INSERT INTO `pengajuan_anggaran` (`id`, `kode_ring`, `bidang`, `nama_kegiatan`, `tanggal`, `harga_satuan`, `jumlah`, `frekuensi`, `total`, `status`, `keterangan`) VALUES
(8, '34', 'efwf', 'wwefwef', '2025-08-30', 5345, 3535, 434, 8200245550, 'Disetujui', 'fgfsdgdg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `id` int(11) NOT NULL,
  `nama_rektor` text DEFAULT NULL,
  `nipt_rektor` text DEFAULT NULL,
  `logo_ijazah` varchar(255) DEFAULT NULL,
  `ttd_rektor` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`id`, `nama_rektor`, `nipt_rektor`, `logo_ijazah`, `ttd_rektor`) VALUES
(1, 'Dr. Yusuf Abdullah, S.E., M.M.', 'NIPT: 03.0820.12071956', 'upload/umb_logo.png', 'upload/nasi.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan_absen`
--

CREATE TABLE `pengaturan_absen` (
  `id` int(11) NOT NULL,
  `lat` varchar(100) NOT NULL,
  `lang` varchar(100) NOT NULL,
  `toleran` int(11) NOT NULL,
  `masuk` varchar(50) NOT NULL,
  `batas_masuk` time NOT NULL,
  `pulang` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengaturan_absen`
--

INSERT INTO `pengaturan_absen` (`id`, `lat`, `lang`, `toleran`, `masuk`, `batas_masuk`, `pulang`) VALUES
(1, '7.375183', '108.233723', 30, '06:30:00', '09:00:00', '07:00:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengeluaran_anggaran`
--

CREATE TABLE `pengeluaran_anggaran` (
  `id` int(11) NOT NULL,
  `pencairan_id` int(11) DEFAULT NULL,
  `tanggal_pengeluaran` date DEFAULT NULL,
  `jenis_pengeluaran` varchar(100) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `bukti_pengeluaran` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengeluaran_anggaran`
--

INSERT INTO `pengeluaran_anggaran` (`id`, `pencairan_id`, `tanggal_pengeluaran`, `jenis_pengeluaran`, `jumlah`, `bukti_pengeluaran`) VALUES
(54, 8, '2025-08-08', 'fasdf', 3423532, 'bukti/1755231500_flowchart keuangann.drawio.pdf');

-- --------------------------------------------------------

--
-- Struktur dari tabel `prodi`
--

CREATE TABLE `prodi` (
  `id_prodi` int(11) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `fakultas` varchar(50) NOT NULL,
  `akreditasi` varchar(100) NOT NULL,
  `nomor` varchar(100) NOT NULL,
  `gelar` varchar(100) NOT NULL,
  `keterangan` varchar(50) NOT NULL,
  `jenis` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `prodi`
--

INSERT INTO `prodi` (`id_prodi`, `nama`, `fakultas`, `akreditasi`, `nomor`, `gelar`, `keterangan`, `jenis`) VALUES
(1, 'Teknik Informatika', 'Teknik', 'BAN-PT', '684/SK/BAN-PT/Ak-PNB/S/III/2024', 'S.Kom.', 'Sarjana Teknik Informatika', 'S1'),
(13, 'Teknik Mesin', 'Teknik', 'BAN-PT', '4399/SK/BAN-PT/Ak-PNB/S/X/2023', 'S.T.', 'Sarjana Teknik', 'S1'),
(14, 'Teknik Mekatronika', 'Teknik', 'LAMEMBA ACREDITED', '0424/SK/LAM Teknik/AS/XII/2023', 'S.T.', 'Sarjana Teknik', 'S1'),
(15, 'Hukum', 'Hukum', 'BAN-PT', '5024/SK/BAN-PT/Ak.P/S/XI/2023', 'S.H.', 'Sarjana Hukum', 'S1'),
(16, 'Bisnis Digital', 'Vokasi', 'DECIMAL ACREDITED', '1152/DE/A.5/AR.10/IV/2024', 'S,Tr.Bis.', 'Sarjana Terapan', 'S1'),
(17, 'Akuntansi Keuangan Lembaga Syariah', 'Vokasi', 'A', '1234561234561234565', 'S.Tr.Ak', 'Sarjana Terapan Akuntansi', 'S1'),
(18, 'Usaha Perjalanan Wisata', 'Vokasi', 'A', '654321654321654321', 'S.Tr.Par', 'Sarjana Terapan Pariwisata', 'D4'),
(19, 'Manajemen', 'Ekonomi dan Bisnis', 'A', '6789009876678906', 'S.M', 'Sarjana Manajemen', 'S1'),
(20, 'Kewirausahaan', 'Ekonomi dan Bisnis', 'A', '8972637169897', 'S.Bns', 'Sarjana Bisnis', 'S1');

-- --------------------------------------------------------

--
-- Struktur dari tabel `surat`
--

CREATE TABLE `surat` (
  `id` int(11) NOT NULL,
  `filename` text NOT NULL,
  `nomor` text NOT NULL,
  `tanggal` date DEFAULT NULL,
  `jenis` text NOT NULL,
  `ketegori` varchar(50) NOT NULL,
  `prihal` text NOT NULL,
  `disposisi` text NOT NULL,
  `unit` text NOT NULL,
  `tanggal_tindak` varchar(50) NOT NULL,
  `status` varchar(50) NOT NULL,
  `id_upload` varchar(20) NOT NULL,
  `alasan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `surat`
--

INSERT INTO `surat` (`id`, `filename`, `nomor`, `tanggal`, `jenis`, `ketegori`, `prihal`, `disposisi`, `unit`, `tanggal_tindak`, `status`, `id_upload`, `alasan`) VALUES
(56, 'Scan2025-07-16_111451.pdf', '055/UMB/TSM/XI/2023', '2023-11-16', 'UNDANGAN', 'Keluar', 'BANTUAN BIAYA PENDIDIKAN (beasiswa) TAHUN AKADEMIK', '', '', '', '', 'Sekretaris', ''),
(57, 'Scan2025-07-16_091129.pdf', '002/UND/UMB/I/2025', '2025-01-17', 'UNDANGAN', 'Keluar', 'UNDANGAN DAN MOHON KESEDIAAN MENJADI NARASUMBER KU', '', '', '', '', 'Sekretaris', ''),
(59, 'Scan2025-07-16_111340.pdf', '002/BAKAK/UMB/I/2024', '2024-01-02', 'UNDANGAN', 'Keluar', 'INFORMASI PELAKSANAAN UAS T.A. 2023/2024 GENAP,PER', '', '', '', '', 'Sekretaris', ''),
(60, 'Scan2025-07-16_104944.pdf', '001/SD/UMB-STC/XI/2024', '2024-11-16', 'INFORMASI', 'Keluar', 'JADWAL KULIAH TATAP MUKA KELAS REGULER SORE CHEMCO', '', '', '', '', 'Sekretaris', ''),
(61, 'Scan2025-07-16_090939.pdf', '005/UND/UMB/III/2025', '2025-03-14', 'UNDANGAN', 'Keluar', 'UNDANGAN KEGIATAN MAYASARI PEDULI', '', '', '', '', 'Sekretaris', ''),
(62, 'Scan2025-07-16_110708.pdf', '006/BAKAK/UMB/II/2024', '2024-02-20', 'INFORMASI', 'Keluar', 'LAPORAN HASIL RENCANA PELAKSANAAN KKN DAN PERSIAPA', '', '', '', '', 'Sekretaris', ''),
(64, 'Scan2025-07-16_112208.pdf', '012/BAKAK/UMB/X/2023', '2023-10-23', 'INFORMASI', 'Keluar', 'INFORMASI PELAKSANAAN UTS T.A. 2023/2024,PENGAJUAN', '', '', '', '', 'Sekretaris', ''),
(65, 'Scan2025-07-16_085553.pdf', '026/SK/UMB/X/2024', '2024-10-08', 'INFORMASI', 'Keluar', 'PENETAPAN KELULUSAN MAHASISWA PROGRAM SARJANA FAKU', '', '', '', '', 'Sekretaris', ''),
(66, 'Scan2025-07-16_110301.pdf', '015/SD/UMB/IX/2024', '2024-09-12', 'UNDANGAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA PENYELENGGARAAN SOSIAL', '', '', '', '', 'Sekretaris', ''),
(67, 'Scan2025-07-16_090454.pdf', '025/SK/UMB/VIII/2024', '2024-08-30', 'INFORMASI', 'Keluar', 'PENETAPAN MAHASISWA BARU UNIVERSITAS MAYASARI BAKT', '', '', '', '', 'Sekretaris', ''),
(68, 'Scan2025-07-16_112208.pdf', '013/UMB,.AS/KEP/2023', '2023-09-02', 'INFORMASI', 'Keluar', 'KALENDER AKADEMIK UNIERSITAS MAYASARI BAKTI TAHUN ', '', '', '', '', 'Sekretaris', ''),
(69, 'Scan2025-07-16_085011.pdf', '006/SE/UMB/XII/2024', '2024-12-18', 'INFORMASI', 'Keluar', 'PENUNDAAN PELAKSANAAN WISUDA KE-1 UNIVERSITAS MAYA', '', '', '', '', 'Sekretaris', ''),
(71, 'Scan2025-07-16_105746.pdf', '002/UND/UMB/I/2025', '2025-01-17', 'UNDANGAN', 'Keluar', 'UNDANGAN DAN MOHON KESEDIAAN MENJADI NARASUMBER KU', '', '', '', '', 'Sekretaris', ''),
(72, 'Scan2025-07-16_110052.pdf', '051/SD/UMB/VIII/2024', '2024-08-29', 'INFORMASI', 'Keluar', 'KETERSEDIAAN UNTUK SEMINAR NASIONAL DAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(73, 'Scan2025-07-16_095831.pdf', '015/SD/UMB-BAKAK/I/2025', '2025-01-16', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(74, 'Scan2025-07-16_112002.pdf', '001/BAKAK/UMB/VII/2023', '2023-08-10', 'DINAS INTERNAL', 'Keluar', 'PERMINTAAS PERENCANAAN JADWAL KEGIATAN', '', '', '', '', 'Sekretaris', ''),
(75, 'Scan2025-07-16_095927.pdf', '016/SD/UMB-BAKAK/I/2025', '2025-01-16', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(76, 'Scan2025-07-16_100011.pdf', '017/SD/UMB-BAKAK/II/2025', '2025-02-10', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(77, 'Scan2025-07-16_112051.pdf', '004/BAKAK/UMB/I/2024', '2024-01-22', 'LAPORAN', 'Keluar', 'LAPORAN HASIL PELAKSANAAN UAS DAN PERSIAPAN MENJEL', '', '', '', '', 'Sekretaris', ''),
(78, 'Scan2025-07-16_100049.pdf', '018/SD/UMB-BAKAK/II/2025', '2025-02-10', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2024-2025', '', '', '', '', 'Sekretaris', ''),
(79, 'Scan2025-07-16_100131.pdf', '019/SD/UMB-BAKAK/II/2025', '2025-02-10', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(80, 'Scan2025-07-16_100250.pdf', '020/SD/UMB-BAKAK/II/2025', '2025-02-10', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(81, 'Scan2025-07-16_112526.pdf', '008/BAKAK/UMB/IX/2023', '2023-09-08', 'INFORMASI', 'Keluar', 'PELAKSANAAN PENGENALAN KEHIDUPAN KAPUS MAHASIWA BA', '', '', '', '', 'Sekretaris', ''),
(82, 'Scan2025-07-16_100332.pdf', '021/SD/UMB-BAKAK/II/2025', '2025-02-10', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(83, 'Scan2025-07-16_112325.pdf', '08.021/FT/UMBII/2024', '2024-02-26', 'INFORMASI', 'Keluar', 'PEMBERITAHUAN HASIL PERTEMUAN MAHASISWA FT MENGENA', '', '', '', '', 'Sekretaris', ''),
(84, 'Scan2025-07-16_100411.pdf', '023/SD/UMB/X/2024', '2024-10-03', 'UNDANGAN', 'Keluar', 'SURAT PERMOHONAN SAMBUTAN DAN MEMBUKA ACARA', '', '', '', '', 'Sekretaris', ''),
(85, 'Scan2025-07-16_100525.pdf', '024/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(86, 'Scan2025-07-16_110838.pdf', '009/BAKAK/UMB/IX/2023', '2023-09-15', 'DINAS INTERNAL', 'Keluar', 'PEMENUHAN DATA KEBUTUHAN BIRO BPKSSU', '', '', '', '', 'Sekretaris', ''),
(87, '025-SD.pdf', '025/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(88, 'Scan2025-07-16_111621.pdf', '007/BAKAK/UMB/IX/2023', '2023-09-07', 'SURAT PEMBERITAHUAN', 'Keluar', 'PEMENUHAN DOSEN PENGAMPU SEMESTER GANJIL TAHUN AKA', '', '', '', '', 'Sekretaris', ''),
(89, 'Scan2025-07-16_103217.pdf', '026/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(90, 'Scan2025-07-16_103303.pdf', '027/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(91, 'Scan2025-07-16_111236.pdf', '002/BAKAK/UMB/VII/2023', '2023-08-15', 'LAPORAN', 'Keluar', 'PERMINTAAN PROGRES PENYELESAIAN DATA UNTUK KEBUTUH', '', '', '', '', 'Sekretaris', ''),
(92, 'Scan2025-07-16_103340.pdf', '028/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(93, 'Scan2025-07-16_103503.pdf', '030/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-026', '', '', '', '', 'Sekretaris', ''),
(94, 'Scan2025-07-16_103536.pdf', '031/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(95, 'Scan2025-07-16_112430.pdf', '019/U.6/UMB/II/2024', '2024-01-03', 'INFORMASI', 'Keluar', 'PERMOHONAN AKUN BKD,INFORMASI RENCANA PELAKSANAAN ', '', '', '', '', 'Sekretaris', ''),
(96, 'Scan2025-07-16_103601.pdf', '032/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(97, 'Scan2025-07-16_103654.pdf', '033/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(98, 'Scan2025-07-16_103728.pdf', '034/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(99, 'Scan2025-07-16_103800.pdf', '035/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(100, 'Scan2025-07-16_090103.pdf', '06/U.8/UMB/VII/2024', '2024-07-23', 'EDARAN', 'Keluar', 'TAHAPAN PENGISIAN JABATAN STRUKTURAL DAN FUNGSIONA', '', '', '', '', 'Sekretaris', ''),
(101, 'Scan2025-07-16_103835.pdf', '036/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(102, 'Scan2025-07-16_103903.pdf', '037/SD/UMB-BAKAK/I/2025', '2025-01-23', 'PERMOHONAN', 'Keluar', 'KUNJUNGAN SEKOLAH UNTUK SOSIALISASI PMB 2025-2026', '', '', '', '', 'Sekretaris', ''),
(103, 'Scan2025-07-16_110026.pdf', '001/ST/UMB/I/2025', '2025-01-17', 'SURAT TUGAS', 'Keluar', 'SURAT TUGAS', '', '', '', '', 'Sekretaris', ''),
(104, 'Scan2025-07-16_104151.pdf', '046/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(105, 'Scan2025-07-16_104000.pdf', '043/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(106, 'Scan2025-07-16_104220.pdf', '047/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KUNJUNGAN SILATURAHMI DAN KERJA S', '', '', '', '', 'Sekretaris', ''),
(107, 'Scan2025-07-16_104031.pdf', '044/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(108, 'Scan2025-07-16_104248.pdf', '048/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(109, 'Scan2025-07-16_104317.pdf', '049/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(110, 'Scan2025-07-16_104348.pdf', '050/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(111, 'Scan2025-07-16_104125.pdf', '045/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(112, 'Scan2025-07-16_104420.pdf', '051/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(113, 'Scan2025-07-16_104449.pdf', '052/U.6/UMB/IX/2024', '2024-09-02', 'PERMOHONAN', 'Keluar', 'SURAT PERMOHONAN KERJA SAMA', '', '', '', '', 'Sekretaris', ''),
(114, 'Scan2025-07-16_143410.pdf', '-', '2024-04-04', 'BERITA', 'Keluar', 'BERITA ACARA SERAH TERIMA IJAZAH DAN TRANSKIP NILA', '', '', '', '', 'Sekretaris', ''),
(115, 'Scan2025-07-16_143049.pdf', '011/BAKAK/UMB/V/2024', '2024-04-30', 'LAPORAN', 'Keluar', 'LAPORAN HASIL RENCANA PELAKSANAAN UTS SEMESTER GEN', '', '', '', '', 'Sekretaris', ''),
(116, 'Scan2025-07-16_143209.pdf', '004/BAKAK/UMB/I/2024', '2024-01-22', 'LAPORAN', 'Keluar', 'LAPORAN HASIL RENCANA PELAKSANAAN UAS DAN PERSIAPA', '', '', '', '', 'Sekretaris', ''),
(117, 'Scan2025-07-17_084448.pdf', '001/E.4/FV/UMB/I/2024', '2024-01-26', 'INFORMASI', 'Keluar', 'HASIL PLOTTING DOSEN SEMESTER GENAP TAHUN AKADEMIK', '', '', '', '', 'Sekretaris', ''),
(118, 'Scan2025-07-16_144222.pdf', '001/KBJ/UMB/XI/2023', '2023-11-08', 'DOKUMEN KEBIJAKAN', 'Masuk', 'TARGET JUMLAH CALON MAHASISWA BARU KATEGORI & KUOT', '-', 'FAKULTAS,PRODI,,PMB,KEUANGAN,AKADEMIK ', '2023-11-08', 'Terlaksana', 'Sekretaris', ''),
(119, 'Scan2025-07-17_084405.pdf', '001/U.1/FEB/I/2024', '2024-01-22', 'INFORMASI', 'Keluar', 'PERMINTAAN PENDATAAN PLOTTING DOSEN FAKULTAS EKONO', '', '', '', '', 'Sekretaris', ''),
(120, 'Scan2025-07-17_084601.pdf', '006/B-1/FH-UMB/I/2024', '2024-01-23', 'INFORMASI', 'Keluar', 'PERMINTAAN PENDATAAN PLOTTING DOSEN FAKULTAS HUKUM', '', '', '', '', 'Sekretaris', ''),
(121, 'Scan2025-07-17_084929.pdf', '01/A/FV-UPW/I/2024', '2024-01-26', 'INFORMASI', 'Keluar', 'DATA PROYEKSI DOSEN PENGAMPU MATAKULIAH DARI PRODI', '', '', '', '', 'Sekretaris', ''),
(122, 'Scan2025-07-17_085040.pdf', '006/B-1/FH-UMB/I/2024', '2024-01-23', 'INFORMASI', 'Keluar', 'REKAPITULASI PENYAJIAN MATA KULIAH SEMESTER GENAP ', '', '', '', '', 'Sekretaris', ''),
(123, 'Scan2025-07-17_084747.pdf', '01/A/FV-UPW/I/2024', '2024-01-26', 'INFORMASI', 'Keluar', 'MATA KULIAH PROGRAM STUDI BISNIS DIGITAL FAKULTAS ', '', '', '', '', 'Sekretaris', ''),
(124, 'Scan2025-07-16_145158.pdf', '037/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'PENETAPAN OPERATOR PDDIKTI PROGRAM STUDI AKUTANSI ', '', '', '', '', 'Sekretaris', ''),
(125, 'Scan2025-07-16_145506.pdf', '038/UMB.A8/KEP/2023', '2023-12-08', 'SURAT KEPUTUSAN', 'Keluar', 'PENETAPAN PANITIA SELEKSI PPKS(PENCEGAHAN DAN PENA', '', '', '', '', 'Sekretaris', ''),
(126, 'Scan2025-07-16_145404.pdf', '038/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'PENETAPAN OPERATOR PDDIKTI PROGRAM STUDI USAHA PER', '', '', '', '', 'Sekretaris', ''),
(127, 'Scan2025-07-17_085040.pdf', '006/B-1/FH-UMB/I/2024', '2024-01-23', 'INFORMASI', 'Keluar', 'REKAPITULASI PENYAJIAN MATA KULIAH SEMESTER GENAP ', '', '', '', '', 'Sekretaris', ''),
(128, 'Scan2025-07-16_145600.pdf', '039/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'PENETAPAN OPERATOR PDDIKTI PROGRAM STUDI TEKNIK IN', '', '', '', '', 'Sekretaris', ''),
(129, 'Scan2025-07-17_085603.pdf', '-', '2024-01-22', 'INFORMASI', 'Keluar', 'FORMAT PENGIRIMAN DATA PROYEKSI DOSEN PENGAMPU MAT', '', '', '', '', 'Sekretaris', ''),
(130, 'Scan2025-07-16_145648.pdf', '39/UMB.A8/KEP/2023', '2023-12-08', 'SURAT KEPUTUSAN ', 'Keluar', 'PENETAPAN SATGAS (SATUAN TUGAS) PPKS (PENCEGAHAN D', '', '', '', '', 'Sekretaris', ''),
(131, 'Scan2025-07-17_085633.pdf', '-', '2024-01-22', 'INFORMASI', 'Keluar', 'FORMAT PENGIRIMAN DATA PROYEKSI DOSEN PENGAMPU MAT', '', '', '', '', 'Sekretaris', ''),
(132, 'Scan2025-07-16_145828.pdf', '40/UMB/A8/KEP/2023', '2023-12-06', 'SURAT KEPUTUSAN', 'Keluar', 'PERUBAHAN GELAR BAGI LULUSAN PROGRAM STUDI TEKNIK ', '', '', '', '', 'Sekretaris', ''),
(133, 'Scan2025-07-17_085718.pdf', '-', '2024-01-22', 'INFORMASI', 'Keluar', 'FORMAT PENGIRIMAN DATA PROYEKSI DOSEN PENGAMPU MAT', '', '', '', '', 'Sekretaris', ''),
(134, 'Scan2025-07-16_145740.pdf', '040/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'PENETAPAN OPERATOR PDDIKTI PROGRAM STUDI TEKNIK ME', '', '', '', '', 'Sekretaris', ''),
(135, 'Scan2025-07-16_145946.pdf', '041/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'TENTANG OPERATOR PDDIKTI PROGRAM STUDI TEKNIK MESI', '', '', '', '', 'Sekretaris', ''),
(136, 'Scan2025-07-16_113949.pdf', '004/U.3./FV/UMB/II/2024', '2024-02-13', 'SURAT PENGAJUAN', 'Keluar', 'AJUAN MoU MITRA KERJASAMA INDUSTRI', '', '', '', '', 'Sekretaris', ''),
(137, 'Scan2025-07-16_150103.pdf', '042/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'TENTANG PENETAPAN OPERATOR PDDIKTI PROGRAM STUDI M', '', '', '', '', 'Sekretaris', ''),
(138, 'Scan2025-07-16_150151.pdf', '043/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'TENTANG PENETAPAN OPERATOR STUDI KEWIRAUSAHAAN UNI', '', '', '', '', 'Sekretaris', ''),
(139, 'Scan2025-07-16_150239.pdf', '044/UMB.A8/KEP/2023', '2023-11-28', 'SURAT KEPUTUSAN', 'Keluar', 'TENTANG PENETAPAN OPERATOR PDDIKTI PROGRAM STUDI H', '', '', '', '', 'Sekretaris', ''),
(140, 'Scan2025-07-16_150353.pdf', '016/BAKAK/UMB/XI/2023', '2023-11-28', 'PERMOHONAN', 'Keluar', 'PERMOHONAN PENGHAPUSAN STATUS DOSEN TETAP S-1 DAN ', '', '', '', '', 'Sekretaris', ''),
(141, 'Scan2025-07-16_152150.pdf', '006/UMB.A8/KEP/III/2024', '2024-03-18', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN KELULUSAN MAHASISWA PADA PROGRAM', '', '', '', '', 'Sekretaris', ''),
(142, 'Scan2025-07-16_152309.pdf', '009/P.10/UMB/V/2024', '2024-05-15', 'SURAT PERNYATAAN', 'Keluar', 'SURAT PERNYATAAN', '', '', '', '', 'Sekretaris', ''),
(143, 'Scan2025-07-16_152344.pdf', '012/P.10/UMB/V/2024', '2024-05-30', 'SURAT PERNYATAAN', 'Keluar', 'SURAT PERNYATAAN', '', '', '', '', 'Sekretaris', ''),
(144, 'Scan2025-07-16_152500.pdf', '017/U.6/SDM-UMB/VI/2024', '2024-06-12', 'SURAT KETERANGAN', 'Keluar', 'SURAT KETERANGAN', '', '', '', '', 'Sekretaris', ''),
(145, 'Scan2025-07-16_152539.pdf', '-', '2023-10-26', 'PERMOHONAN', 'Masuk', 'PINDAH FAKULTAS', 'MUHAMMAD HANHAN NUGRAHA,M.TR.T', 'KETUA PROGRAM STUDI', '2023-10-26', 'Terlaksana', 'Sekretaris', ''),
(146, 'Scan2025-07-16_152238.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'INFORMASI', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU UNIVERSITAS MAYAS', '', '', '', '', 'Sekretaris', ''),
(147, 'Scan2025-07-16_115003.pdf', '003/DEKAN-FEB/UMB/VII/2023', '2023-08-10', 'SURAT PENGAJUAN', 'Masuk', 'PENGAJUAN DOSEN TIDAK TETAP', 'Ir.Mia Sumiarsih,M.M.', 'DEKAN FAKULTAS EKONOMI DAN BISNIS', '2023-08-10', 'Terlaksana', 'Sekretaris', ''),
(148, 'Scan2025-07-16_151226.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(149, 'Scan2025-07-16_151327.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(150, 'Scan2025-07-16_151401.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(151, 'Scan2025-07-16_115049.pdf', '004/BAKAK/UMB/IX/2023', '2023-08-10', 'SURAT KETERANGAN', 'Masuk', 'SURAT KETERANGAN', 'Dewanto Rosian Adhy,MT.', 'Wakil Rektor', '2023-08-10', 'Terlaksana', 'Sekretaris', ''),
(152, 'Scan2025-07-16_115146.pdf', '005/BAKAK/UMB/IX/2023', '2023-08-10', 'SURAT KETERANGAN', 'Masuk', 'SURAT KETERANGAN', 'Dewanto Rosian Adhy,MT.', 'Wakil Rektor', '2023-08-10', 'Terlaksana', 'Sekretaris', ''),
(153, 'Scan2025-07-16_151541.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(154, 'Scan2025-07-16_151620.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(155, 'Scan2025-07-16_151716.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(156, 'Scan2025-07-16_115255.pdf', '006/BAKAK/UMB/II/2024', '2024-02-24', 'INFORMASI', 'Keluar', 'LAPORAN HASIL RENCANA PELAKSANAAN KKN DAN PERSIAPA', '', '', '', '', 'Sekretaris', ''),
(157, 'Scan2025-07-16_151753.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(158, 'Scan2025-07-16_115352.pdf', '009/U.6/UMB/I/2024', '2024-01-24', 'SURAT PERMOHONAN', 'Keluar', 'PERMOHONAN KERJASAMA', '', '', '', '', 'Sekretaris', ''),
(159, 'Scan2025-07-16_151830.pdf', '026/UMB.A8/KEP/2023', '2023-10-20', 'KEPUTUSAN REKTOR', 'Keluar', 'TENTANG PENETAPAN MAHASISWA BARU TAHUN AKADEMIK 20', '', '', '', '', 'Sekretaris', ''),
(160, 'Scan2025-07-16_115428.pdf', '10/RUS/YMBU/II/2024', '2024-02-12', 'UNDANGAN', 'Masuk', 'UNDANGAN RAPAT', 'Dr.H.Kholis M, Drs.,M.Pd', 'Organ Yayasan,Wakil Rektor UMB,Para kepala Biro UM', '2024-02-12', 'Terlaksana', 'Sekretaris', ''),
(161, 'Scan2025-07-16_114446.pdf', '-', '2023-08-15', 'PENGAJUAN', 'Masuk', 'DOSEN YANG MENGAMPU MKDU FAKULTAS TEKNIK UMB SEMES', 'RACHMANTO H', 'DEKAN FT', '2023-08-16', 'Terlaksana', 'Sekretaris', ''),
(162, 'Scan2025-07-16_115507.pdf', '011/TU.01.02/SMKN3BJR', '2024-01-12', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN SISWA PRAKTIK KERJA LAPANGAN (PKL)', 'PLH KEPALA SMK NEGERI 3 BANJAR Tohidin,M.Pd', 'UNIVERSITAS MAYASARI BAKTI', '2024-07-22', 'Terlaksana', 'Sekretaris', ''),
(163, 'Scan2025-07-16_113841.pdf', '001/P.1/FV/UMB/VIII/2023', '2023-08-15', 'PENGAJUAN', 'Masuk', 'PENGAJUAN DOSEN PENGAMPU SEMESTER GANJIL T.A. 2023', 'PUPUN SAEPUL ROHMAN, S.E.I., M.E.SY.', 'DEKAN FAKULTAS VOKASI', '2023-08-15', 'Terlaksana', 'Sekretaris', ''),
(164, 'Scan2025-07-16_112829.pdf', '009/BD-FV-UMB/U/III/2024', '2024-03-06', 'PERBAIKAN', 'Masuk', 'PERBAIKAN NILAI MAHASISWA', 'IR. HARRY RAMDHANI HADIANTO, ST., M.KOM.', 'KETUA PROGRAM STUDI', '2024-03-06', 'Terlaksana', 'Sekretaris', ''),
(165, 'Scan2025-07-16_115551.pdf', '176/K.A.L/X/2023', '2023-10-23', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN KEMITRAAN UNTUK PROGRAM KAMPUNG IKLIM', 'Kepada Desa Sukahurip', 'Ketua LPPM POLITEKNIK BISNIS MAYASARI BAKTI', '2023-10-23', 'Terlaksana', 'Sekretaris', ''),
(166, 'Scan2025-07-16_112930.pdf', '009/E.4/FV/UMB/VIII/2023', '2023-08-21', 'INFORMASI', 'Masuk', 'PROGRES PENYELESAIAN DATA MIGRASI UNIVERSITAS MAYA', 'PUPUN SAEPUL ROHMAN, S.E.I., M.E.SY.', 'DEKAN FAKULTAS VOKASI', '2023-08-21', 'Terlaksana', 'Sekretaris', ''),
(167, 'Scan2025-07-16_115624.pdf', '-', '2024-01-12', 'SURAT KONTRAK KERJASAMA', 'Keluar', 'KONTRAK KERJASAMA PENDIDIKAN SISTEM GANDA', '', '', '', '', 'Sekretaris', ''),
(168, 'Scan2025-07-16_114559.pdf', '-', '2024-01-01', 'LAPORAN', 'Keluar', 'SPP MAHASISWA UMB', '', '', '', '', 'Sekretaris', ''),
(169, 'Scan2025-07-16_113640.pdf', '-', '2023-07-13', 'LAPORAN', 'Keluar', 'LEMBAR PROGRAM CAPAIAN KINERJA DOSEN', '', '', '', '', 'Sekretaris', ''),
(170, 'Scan2025-07-16_114109.pdf', '-', '2023-07-13', 'LAPORAN', 'Keluar', 'LEMBAR PROGRAM CAPAIAN KINERJA DOSEN ', '', '', '', '', 'Sekretaris', ''),
(171, 'Scan2025-07-16_144112.pdf', '03.003/FT/UMB/VIII/2023', '2023-08-03', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN LOLOS BUTUH DOSEN', 'DEKAN FAKULTAS TEKNIK Rachmanto Hadiputranto,ST.,M.Pd', 'Syamsu Nurkarim,ST.,MM. KEPALA BAGIAN SDM DAN UMUM', '2023-08-03', 'Terlaksana', 'Sekretaris', ''),
(172, 'Scan2025-07-16_143946.pdf', '03.019/FT/UMB/IX/2023 , 03.019/FT/UMB/IX/2023', '2023-09-27', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN PENGHAPUSAN DOSEN TETAP S- 1 , PERMOHON', 'Dekan Fakultas Teknik Rachmanto Hadiputranto,ST.,M.Pd', 'REKTOR UNIVERSITAS MAYASARI BAKTI', '2023-09-27', 'Terlaksana', 'Sekretaris', ''),
(173, 'Scan2025-07-16_144345.pdf', '03.051/FT/UMB/II/2024', '2024-02-21', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN PENERBITAN IJAZAH DAN TRANSKIP NILAI UM', 'Dewanto Rosian Adhy,MT.', 'REKTOR UNIVERSITAS MAYASARI BAKTI', '2024-02-21', 'Terlaksana', 'Sekretaris', ''),
(174, 'Scan2025-07-16_143846.pdf', '003/KU-1/UMB/VII/2023', '2023-10-11', 'SURAT PERMOHONAN', 'Masuk', 'SURAT PERMOHONAN PINDAH PROGRAM STUDI MAHASISWA UN', 'STAFF KEUANGAN FAKULTAS VOKASI UNIVERSITAS MAYASARI BAKTI Annisa Rahmi Nurmaliani,S.E , Susilo Prata', 'DEKAN FAKULTAS VOKASI UNIVERSITAS MAYASARI BAKTI T', '2023-10-11', 'Terlaksana', 'Sekretaris', ''),
(175, 'Scan2025-07-16_144458.pdf', '03.051/FT/UMB/11/2024', '2024-01-21', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN PENERBITAS IJAZAH DAN TRANSKIP NILAI UM', 'Dekan Fakultas Teknik Rachmanto Hadiputranto,ST.,M.Pd', 'Biro Akademik', '2024-02-21', 'Terlaksana', 'Sekretaris', ''),
(176, 'Scan2025-07-16_144540.pdf', '-', '2023-08-21', 'SURAT,DOKUMEN', 'Keluar', '143 SURAT AREA KOTA TASIKMALAYA,4 BUNDEL SURAT LAM', '', '', '', '', 'Sekretaris', ''),
(177, 'Scan2025-07-16_144627.pdf', '-', '2023-08-03', 'INFORMASI', 'Keluar', 'PENGANTAR SURAT PENGUNDURAN DIRI CALON PEGAWAI TET', '', '', '', '', 'Sekretaris', ''),
(178, 'Scan2025-07-16_144746.pdf', '454/UN58.06/PM.00.00/2024', '2024-07-24', 'SURAT PERMOHONAN', 'Masuk', 'PERMOHONAN IZIN PENELITIAN', 'KEPALA LPPM UNSIL TASIK', 'REKTOR UNIVERSITAS MAYASARI BAKTI', '2024-07-24', 'Terlaksana', 'Sekretaris', ''),
(179, 'Scan2025-07-16_144833.pdf', '9149/LL4/HM,2024', '2024-07-11', 'UNDANGAN', 'Masuk', 'UNDANGAN PROGRAM  EDUCATE 2024', 'LIDIKA IV', 'Biro Akademik', '2024-07-11', 'Terlaksana', 'Sekretaris', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transkip`
--

CREATE TABLE `transkip` (
  `id` int(11) NOT NULL,
  `nim` bigint(20) NOT NULL,
  `kode` varchar(60) NOT NULL,
  `mata_kuliah` text NOT NULL,
  `mat_eng` text NOT NULL,
  `sks` int(11) NOT NULL,
  `nilai` varchar(50) NOT NULL,
  `huruf` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transkip`
--

INSERT INTO `transkip` (`id`, `nim`, `kode`, `mata_kuliah`, `mat_eng`, `sks`, `nilai`, `huruf`) VALUES
(907, 0, '', '', '', 0, '', ''),
(964, 0, '', '', '', 0, '', ''),
(1021, 0, '', '', '', 0, '', ''),
(1078, 0, '', '', '', 0, '', ''),
(1079, 21170003, 'BDI101', 'Pengantar Manajemen', 'Introduction to Management', 2, '4', 'A'),
(1080, 21170003, 'BDI102', 'Pengantar Ilmu Ekonomi', 'Introduction to Economics', 3, '2', 'C'),
(1081, 21170003, 'BDI103', 'Pengantar Bisnis', 'Introduction to Business', 3, '3', 'B'),
(1082, 21170003, 'BDI104', 'Pengantar Teknologi Informasi dan Komunikasi', 'Introduction to Information and Communication Technology', 3, '3', 'B'),
(1083, 21170003, 'BDI105', 'Pengantar Akuntasi', 'Introduction to Accounting', 3, '3', 'B'),
(1084, 21170003, 'BDI106', 'Pendidikan Agama Islam', 'Islamic Religious Education', 2, '4', 'A'),
(1085, 21170003, 'BDI107', 'Bahasa Indonesia', 'Indonesian Language', 2, '3', 'B'),
(1086, 21170003, 'BDI108', 'Bahasa Inggris I', 'English I', 2, '3', 'B'),
(1087, 21170003, 'BDI201', 'Pendidikan Pancasila', 'Pancasila Education', 2, '2', 'C'),
(1088, 21170003, 'BDI202', 'Bahasa Inggris II', 'English II', 2, '2', 'C'),
(1089, 21170003, 'BDI203', 'Manajemen Sumber Daya Manusia', 'Human Resource Management', 2, '3', 'B'),
(1090, 21170003, 'BDI204', 'Perilaku Organisasi', 'Organizational Behavior', 2, '4', 'A'),
(1091, 21170003, 'BDI205', 'Matematika Bisnis', 'Business Mathematics', 3, '2', 'C'),
(1092, 21170003, 'BDI206', 'Manajemen Pemasaran I', 'Marketing Management I', 2, '4', 'A'),
(1093, 21170003, 'BDI207', 'Manajemen Operasional', 'Operations Management', 2, '2', 'C'),
(1094, 21170003, 'BDI208', 'Praktikum Dasar-Dasar Pemograman', 'Programming Fundamentals Practicum', 3, '3', 'B'),
(1095, 21170003, 'BDI209', 'Pendidikan Kewarganegaraan', 'Civic Education', 2, '3', 'B'),
(1096, 21170003, 'BDI301', 'Komunikasi dan Negosiasi Bisnis', 'Business Communication and Negotiation', 3, '4', 'A'),
(1097, 21170003, 'BDI302', 'UI/UX', 'UI/UX Design', 2, '4', 'A'),
(1098, 21170003, 'BDI303', 'Statistika Bisnis', 'Business Statistics', 3, '3', 'B'),
(1099, 21170003, 'BDI304', 'Pemrograman Visual', 'Visual Programming', 3, '3', 'B'),
(1100, 21170003, 'BDI305', 'Pasar Modal', 'Capital Market', 2, '3', 'B'),
(1101, 21170003, 'BDI306', 'Fotografi dan Videografi Dasar', 'Basic Photography and Videography', 3, '4', 'A'),
(1102, 21170003, 'BDI307', 'Manajemen Keuangan', 'Financial Management', 2, '3', 'B'),
(1103, 21170003, 'BDI308', 'Digital Content Creation', 'Digital Content Creation', 3, '3', 'B'),
(1104, 21170003, 'BDI401', 'Business Modeling', 'Business Modeling', 3, '3', 'B'),
(1105, 21170003, 'BDI402', 'Etika Bisnis', 'Business Ethics', 2, '3', 'B'),
(1106, 21170003, 'BDI403', 'Bisnis Internasional', 'International Business', 2, '4', 'A'),
(1107, 21170003, 'BDI404', 'Pemrograman Web', 'Web Programming', 3, '4', 'A'),
(1108, 21170003, 'BDI405', 'Database', 'Database', 3, '4', 'A'),
(1109, 21170003, 'BDI406', 'Digital Marketing', 'Digital Marketing', 3, '3', 'B'),
(1110, 21170003, 'BDI407', 'Manajemen Media Sosial & Ads Management', 'Social Media Management & Ads Management', 3, '3', 'B'),
(1111, 21170003, 'BDI408', 'Kewirausahaan', 'Entrepreneurship', 3, '3', 'B'),
(1112, 21170003, 'BDI501', 'Hukum Bisnis', 'Business Law', 2, '3', 'B'),
(1113, 21170003, 'BDI502', 'Bisnis Digital', 'Digital Business', 3, '2', 'C'),
(1114, 21170003, 'BDI503', 'Manajemen Resiko', 'Risk Management', 3, '4', 'A'),
(1115, 21170003, 'BDI504', 'Enterprise Resource Planning (ERP)', 'Enterprise Resource Planning (ERP)', 3, '4', 'A'),
(1116, 21170003, 'BDI505', 'Strategi Bisnis Digital dan Implementasi', 'Digital Business Strategy and Implementation', 2, '3', 'B'),
(1117, 21170003, 'BDI506', 'Project 1 (Membangun Perancangan Web E-Commerce)', 'Project 1 (E-Commerce Website Design)', 2, '4', 'A'),
(1118, 21170003, 'BDI507', 'Public Speaking and Carieer Mentoring', 'Public Speaking and Career Mentoring', 3, '4', 'A'),
(1119, 21170003, 'BDI508', 'Manajemen Proyek', 'Project Management', 3, '2', 'C'),
(1120, 21170003, 'BDI509', 'Multimedia', 'Multimedia', 2, '3', 'B'),
(1121, 21170003, 'BDI601', 'Kewirausahaan Digital', 'Digital Entrepreneurship', 3, '4', 'A'),
(1122, 21170003, 'BDI602', 'Analisis Laporan Keuangan', 'Financial Statement Analysis', 3, '4', 'A'),
(1123, 21170003, 'BDI603', 'Manajemen Stratejik', 'Strategic Management', 3, '3', 'B'),
(1124, 21170003, 'BDI604', 'Project 2 (Membuat Aplikasi E-Commerce)', 'Project 2 (E-Commerce Application Development)', 4, '4', 'A'),
(1125, 21170003, 'BDI605', 'Studi Kelayakan Bisnis', 'Business Feasibility Study', 3, '3', 'B'),
(1126, 21170003, 'BDI606', 'Desain Inovasi Produk', 'Product Innovation Design', 3, '3', 'B'),
(1127, 21170003, 'BDI607', 'Metode Penelitian', 'Research Methodology', 3, '4', 'A'),
(1128, 21170003, 'BDG701', 'Seminar', 'Seminar', 2, '4', 'A'),
(1129, 21170003, 'BDG702', 'Keterampilan Teknis', 'Technical Skills', 4, '4', 'A'),
(1130, 21170003, 'BDG703', 'Inisiatif dan Kreativitas', 'Initiative and Creativity', 4, '4', 'A'),
(1131, 21170003, 'BDG704', 'Komunikasi', 'Communication', 4, '4', 'A'),
(1132, 21170003, 'BDG705', 'Kepemimpinan dan Kerjasama Tim', 'Leadership and Teamwork', 4, '4', 'A'),
(1133, 21170003, 'BDG706', 'Manajemen Waktu', 'Time Management', 4, '4', 'A'),
(1134, 21170003, 'BDG801', 'Tugas Akhir', 'Final Project', 6, '4', 'A'),
(1135, 0, '', '', '', 0, '', ''),
(1361, 21210005, 'BDI101', 'Pengantar Manajemen', 'Introduction to Management', 2, '4', 'A'),
(1362, 21210005, 'BDI102', 'Pengantar Ilmu Ekonomi', 'Introduction to Economics', 3, '2', 'C'),
(1363, 21210005, 'BDI103', 'Pengantar Bisnis', 'Introduction to Business', 3, '3', 'B'),
(1364, 21210005, 'BDI104', 'Pengantar Teknologi Informasi dan Komunikasi', 'Introduction to Information and Communication Technology', 3, '3', 'B'),
(1365, 21210005, 'BDI105', 'Pengantar Akuntasi', 'Introduction to Accounting', 3, '3', 'B'),
(1366, 21210005, 'BDI106', 'Pendidikan Agama Islam', 'Islamic Religious Education', 2, '4', 'A'),
(1367, 21210005, 'BDI107', 'Bahasa Indonesia', 'Indonesian Language', 2, '3', 'B'),
(1368, 21210005, 'BDI108', 'Bahasa Inggris I', 'English I', 2, '3', 'B'),
(1369, 21210005, 'BDI201', 'Pendidikan Pancasila', 'Pancasila Education', 2, '2', 'C'),
(1370, 21210005, 'BDI202', 'Bahasa Inggris II', 'English II', 2, '2', 'C'),
(1371, 21210005, 'BDI203', 'Manajemen Sumber Daya Manusia', 'Human Resource Management', 2, '3', 'B'),
(1372, 21210005, 'BDI204', 'Perilaku Organisasi', 'Organizational Behavior', 2, '4', 'A'),
(1373, 21210005, 'BDI205', 'Matematika Bisnis', 'Business Mathematics', 3, '2', 'C'),
(1374, 21210005, 'BDI206', 'Manajemen Pemasaran I', 'Marketing Management I', 2, '4', 'A'),
(1375, 21210005, 'BDI207', 'Manajemen Operasional', 'Operations Management', 2, '2', 'C'),
(1376, 21210005, 'BDI208', 'Praktikum Dasar-Dasar Pemograman', 'Programming Fundamentals Practicum', 3, '3', 'B'),
(1377, 21210005, 'BDI209', 'Pendidikan Kewarganegaraan', 'Civic Education', 2, '3', 'B'),
(1378, 21210005, 'BDI301', 'Komunikasi dan Negosiasi Bisnis', 'Business Communication and Negotiation', 3, '4', 'A'),
(1379, 21210005, 'BDI302', 'UI/UX', 'UI/UX Design', 2, '4', 'A'),
(1380, 21210005, 'BDI303', 'Statistika Bisnis', 'Business Statistics', 3, '3', 'B'),
(1381, 21210005, 'BDI304', 'Pemrograman Visual', 'Visual Programming', 3, '3', 'B'),
(1382, 21210005, 'BDI305', 'Pasar Modal', 'Capital Market', 2, '3', 'B'),
(1383, 21210005, 'BDI306', 'Fotografi dan Videografi Dasar', 'Basic Photography and Videography', 3, '4', 'A'),
(1384, 21210005, 'BDI307', 'Manajemen Keuangan', 'Financial Management', 2, '3', 'B'),
(1385, 21210005, 'BDI308', 'Digital Content Creation', 'Digital Content Creation', 3, '3', 'B'),
(1386, 21210005, 'BDI401', 'Business Modeling', 'Business Modeling', 3, '3', 'B'),
(1387, 21210005, 'BDI402', 'Etika Bisnis', 'Business Ethics', 2, '3', 'B'),
(1388, 21210005, 'BDI403', 'Bisnis Internasional', 'International Business', 2, '4', 'A'),
(1389, 21210005, 'BDI404', 'Pemrograman Web', 'Web Programming', 3, '4', 'A'),
(1390, 21210005, 'BDI405', 'Database', 'Database', 3, '4', 'A'),
(1391, 21210005, 'BDI406', 'Digital Marketing', 'Digital Marketing', 3, '3', 'B'),
(1392, 21210005, 'BDI407', 'Manajemen Media Sosial & Ads Management', 'Social Media Management & Ads Management', 3, '3', 'B'),
(1393, 21210005, 'BDI408', 'Kewirausahaan', 'Entrepreneurship', 3, '3', 'B'),
(1394, 21210005, 'BDI501', 'Hukum Bisnis', 'Business Law', 2, '3', 'B'),
(1395, 21210005, 'BDI502', 'Bisnis Digital', 'Digital Business', 3, '2', 'C'),
(1396, 21210005, 'BDI503', 'Manajemen Resiko', 'Risk Management', 3, '4', 'A'),
(1397, 21210005, 'BDI504', 'Enterprise Resource Planning (ERP)', 'Enterprise Resource Planning (ERP)', 3, '4', 'A'),
(1398, 21210005, 'BDI505', 'Strategi Bisnis Digital dan Implementasi', 'Digital Business Strategy and Implementation', 2, '3', 'B'),
(1399, 21210005, 'BDI506', 'Project 1 (Membangun Perancangan Web E-Commerce)', 'Project 1 (E-Commerce Website Design)', 2, '4', 'A'),
(1400, 21210005, 'BDI507', 'Public Speaking and Carieer Mentoring', 'Public Speaking and Career Mentoring', 3, '4', 'A'),
(1401, 21210005, 'BDI508', 'Manajemen Proyek', 'Project Management', 3, '2', 'C'),
(1402, 21210005, 'BDI509', 'Multimedia', 'Multimedia', 2, '3', 'B'),
(1403, 21210005, 'BDI601', 'Kewirausahaan Digital', 'Digital Entrepreneurship', 3, '4', 'A'),
(1404, 21210005, 'BDI602', 'Analisis Laporan Keuangan', 'Financial Statement Analysis', 3, '4', 'A'),
(1405, 21210005, 'BDI603', 'Manajemen Stratejik', 'Strategic Management', 3, '3', 'B'),
(1406, 21210005, 'BDI604', 'Project 2 (Membuat Aplikasi E-Commerce)', 'Project 2 (E-Commerce Application Development)', 4, '4', 'A'),
(1407, 21210005, 'BDI605', 'Studi Kelayakan Bisnis', 'Business Feasibility Study', 3, '3', 'B'),
(1408, 21210005, 'BDI606', 'Desain Inovasi Produk', 'Product Innovation Design', 3, '3', 'B'),
(1409, 21210005, 'BDI607', 'Metode Penelitian', 'Research Methodology', 3, '4', 'A'),
(1410, 21210005, 'BDG701', 'Seminar', 'Seminar', 2, '4', 'A'),
(1411, 21210005, 'BDG702', 'Keterampilan Teknis', 'Technical Skills', 4, '4', 'A'),
(1412, 21210005, 'BDG703', 'Inisiatif dan Kreativitas', 'Initiative and Creativity', 4, '4', 'A'),
(1413, 21210005, 'BDG704', 'Komunikasi', 'Communication', 4, '4', 'A'),
(1414, 21210005, 'BDG705', 'Kepemimpinan dan Kerjasama Tim', 'Leadership and Teamwork', 4, '4', 'A'),
(1415, 21210005, 'BDG706', 'Manajemen Waktu', 'Time Management', 4, '4', 'A'),
(1416, 21210005, 'BDG801', 'Tugas Akhir', 'Final Project', 6, '4', 'A');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `jabatan` varchar(50) NOT NULL,
  `level` varchar(50) NOT NULL,
  `id_pegawai` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `jabatan`, `level`, `id_pegawai`, `foto`) VALUES
(15, 'perpus', '$2y$10$0gaqi/KJG55/9.ALYL1FmujoVeGrpQBXnXk6J9x8uZn1YQ1JkOwc.', 'Perpus', 'Perpus', 'Arsip', NULL, NULL),
(16, 'admin', '$2y$10$BnYHn/Wu6AtSDJyHSxVboetoEKCwXxi6gtuTxSdaGvUi.afse.Ioe', 'admin', 'Admin', 'Admin', NULL, NULL),
(18, 'sekretaris', '$2y$10$8NzzFSNbE3ZAu4IFyPzBNOl7p8ZEqqg35vP3AyI4ykpc5vUCD10Zy', 'sekretaris', 'Sekretaris', 'Arsip', NULL, NULL),
(19, 'uang', '$2y$10$c47h4JGki1fWzEKOMNMAleq.cF1x3.eOScdmPJWzwL1hiQffNCIFi', 'uang', 'Sekretaris', 'Keuangan', NULL, NULL),
(20, 'arief', '$2y$10$CZaw.yj3elatry1PLyCCgeiu1uvH7Dy3cBe7G/qAzLVT2zBIMcYG6', 'Arief maulana rizki', 'Teknik', 'Dekan', NULL, NULL),
(146, 'SDM', '$2y$10$d79VRUxfaMLtHCrfXzbCfeUpHg1bdHYcnZDwjqCxaGIUKZCPdO0AC', 'SDM', 'SDM', 'Arsip', NULL, NULL),
(147, 'Rami', '$2y$10$Zswqp4KXJkXXrCdl7LdmWuHwimnGZ.MZ2RdXzGYwTxzuoCLR7cykS', 'Rami', 'Humas', 'arsip', NULL, 'uploads/foto_1755595559_1607.jpg'),
(148, 'galih', '$2y$10$AK0gMYJkviNxmwG7y373VeSAvRAIFOdfDlBDv/hPKrad5EtIsXrL2', 'Galih', 'Humas', 'arsip', NULL, 'uploads/foto_1755596791_3288.jpg'),
(150, 'wulan', '$2y$10$BFJOt/6pd7sgmrsbjo9lneg7WmqnHFNst7wC2B/GuJHTCx1QP1thW', 'Wulan', 'Sekretaris', 'Arsip', NULL, 'uploads/foto_1755596869_9942.jpg'),
(152, 'rizki', '$2y$10$okWnHXqz4KsoxwWchpLeWObucAVSwokjQ/eI4NBjsJr.2X9ygCnA2', 'rizki', 'SDM', 'arsip', NULL, 'uploads/foto_1755596936_4994.jpg'),
(153, 'cinta', '$2y$10$fMNs48KgyQlHF47EfwDTP.i9iSz8JZfqoCrgPdP2PfmvsPaPlsGOa', 'cinta', 'Teknik', 'arsip', NULL, 'uploads/foto_1755596979_1508.jpg'),
(154, 'rakha', '$2y$10$LRYxiBJ6LMsHktLiI4ZX6.HC51R09l8rQQ8/4kh0gNJSTAmeLq9Cy', 'rakha', 'Marketing', 'arsip', NULL, 'uploads/foto_1755597027_8731.jpg'),
(156, 'tita', '$2y$10$jr3OJdaCezTMyIqd0HU3XOzKbNLBaPwBAfo7BMwBwjOTdgMVnVGb2', 'tita', 'LKA', 'arsip', NULL, NULL),
(157, 'wili', '$2y$10$Cy7iZz3C8I.BKgCmGRWGYuMnepgNXx559VWaeRcIpirP6J.q5lE1a', 'wili', 'Humas', 'arsip', NULL, NULL),
(158, 'siti', '$2y$10$V9T11EMVEEbNfQHFsd31zufZL9MbxpkYsI6E3bmlFMNONuG1FZx0.', 'siti', 'SDM', 'arsip', NULL, NULL),
(159, 'amel', '$2y$10$1dmTKZkEDqQgJMFUwl27ge7cP3/UDlFb0urDWLEMbhOe/rz3SUp0m', 'amel', 'KEUANGAN', 'arsip', NULL, NULL),
(160, 'laras', '$2y$10$6twLjFX0B0X.jtIq4MEo/uYdfjFJ/ASPvHCKXJW85GavFN0wqQcEu', 'Laras Ayu Novianti', 'Humas', 'arsip', NULL, NULL),
(164, 'rangga', '$2y$10$0zPGjbS1yqeWZiv.BXOCzOqa09oKAnq5nPZ9SgxNTMYn228hz2BEG', 'rangga', 'Akademik', 'Arsip', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `absen_records`
--
ALTER TABLE `absen_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `divisi`
--
ALTER TABLE `divisi`
  ADD PRIMARY KEY (`id_divisi`);

--
-- Indeks untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `fakultas`
--
ALTER TABLE `fakultas`
  ADD PRIMARY KEY (`id_fakultas`),
  ADD KEY `fakultas_ibfk_1` (`id_dekan`);

--
-- Indeks untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `lembur`
--
ALTER TABLE `lembur`
  ADD PRIMARY KEY (`id_lembur`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pagu_anggaran`
--
ALTER TABLE `pagu_anggaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  ADD PRIMARY KEY (`id_pegawai`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pencairan_anggaran`
--
ALTER TABLE `pencairan_anggaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengajuan_id` (`pengajuan_id`);

--
-- Indeks untuk tabel `pengajuan_anggaran`
--
ALTER TABLE `pengajuan_anggaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengaturan_absen`
--
ALTER TABLE `pengaturan_absen`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengeluaran_anggaran`
--
ALTER TABLE `pengeluaran_anggaran`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pencairan_id` (`pencairan_id`);

--
-- Indeks untuk tabel `prodi`
--
ALTER TABLE `prodi`
  ADD PRIMARY KEY (`id_prodi`);

--
-- Indeks untuk tabel `surat`
--
ALTER TABLE `surat`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transkip`
--
ALTER TABLE `transkip`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pegawai` (`id_pegawai`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `absen_records`
--
ALTER TABLE `absen_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `divisi`
--
ALTER TABLE `divisi`
  MODIFY `id_divisi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `fakultas`
--
ALTER TABLE `fakultas`
  MODIFY `id_fakultas` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `lembur`
--
ALTER TABLE `lembur`
  MODIFY `id_lembur` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `mahasiswa`
--
ALTER TABLE `mahasiswa`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=338;

--
-- AUTO_INCREMENT untuk tabel `pagu_anggaran`
--
ALTER TABLE `pagu_anggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pegawai`
--
ALTER TABLE `pegawai`
  MODIFY `id_pegawai` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pencairan_anggaran`
--
ALTER TABLE `pencairan_anggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengajuan_anggaran`
--
ALTER TABLE `pengajuan_anggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `pengaturan_absen`
--
ALTER TABLE `pengaturan_absen`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengeluaran_anggaran`
--
ALTER TABLE `pengeluaran_anggaran`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT untuk tabel `prodi`
--
ALTER TABLE `prodi`
  MODIFY `id_prodi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `surat`
--
ALTER TABLE `surat`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=181;

--
-- AUTO_INCREMENT untuk tabel `transkip`
--
ALTER TABLE `transkip`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1417;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `absen_records`
--
ALTER TABLE `absen_records`
  ADD CONSTRAINT `absen_records_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `lembur`
--
ALTER TABLE `lembur`
  ADD CONSTRAINT `lembur_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pencairan_anggaran`
--
ALTER TABLE `pencairan_anggaran`
  ADD CONSTRAINT `pencairan_anggaran_ibfk_1` FOREIGN KEY (`pengajuan_id`) REFERENCES `pengajuan_anggaran` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengeluaran_anggaran`
--
ALTER TABLE `pengeluaran_anggaran`
  ADD CONSTRAINT `pengeluaran_anggaran_ibfk_1` FOREIGN KEY (`pencairan_id`) REFERENCES `pencairan_anggaran` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
