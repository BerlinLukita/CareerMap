-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Des 2026 pada 15.19
-- Versi server: 10.11.16-MariaDB
-- Versi PHP: 8.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `careermap`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `applications`
--

CREATE TABLE `applications` (
  `id` int(10) UNSIGNED NOT NULL,
  `job_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `cv_path` varchar(255) NOT NULL,
  `cover_letter` text DEFAULT NULL,
  `status` enum('submitted','under_review','interview','accepted','rejected') NOT NULL DEFAULT 'submitted',
  `applied_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `applications`
--

INSERT INTO `applications` (`id`, `job_id`, `student_id`, `cv_path`, `cover_letter`, `status`, `applied_at`, `updated_at`) VALUES
(5, 7, 21, 'uploads/cvs/efa9018bc85f2e4a076019705647ca7c.pdf', 'Yth. Tim Recruitment PT Teknologi Nusantara,\r\n\r\nSaya tertarik untuk mengikuti program magang Web Developer Intern. Saya memiliki minat dalam pengembangan aplikasi berbasis web dan ingin mengembangkan kemampuan teknis serta memperoleh pengalaman kerja secara langsung.\r\n\r\nSaya berharap dapat memperoleh kesempatan untuk belajar dan berkontribusi bersama tim PT Teknologi Nusantara.\r\n\r\nTerima kasih atas perhatian dan kesempatan yang diberikan.\r\n\r\nHormat saya,\r\nAndi Pratama', 'under_review', '2026-12-03 14:05:08', '2026-12-03 14:06:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `application_status_history`
--

CREATE TABLE `application_status_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `application_id` int(10) UNSIGNED NOT NULL,
  `changed_by` int(10) UNSIGNED NOT NULL,
  `status` enum('submitted','under_review','interview','accepted','rejected') NOT NULL,
  `note` text DEFAULT NULL,
  `changed_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `application_status_history`
--

INSERT INTO `application_status_history` (`id`, `application_id`, `changed_by`, `status`, `note`, `changed_at`) VALUES
(5, 5, 21, 'submitted', 'Mahasiswa mengirimkan lamaran.', '2026-12-03 14:05:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `company_documents`
--

CREATE TABLE `company_documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_id` int(10) UNSIGNED NOT NULL,
  `document_name` varchar(150) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `document_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `admin_note` text DEFAULT NULL,
  `uploaded_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `company_documents`
--

INSERT INTO `company_documents` (`id`, `company_id`, `document_name`, `file_path`, `document_status`, `admin_note`, `uploaded_at`) VALUES
(1, 25, 'Profil Perusahaan dan Dokumen Verifikasi TN.png', 'uploads/perusahaan/documents/doc_company_25_1796305618_Profil_Perusahaan_dan_Dokumen_Verifikasi_TN.png', 'pending', NULL, '2026-12-03 13:46:58'),
(2, 26, 'Screenshot 2026-12-03 205717.png', 'uploads/perusahaan/documents/doc_company_26_1796306255_Screenshot_2026-12-03_205717.png', 'pending', NULL, '2026-12-03 13:57:35'),
(3, 27, 'Screenshot 2026-12-03 205930.png', 'uploads/perusahaan/documents/doc_company_27_1796306382_Screenshot_2026-12-03_205930.png', 'pending', NULL, '2026-12-03 13:59:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `company_profiles`
--

CREATE TABLE `company_profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(150) NOT NULL,
  `industry` varchar(100) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(25) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `year_founded` year(4) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `verification_status` enum('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  `verification_note` text DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `company_profiles`
--

INSERT INTO `company_profiles` (`user_id`, `company_name`, `industry`, `address`, `phone`, `website`, `description`, `year_founded`, `logo_path`, `verification_status`, `verification_note`, `verified_at`) VALUES
(25, 'PT Teknologi Nusantara', 'Teknologi Informasi', 'Jl. Malioboro No. 10, Yogyakarta', '081234567801', 'https://teknusantara.example.com', 'PT Teknologi Nusantara merupakan perusahaan yang bergerak di bidang teknologi informasi dengan fokus pada pengembangan produk digital, solusi perangkat lunak, dan layanan transformasi digital untuk berbagai sektor industri.  Kami berkomitmen menghadirkan solusi teknologi yang inovatif, andal, dan mudah digunakan untuk membantu perusahaan meningkatkan efisiensi serta mengembangkan bisnis.', NULL, 'uploads/perusahaan/logos/logo_company_25_1796305618.png', 'verified', NULL, '2026-12-03 20:48:23'),
(26, 'CV Kreatif Digital', 'Media & Kreatif', 'Jl. Gejayan No. 25, Yogyakarta', '081234567802', 'https://kreatifdigital.example.com', 'CV Kreatif Digital merupakan perusahaan yang bergerak di bidang industri kreatif dan layanan desain digital. Kami berfokus pada pengembangan identitas visual, desain grafis, UI/UX, serta solusi kreatif untuk kebutuhan bisnis dan pemasaran digital.  **Visi:** Menjadi mitra kreatif terpercaya dalam menghasilkan karya visual yang inovatif dan berkualitas.  **Misi:** - Menghasilkan desain kreatif yang komunikatif dan menarik. - Membantu bisnis membangun identitas merek yang kuat. - Mengembangkan solusi desain digital sesuai kebutuhan pengguna. - Menciptakan lingkungan kerja yang kolaboratif dan inovatif.', NULL, 'uploads/perusahaan/logos/logo_company_26_1796306255.png', 'verified', NULL, '2026-12-03 21:02:38'),
(27, 'PT Maju Finansial', 'Keuangan & Perbankan', 'Jl. Jenderal Sudirman No. 15, Yogyakarta', '081234567803', 'https://majufinansial.example.com', 'PT Maju Finansial merupakan perusahaan simulasi yang bergerak di bidang layanan keuangan dan teknologi finansial. Kami berfokus pada pengembangan solusi digital untuk mendukung pengelolaan keuangan, analisis bisnis, dan peningkatan kualitas layanan keuangan.  **Visi:** Menjadi perusahaan layanan keuangan digital yang inovatif dan terpercaya.  **Misi:** - Mengembangkan solusi keuangan berbasis teknologi. - Memberikan layanan yang mudah diakses dan informatif. - Mendukung literasi dan pengelolaan keuangan digital. - Mengembangkan talenta profesional di bidang keuangan dan teknologi.', NULL, 'uploads/perusahaan/logos/logo_company_27_1796306382.png', 'verified', NULL, '2026-12-03 21:02:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_categories`
--

CREATE TABLE `job_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `job_categories`
--

INSERT INTO `job_categories` (`id`, `category_name`, `description`, `created_at`) VALUES
(1, 'Software Development', 'Web, mobile, dan software engineering', '2026-11-23 08:20:07'),
(2, 'Product Management', 'Perencanaan produk dan strategi digital', '2026-11-23 08:20:07'),
(3, 'UI/UX Design', 'Desain antarmuka dan pengalaman pengguna', '2026-11-23 08:20:07'),
(4, 'Data & Analytics', 'Data analyst dan business intelligence', '2026-11-23 08:20:07'),
(5, 'Marketing', 'Digital marketing dan komunikasi', '2026-11-23 08:20:07'),
(6, 'Human Resources', 'Rekrutmen dan pengelolaan SDM', '2026-11-23 08:20:07'),
(7, 'Finance & Accounting', 'Keuangan dan akuntansi', '2026-11-23 08:20:07');

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_vacancies`
--

CREATE TABLE `job_vacancies` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `department` varchar(100) DEFAULT NULL,
  `job_type` enum('Magang','Full-time') NOT NULL,
  `duration` varchar(100) DEFAULT NULL,
  `location` varchar(150) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `description` text NOT NULL,
  `qualifications` text NOT NULL,
  `status` enum('draft','published','closed','disabled') NOT NULL DEFAULT 'draft',
  `moderation_note` text DEFAULT NULL,
  `moderated_by` int(10) UNSIGNED DEFAULT NULL,
  `published_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `job_vacancies`
--

INSERT INTO `job_vacancies` (`id`, `company_id`, `category_id`, `title`, `department`, `job_type`, `duration`, `location`, `latitude`, `longitude`, `deadline`, `description`, `qualifications`, `status`, `moderation_note`, `moderated_by`, `published_at`, `created_at`, `updated_at`) VALUES
(7, 25, 1, 'Web Developer Intern', 'Engineering', 'Magang', NULL, 'Yogyakarta', NULL, NULL, '2026-12-31', 'PT Teknologi Nusantara membuka kesempatan magang bagi mahasiswa yang tertarik mengembangkan kemampuan di bidang Web Development.\r\n\r\nTanggung Jawab:\r\n\r\nMengembangkan fitur aplikasi berbasis web.\r\n\r\nMembuat tampilan menggunakan HTML, CSS, dan JavaScript.\r\n\r\nMembantu integrasi frontend dan backend.\r\n\r\nMelakukan pengujian dan perbaikan bug.\r\n\r\nBerkolaborasi dengan tim developer.\r\n\r\nKualifikasi:\r\n\r\nMahasiswa aktif minimal semester 4.\r\n\r\nMemahami dasar HTML, CSS, JavaScript, dan PHP.\r\n\r\nMemahami dasar database MySQL.\r\n\r\nMampu bekerja sama dalam tim.\r\n\r\nMemiliki kemauan belajar yang tinggi.\r\n\r\nBenefit:\r\n\r\nPengalaman kerja nyata.\r\n\r\nBimbingan dari tim developer.\r\n\r\nSertifikat magang.\r\n\r\nPengalaman mengerjakan proyek digital.', 'PT Teknologi Nusantara membuka kesempatan magang bagi mahasiswa yang tertarik mengembangkan kemampuan di bidang Web Development.\r\n\r\nTanggung Jawab:\r\n\r\nMengembangkan fitur aplikasi berbasis web.\r\n\r\nMembuat tampilan menggunakan HTML, CSS, dan JavaScript.\r\n\r\nMembantu integrasi frontend dan backend.\r\n\r\nMelakukan pengujian dan perbaikan bug.\r\n\r\nBerkolaborasi dengan tim developer.\r\n\r\nKualifikasi:\r\n\r\nMahasiswa aktif minimal semester 4.\r\n\r\nMemahami dasar HTML, CSS, JavaScript, dan PHP.\r\n\r\nMemahami dasar database MySQL.\r\n\r\nMampu bekerja sama dalam tim.\r\n\r\nMemiliki kemauan belajar yang tinggi.\r\n\r\nBenefit:\r\n\r\nPengalaman kerja nyata.\r\n\r\nBimbingan dari tim developer.\r\n\r\nSertifikat magang.\r\n\r\nPengalaman mengerjakan proyek digital.', 'published', NULL, NULL, '2026-12-03 20:50:55', '2026-12-03 13:50:55', '2026-12-03 13:50:55'),
(8, 25, 3, 'UI/UX Design Intern', 'Product & Design', 'Magang', NULL, 'Yogyakarta', NULL, NULL, '2026-12-31', 'PT Teknologi Nusantara membuka kesempatan magang bagi mahasiswa yang memiliki minat dalam bidang UI/UX Design dan pengembangan pengalaman pengguna.\r\n\r\n**Tanggung Jawab:**\r\n1. Membuat wireframe dan prototype aplikasi.\r\n2. Merancang antarmuka website dan aplikasi.\r\n3. Melakukan riset sederhana terkait kebutuhan pengguna.\r\n4. Membuat user flow dan user journey.\r\n5. Berkolaborasi dengan tim developer.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami prinsip dasar UI/UX Design.\r\n3. Mampu menggunakan Figma.\r\n4. Memiliki kreativitas dan perhatian terhadap detail.\r\n5. Mampu bekerja sama dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman mengerjakan proyek desain nyata.\r\n- Mentoring dari tim desain.\r\n- Sertifikat magang.\r\n- Portofolio profesional.', 'PT Teknologi Nusantara membuka kesempatan magang bagi mahasiswa yang memiliki minat dalam bidang UI/UX Design dan pengembangan pengalaman pengguna.\r\n\r\n**Tanggung Jawab:**\r\n1. Membuat wireframe dan prototype aplikasi.\r\n2. Merancang antarmuka website dan aplikasi.\r\n3. Melakukan riset sederhana terkait kebutuhan pengguna.\r\n4. Membuat user flow dan user journey.\r\n5. Berkolaborasi dengan tim developer.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami prinsip dasar UI/UX Design.\r\n3. Mampu menggunakan Figma.\r\n4. Memiliki kreativitas dan perhatian terhadap detail.\r\n5. Mampu bekerja sama dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman mengerjakan proyek desain nyata.\r\n- Mentoring dari tim desain.\r\n- Sertifikat magang.\r\n- Portofolio profesional.', 'published', NULL, NULL, '2026-12-03 20:51:50', '2026-12-03 13:51:50', '2026-12-03 13:51:50'),
(9, 25, 4, 'Data Analyst Intern', 'Data & Analytics', 'Magang', NULL, 'Yogyakarta', NULL, NULL, '2026-12-31', 'PT Teknologi Nusantara membuka kesempatan magang bagi mahasiswa yang tertarik pada pengolahan data, analisis informasi, dan visualisasi data.\r\n\r\n**Tanggung Jawab:**\r\n1. Mengumpulkan dan mengolah data perusahaan.\r\n2. Melakukan analisis data untuk menghasilkan informasi yang berguna.\r\n3. Membuat visualisasi data dan laporan sederhana.\r\n4. Membantu mengidentifikasi tren berdasarkan data.\r\n5. Berkolaborasi dengan tim dalam penyusunan laporan.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami dasar Microsoft Excel atau Google Sheets.\r\n3. Memiliki pemahaman dasar SQL.\r\n4. Memahami konsep dasar statistik.\r\n5. Teliti, komunikatif, dan mampu bekerja dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman analisis data secara langsung.\r\n- Mentoring dari tim profesional.\r\n- Sertifikat magang.\r\n- Pengalaman mengerjakan proyek analisis data.', 'PT Teknologi Nusantara membuka kesempatan magang bagi mahasiswa yang tertarik pada pengolahan data, analisis informasi, dan visualisasi data.\r\n\r\n**Tanggung Jawab:**\r\n1. Mengumpulkan dan mengolah data perusahaan.\r\n2. Melakukan analisis data untuk menghasilkan informasi yang berguna.\r\n3. Membuat visualisasi data dan laporan sederhana.\r\n4. Membantu mengidentifikasi tren berdasarkan data.\r\n5. Berkolaborasi dengan tim dalam penyusunan laporan.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami dasar Microsoft Excel atau Google Sheets.\r\n3. Memiliki pemahaman dasar SQL.\r\n4. Memahami konsep dasar statistik.\r\n5. Teliti, komunikatif, dan mampu bekerja dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman analisis data secara langsung.\r\n- Mentoring dari tim profesional.\r\n- Sertifikat magang.\r\n- Pengalaman mengerjakan proyek analisis data.', 'published', NULL, NULL, '2026-12-03 20:52:26', '2026-12-03 13:52:26', '2026-12-03 13:52:26'),
(10, 26, 3, 'Graphic Designer Intern', 'Creative', 'Magang', NULL, 'Yogyakarta', NULL, NULL, '2026-12-31', 'CV Kreatif Digital membuka kesempatan magang bagi mahasiswa yang memiliki minat dan kreativitas dalam bidang desain grafis dan komunikasi visual.\r\n\r\n**Tanggung Jawab:**\r\n1. Membuat desain konten media sosial.\r\n2. Membuat poster, banner, dan materi promosi digital.\r\n3. Mengembangkan konsep visual sesuai kebutuhan proyek.\r\n4. Menyesuaikan desain berdasarkan masukan tim.\r\n5. Menjaga konsistensi identitas visual perusahaan.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 3.\r\n2. Menguasai dasar desain grafis.\r\n3. Mampu menggunakan Canva, Figma, atau Adobe Photoshop.\r\n4. Memiliki kreativitas dan perhatian terhadap detail.\r\n5. Mampu bekerja sama dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman proyek desain nyata.\r\n- Mentoring desain.\r\n- Sertifikat magang.\r\n- Portofolio profesional.', 'CV Kreatif Digital membuka kesempatan magang bagi mahasiswa yang memiliki minat dan kreativitas dalam bidang desain grafis dan komunikasi visual.\r\n\r\n**Tanggung Jawab:**\r\n1. Membuat desain konten media sosial.\r\n2. Membuat poster, banner, dan materi promosi digital.\r\n3. Mengembangkan konsep visual sesuai kebutuhan proyek.\r\n4. Menyesuaikan desain berdasarkan masukan tim.\r\n5. Menjaga konsistensi identitas visual perusahaan.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 3.\r\n2. Menguasai dasar desain grafis.\r\n3. Mampu menggunakan Canva, Figma, atau Adobe Photoshop.\r\n4. Memiliki kreativitas dan perhatian terhadap detail.\r\n5. Mampu bekerja sama dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman proyek desain nyata.\r\n- Mentoring desain.\r\n- Sertifikat magang.\r\n- Portofolio profesional.', 'published', NULL, NULL, '2026-12-03 20:55:20', '2026-12-03 13:55:20', '2026-12-03 13:55:20'),
(11, 27, 7, 'Finance Staff Intern', 'Finance', 'Magang', NULL, 'Yogyakarta', NULL, NULL, '2026-12-31', 'PT Maju Finansial membuka kesempatan magang bagi mahasiswa yang tertarik mempelajari pengelolaan keuangan, administrasi, dan analisis laporan keuangan.\r\n\r\n**Tanggung Jawab:**\r\n1. Membantu pencatatan transaksi keuangan.\r\n2. Membantu menyusun laporan keuangan sederhana.\r\n3. Melakukan pengarsipan dokumen keuangan.\r\n4. Membantu proses administrasi departemen Finance.\r\n5. Melakukan pemeriksaan data keuangan.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami dasar akuntansi dan keuangan.\r\n3. Mampu menggunakan Microsoft Excel.\r\n4. Teliti, disiplin, dan bertanggung jawab.\r\n5. Mampu bekerja sama dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman kerja di bidang keuangan.\r\n- Mentoring dari tim Finance.\r\n- Sertifikat magang.\r\n- Pengalaman administrasi dan pelaporan keuangan.', 'PT Maju Finansial membuka kesempatan magang bagi mahasiswa yang tertarik mempelajari pengelolaan keuangan, administrasi, dan analisis laporan keuangan.\r\n\r\n**Tanggung Jawab:**\r\n1. Membantu pencatatan transaksi keuangan.\r\n2. Membantu menyusun laporan keuangan sederhana.\r\n3. Melakukan pengarsipan dokumen keuangan.\r\n4. Membantu proses administrasi departemen Finance.\r\n5. Melakukan pemeriksaan data keuangan.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami dasar akuntansi dan keuangan.\r\n3. Mampu menggunakan Microsoft Excel.\r\n4. Teliti, disiplin, dan bertanggung jawab.\r\n5. Mampu bekerja sama dalam tim.\r\n\r\n**Benefit:**\r\n- Pengalaman kerja di bidang keuangan.\r\n- Mentoring dari tim Finance.\r\n- Sertifikat magang.\r\n- Pengalaman administrasi dan pelaporan keuangan.', 'published', NULL, NULL, '2026-12-03 21:00:24', '2026-12-03 14:00:24', '2026-12-03 14:00:24'),
(12, 27, 4, 'Business Analyst Intern', 'Business Development', 'Magang', NULL, 'Yogyakarta', NULL, NULL, '2026-12-31', 'PT Maju Finansial membuka kesempatan magang bagi mahasiswa yang tertarik pada analisis bisnis, pengolahan data, dan pengembangan strategi perusahaan.\r\n\r\n**Tanggung Jawab:**\r\n1. Membantu melakukan analisis kebutuhan bisnis.\r\n2. Mengumpulkan dan mengolah data perusahaan.\r\n3. Membuat laporan hasil analisis sederhana.\r\n4. Membantu mengidentifikasi peluang pengembangan bisnis.\r\n5. Berkoordinasi dengan tim terkait.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami dasar analisis bisnis.\r\n3. Mampu menggunakan Microsoft Excel atau Google Sheets.\r\n4. Memiliki kemampuan komunikasi yang baik.\r\n5. Teliti dan mampu berpikir analitis.\r\n\r\n**Benefit:**\r\n- Pengalaman analisis bisnis.\r\n- Mentoring dari tim profesional.\r\n- Sertifikat magang.\r\n- Pengalaman proyek nyata.', 'PT Maju Finansial membuka kesempatan magang bagi mahasiswa yang tertarik pada analisis bisnis, pengolahan data, dan pengembangan strategi perusahaan.\r\n\r\n**Tanggung Jawab:**\r\n1. Membantu melakukan analisis kebutuhan bisnis.\r\n2. Mengumpulkan dan mengolah data perusahaan.\r\n3. Membuat laporan hasil analisis sederhana.\r\n4. Membantu mengidentifikasi peluang pengembangan bisnis.\r\n5. Berkoordinasi dengan tim terkait.\r\n\r\n**Kualifikasi:**\r\n1. Mahasiswa aktif minimal semester 4.\r\n2. Memahami dasar analisis bisnis.\r\n3. Mampu menggunakan Microsoft Excel atau Google Sheets.\r\n4. Memiliki kemampuan komunikasi yang baik.\r\n5. Teliti dan mampu berpikir analitis.\r\n\r\n**Benefit:**\r\n- Pengalaman analisis bisnis.\r\n- Mentoring dari tim profesional.\r\n- Sertifikat magang.\r\n- Pengalaman proyek nyata.', 'published', NULL, NULL, '2026-12-03 21:01:03', '2026-12-03 14:01:03', '2026-12-03 14:01:03');

-- --------------------------------------------------------

--
-- Struktur dari tabel `reports`
--

CREATE TABLE `reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `reporter_id` int(10) UNSIGNED NOT NULL,
  `reported_user_id` int(10) UNSIGNED DEFAULT NULL,
  `reported_company_id` int(10) UNSIGNED DEFAULT NULL,
  `reported_job_id` int(10) UNSIGNED DEFAULT NULL,
  `reason` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `status` enum('new','in_review','completed','dismissed') NOT NULL DEFAULT 'new',
  `admin_note` text DEFAULT NULL,
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `reviewed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `reports`
--

INSERT INTO `reports` (`id`, `reporter_id`, `reported_user_id`, `reported_company_id`, `reported_job_id`, `reason`, `description`, `status`, `admin_note`, `reviewed_by`, `created_at`, `reviewed_at`) VALUES
(5, 21, NULL, 27, 12, 'Informasi lowongan tidak sesuai', 'Informasi pada lowongan perlu diperiksa kembali untuk memastikan kesesuaian detail pekerjaan dan persyaratan yang dicantumkan.', 'in_review', NULL, 7, '2026-12-03 14:09:00', '2026-12-03 21:09:49');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saved_jobs`
--

CREATE TABLE `saved_jobs` (
  `id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `job_id` int(10) UNSIGNED NOT NULL,
  `saved_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saved_jobs`
--

INSERT INTO `saved_jobs` (`id`, `student_id`, `job_id`, `saved_at`) VALUES
(19, 21, 12, '2026-12-03 14:03:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `student_profiles`
--

CREATE TABLE `student_profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `nim` varchar(30) DEFAULT NULL,
  `study_program` varchar(100) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `cv_path` varchar(255) DEFAULT NULL,
  `portfolio_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `student_profiles`
--

INSERT INTO `student_profiles` (`user_id`, `nim`, `study_program`, `photo_path`, `cv_path`, `portfolio_url`) VALUES
(21, '231401001', 'Informatika', NULL, 'uploads/cvs/efa9018bc85f2e4a076019705647ca7c.pdf', NULL),
(22, '231401002', 'Sistem Informasi', NULL, NULL, NULL),
(23, '231401003', 'Teknik Industri', NULL, NULL, NULL),
(24, '231401004', 'Informatika', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `support_requests`
--

CREATE TABLE `support_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `topic` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `description` varchar(500) NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `contact_email` varchar(100) NOT NULL,
  `whatsapp` varchar(25) DEFAULT NULL,
  `status` enum('new','in_progress','completed') NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `support_tickets`
--

CREATE TABLE `support_tickets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `topic` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `whatsapp` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` enum('Baru','Sedang Diproses','Selesai') NOT NULL DEFAULT 'Baru'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `support_tickets`
--

INSERT INTO `support_tickets` (`id`, `user_id`, `topic`, `subject`, `description`, `attachment_path`, `email`, `whatsapp`, `created_at`, `status`) VALUES
(5, 21, 'Akun dan Profil', 'Kesulitan Mengakses Fitur Lamaran', 'Saya mengalami kendala saat mengakses halaman lamaran. Mohon bantuan untuk memeriksa kendala tersebut.', NULL, 'andi.pratama@example.com', '081234567804', '2026-12-03 14:10:56', 'Selesai');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('student','company','admin') NOT NULL,
  `status` enum('active','inactive','pending') NOT NULL DEFAULT 'active',
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `username`, `password_hash`, `role`, `status`, `must_change_password`, `created_at`, `updated_at`) VALUES
(7, 'Administrator CareerMap', 'admin@careermap.uajy.ac.id', 'admin', '$2y$12$PbbCR8Gzn/lpxHQRSiNR7OdEmVuY2kUL.fZYYqFYyq673UWPx7zEy', 'admin', 'active', 0, '2026-11-23 16:20:05', '2026-11-23 16:20:05'),
(21, 'Andi Pratama', 'andi.pratama@example.com', 'andipratama', '$2y$12$30fB/a1Mhk6bxZOxNac0XeOaPPa4ym2eeS/fTgFrDaByFi6Z.o2be', 'student', 'active', 0, '2026-12-03 12:01:59', '2026-12-03 12:01:59'),
(22, 'Siti Amelia', 'siti.amelia@example.com', 'sitiamelia', '$2y$12$os0poU6KNWTCAFOJLv.Xz.D.ds2AqtnGWC3KzW6ZxkdFz7i2a9jtK', 'student', 'active', 0, '2026-12-03 13:28:22', '2026-12-03 13:28:22'),
(23, 'Budi Santoso', 'budi.santoso@example.com', 'budisantoso', '$2y$12$ydziZa7UXDxQKKGaTRJQ4u7DkxSA5sHYvvxowgnytF/8/clyzACEG', 'student', 'active', 0, '2026-12-03 13:40:21', '2026-12-03 13:40:21'),
(24, 'Citra Lestari', 'citra.lestari@example.com', 'citralestari', '$2y$12$qYP1t/rtEm/5wN9cSGcAnek7QIxFxelfVHPHjO3/wuShaO1c.WcfK', 'student', 'active', 0, '2026-12-03 13:41:00', '2026-12-03 13:41:00'),
(25, 'PT Teknologi Nusantara', 'hr.teknusantara@example.com', 'teknusantara', '$2y$12$ayBr43W48.4YrIX9PAKkHepV95FIzyMwVkvqsynWPwWb22mexkr6e', 'company', 'active', 0, '2026-12-03 13:41:55', '2026-12-03 13:41:55'),
(26, 'CV Kreatif Digital', 'hr.kreatifdigital@example.com', 'kreatifdigital', '$2y$12$javu4HaCtLTa60ZmMNQjeuc0BMkmDdNlap6r5XvQ6sjDg7PbRxL9O', 'company', 'active', 0, '2026-12-03 13:42:55', '2026-12-03 13:54:19'),
(27, 'PT Maju Finansial', 'hr.majufinansial@example.com', 'majufinansial', '$2y$12$ndTaVmQvXDlfVj4fVE.Q7effYziZ5tO/QeLSVZdq6D92NaudhJ2f.', 'company', 'active', 0, '2026-12-03 13:43:54', '2026-12-03 13:43:54');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `job_id` (`job_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indeks untuk tabel `application_status_history`
--
ALTER TABLE `application_status_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `application_id` (`application_id`),
  ADD KEY `changed_by` (`changed_by`);

--
-- Indeks untuk tabel `company_documents`
--
ALTER TABLE `company_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`);

--
-- Indeks untuk tabel `company_profiles`
--
ALTER TABLE `company_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- Indeks untuk tabel `job_categories`
--
ALTER TABLE `job_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indeks untuk tabel `job_vacancies`
--
ALTER TABLE `job_vacancies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `company_id` (`company_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `moderated_by` (`moderated_by`);

--
-- Indeks untuk tabel `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reporter_id` (`reporter_id`),
  ADD KEY `reported_user_id` (`reported_user_id`),
  ADD KEY `reported_company_id` (`reported_company_id`),
  ADD KEY `reported_job_id` (`reported_job_id`),
  ADD KEY `reviewed_by` (`reviewed_by`);

--
-- Indeks untuk tabel `saved_jobs`
--
ALTER TABLE `saved_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`,`job_id`),
  ADD KEY `job_id` (`job_id`);

--
-- Indeks untuk tabel `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `nim` (`nim`);

--
-- Indeks untuk tabel `support_requests`
--
ALTER TABLE `support_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `support_tickets`
--
ALTER TABLE `support_tickets`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `application_status_history`
--
ALTER TABLE `application_status_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `company_documents`
--
ALTER TABLE `company_documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `job_categories`
--
ALTER TABLE `job_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `job_vacancies`
--
ALTER TABLE `job_vacancies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `saved_jobs`
--
ALTER TABLE `saved_jobs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `support_requests`
--
ALTER TABLE `support_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `support_tickets`
--
ALTER TABLE `support_tickets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `applications`
--
ALTER TABLE `applications`
  ADD CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`job_id`) REFERENCES `job_vacancies` (`id`),
  ADD CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `student_profiles` (`user_id`);

--
-- Ketidakleluasaan untuk tabel `application_status_history`
--
ALTER TABLE `application_status_history`
  ADD CONSTRAINT `application_status_history_ibfk_1` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `application_status_history_ibfk_2` FOREIGN KEY (`changed_by`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `company_documents`
--
ALTER TABLE `company_documents`
  ADD CONSTRAINT `company_documents_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company_profiles` (`user_id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `company_profiles`
--
ALTER TABLE `company_profiles`
  ADD CONSTRAINT `company_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `job_vacancies`
--
ALTER TABLE `job_vacancies`
  ADD CONSTRAINT `job_vacancies_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company_profiles` (`user_id`),
  ADD CONSTRAINT `job_vacancies_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `job_categories` (`id`),
  ADD CONSTRAINT `job_vacancies_ibfk_3` FOREIGN KEY (`moderated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_ibfk_1` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reports_ibfk_2` FOREIGN KEY (`reported_user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reports_ibfk_3` FOREIGN KEY (`reported_company_id`) REFERENCES `company_profiles` (`user_id`),
  ADD CONSTRAINT `reports_ibfk_4` FOREIGN KEY (`reported_job_id`) REFERENCES `job_vacancies` (`id`),
  ADD CONSTRAINT `reports_ibfk_5` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `saved_jobs`
--
ALTER TABLE `saved_jobs`
  ADD CONSTRAINT `saved_jobs_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `student_profiles` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `saved_jobs_ibfk_2` FOREIGN KEY (`job_id`) REFERENCES `job_vacancies` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD CONSTRAINT `student_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `support_requests`
--
ALTER TABLE `support_requests`
  ADD CONSTRAINT `support_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
