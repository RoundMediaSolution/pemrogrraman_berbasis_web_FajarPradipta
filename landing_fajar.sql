-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 02:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `landing_fajar`
--

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) DEFAULT '',
  `tanggal` datetime NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `article`
--

INSERT INTO `article` (`id`, `judul`, `isi`, `gambar`, `tanggal`, `username`) VALUES
(1, 'Rahasia Kerja Cepat di Excel: Panduan Lengkap Shortcut CTRL untuk Produktivitas Maksima', 'Dalam dunia profesional yang menuntut kecepatan, menguasai Microsoft Excel bukan sekadar tahu cara memasukkan rumus, tetapi juga tentang seberapa cepat Anda mampu mengolah data tersebut. Salah satu kunci utama efisiensi adalah penggunaan kombinasi tombol CTRL. Dengan mengurangi ketergantungan pada mouse, Anda dapat memangkas waktu kerja secara signifikan.\r\n\r\nShortcut CTRL di Excel berfungsi sebagai \"jalan pintas\" untuk menjalankan perintah yang sering digunakan. Berikut adalah kategori shortcut CTRL yang wajib Anda kuasai:\r\n\r\n1. Navigasi dan Seleksi Cepat\r\nBerpindah antar ribuan baris data tidak perlu dilakukan dengan scrolling manual.\r\n\r\nCTRL + Tombol Panah: Melompat ke ujung data (atas, bawah, kiri, atau kanan).\r\nCTRL + SHIFT + Tombol Panah: Menyorot (block) seluruh data hingga sel terakhir yang terisi.\r\nCTRL + Home: Kembali ke sel pertama (A1).\r\nCTRL + Page Up/Down: Berpindah antar Sheet dalam satu file.\r\n2. Manipulasi Data dan Format\r\nMempercepat proses input dan pengeditan tanpa harus mencari menu di ribbon.\r\n\r\nCTRL + D (Down): Menyalin isi sel di atasnya secara instan.\r\nCTRL + R (Right): Menyalin isi sel di sebelah kirinya.\r\nCTRL + 1: Membuka jendela Format Cells untuk mengatur angka, font, atau border.\r\nCTRL + T: Mengubah rentang data yang dipilih menjadi format Table resmi.\r\nCTRL + ; (Titik Koma): Memasukkan tanggal hari ini secara otomatis.\r\n3. Operasi Dasar yang Tak Tergantikan\r\nIni adalah dasar-dasar yang krusial untuk keamanan dan kecepatan kerja.\r\n\r\nCTRL + Z / Y: Undo dan Redo (pembatalan dan pengulangan aksi).\r\nCTRL + F: Mencari kata atau angka tertentu (Find).\r\nCTRL + H: Mencari dan mengganti data secara massal (Replace).\r\nCTRL + S: Menyimpan dokumen secara berkala agar data tidak hilang.\r\nMengintegrasikan shortcut ini ke dalam kebiasaan kerja sehari-hari mungkin terasa kaku pada awalnya. Namun, begitu otot tangan Anda terbiasa, Anda akan bekerja dengan jauh lebih mulus dan profesional.', '20261214024132.jpeg', '2026-12-14 02:41:32', 'admin'),
(2, 'Antara Harapan dan Hoaks: Mengapa Generasi Boomers Sering Terjebak Konten AI di Media Sosial?', 'Pernahkah Anda melihat grup WhatsApp keluarga tiba-tiba ramai dengan video luar biasa yang tampak terlalu indah untuk jadi kenyataan? Bagi generasi milenial dan Gen Z, membedakan konten asli dan buatan komputer mungkin sudah jadi insting. Namun bagi generasi orang tua kita (Boomers), dunia digital saat ini adalah medan tempur yang membingungkan.\r\n\r\nKejadian ini terasa sangat dekat bagi saya. Suatu hari, orang tua saya dengan antusias menunjukkan sebuah video di ponsel mereka. Isinya adalah rekaman sebuah pabrik otomotif megah di Indonesia yang diklaim sedang bekerja sama dengan Mercedes-Benz untuk memproduksi SUV mobil nasional (mobnas) dengan harga sangat terjangkau. Sebagai seseorang yang bekerja di bidang IT, jantung saya mencelos. Begitu saya amati, video itu 100% adalah AI-Generated Video. Sangat realistis, namun palsu.\r\n\r\nIronisnya, video tersebut awalnya tersebar di media sosial, masuk ke grup WA RT, dan akhirnya dipercayai oleh orang tua saya sebagai berita membanggakan. Di sinilah keprihatinan saya muncul: teknologi yang seharusnya mempermudah hidup, justru digunakan untuk memanipulasi harapan orang-orang yang kita sayangi.\r\n\r\nMengapa Boomers Begitu Mudah Percaya?\r\nGenerasi Boomers tumbuh di era di mana \"melihat adalah percaya\". Dulu, jika ada video atau foto, itu adalah bukti otentik. Mereka belum sepenuhnya terbiasa dengan kenyataan bahwa sekarang, video berkualitas tinggi bisa dibuat hanya dengan mengetikkan beberapa baris perintah (prompt) di aplikasi AI. Selain itu, rasa nasionalisme dan keinginan melihat kemajuan bangsa seringkali membuat mereka kurang kritis saat menerima berita positif, meski sumbernya tidak jelas.\r\n\r\nTips Menghindari Hoax dan Mengedukasi Orang Tua:\r\nEdukasi dengan Lembut, Bukan Menggurui: Jangan langsung menyalahkan saat mereka membagikan konten palsu. Jelaskan bahwa sekarang ada teknologi bernama AI yang bisa membuat \"video bohongan\" yang terlihat sangat nyata.\r\nPerhatikan Detail yang \"Aneh\": Ajari mereka melihat kejanggalan kecil dalam video AI, seperti gerakan tangan yang tidak alami, jumlah jari yang salah, atau tulisan/logo yang terlihat berbayang dan tidak terbaca jelas.\r\nCek Sumber Resmi: Biasakan mereka untuk tidak langsung percaya pada video tanpa logo media berita kredibel. Ajari mereka cara sederhana melakukan cross-check di Google dengan kata kunci terkait.\r\nSaring Sebelum Sharing: Tanamkan prinsip \"tunggu 10 menit\". Mintalah mereka untuk mengirimkan video tersebut kepada Anda terlebih dahulu sebelum membagikannya ke grup lain agar bisa Anda verifikasi.\r\nMelindungi orang tua dari hoaks AI bukan hanya soal teknologi, tapi soal menjaga komunikasi. Sebagai generasi yang lebih paham teknologi, tugas kita adalah menjadi \"penyaring\" yang sabar bagi mereka.\r\n\r\n#EdukasiDigital #GenerasiBoomer #KecerdasanBuatan #HoaksAI #TipsTeknologi #LiterasiDigital #ParentingOrangTua', '20261214024217.jpeg', '2026-12-14 02:42:17', 'admin'),
(3, 'Benteng Digital Keluarga: Standar Cyber Security Rumah yang Wajib Diterapkan Orang Awam', 'Banyak orang menganggap bahwa serangan siber hanya menyasar perusahaan besar atau instansi pemerintah. Padahal, rumah tangga adalah target empuk bagi para peretas karena biasanya memiliki sistem keamanan yang paling lemah. Sebagai orang awam, Anda tidak perlu menjadi ahli IT untuk melindungi keluarga. Cukup dengan menerapkan \"higiene digital\" yang disiplin, Anda sudah bisa menutup celah masuk bagi pelaku kejahatan.\r\n\r\nBerikut adalah standar keamanan siber rumah tangga yang mudah diterapkan namun sangat efektif:\r\n\r\n1. Amankan Jantung Koneksi: Router Wi-Fi\r\nRouter adalah gerbang utama internet di rumah Anda. Jika gerbang ini tidak dikunci, siapa pun bisa menyusup.\r\n\r\nGanti Nama & Password Default: Jangan gunakan nama Wi-Fi yang merujuk pada nama asli atau alamat rumah. Pastikan password Wi-Fi terdiri dari kombinasi huruf, angka, dan simbol.\r\nMatikan Fitur WPS: Fitur ini sering kali menjadi celah masuk yang mudah dibobol oleh aplikasi hacker pemula.\r\nUpdate Firmware: Secara berkala, cek pembaruan perangkat lunak router Anda untuk menutup lubang keamanan yang ditemukan produsen.\r\n2. Terapkan \"Double Lock\" (Autentikasi Dua Faktor)\r\nMenggunakan password saja saat ini sudah tidak cukup. Aktifkan Two-Factor Authentication (2FA) pada akun-akun krusial seperti Email, WhatsApp, dan Media Sosial. Dengan 2FA, meskipun peretas mengetahui password Anda, mereka tetap tidak bisa masuk tanpa kode unik yang dikirimkan ke ponsel Anda.\r\n\r\n3. Disiplin Pembaruan Perangkat (Update)\r\nJangan pernah menunda tombol \"Update\" pada HP atau Laptop. Pembaruan sistem operasi biasanya membawa \"tambalan\" (patch) untuk menutup celah keamanan yang baru ditemukan. Perangkat yang jarang di-update adalah sasaran utama virus dan ransomware.\r\n\r\n4. Waspadai \"Tamu Tak Diundang\" lewat Link\r\nHati-hati dengan pesan di WhatsApp atau email yang memberikan iming-iming hadiah, diskon besar, atau ancaman akun diblokir. Jangan klik link sembarangan, pastikan pengirimnya resmi. Ingat, bank atau layanan resmi tidak akan pernah meminta data pribadi atau kode OTP melalui pesan singkat.\r\n\r\n5. Pisahkan Jaringan untuk Tamu\r\nJika router Anda mendukung fitur Guest Network, aktifkanlah. Berikan akses Wi-Fi khusus tamu ini kepada orang yang berkunjung ke rumah. Hal ini bertujuan agar perangkat orang lain yang mungkin sudah terinfeksi virus tidak menulari perangkat utama di dalam rumah Anda yang berisi data sensitif.\r\n\r\nMenjaga keamanan siber bukan tentang ketakutan, melainkan tentang membangun kebiasaan yang baik. Dengan langkah-langkah kecil di atas, Anda telah membangun benteng yang cukup kuat untuk melindungi privasi dan aset digital keluarga Anda.\r\n\r\n#CyberSecurity #KeamananDigital #TipsTeknologi #InternetSehat #PrivasiData #CyberHygiene #LiterasiDigital #KeluargaCerdas', '20261214024253.jpeg', '2026-12-14 02:42:53', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `tanggal` datetime NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$10$LqhJHaawvqcSNJtPt0sJFe3XO//HM7otqD8xtGFoPJhSKykk6wBMW', '2026-12-07 03:54:52');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `article`
--
ALTER TABLE `article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
