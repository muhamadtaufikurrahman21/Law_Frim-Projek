-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 05, 2026 at 04:58 PM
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
-- Database: `db_lawfirm`
--

-- --------------------------------------------------------

--
-- Table structure for table `kasus`
--

CREATE TABLE `kasus` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nomor_kasus` varchar(50) NOT NULL,
  `nama_klien` varchar(100) NOT NULL,
  `jenis_kasus` varchar(50) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `status` varchar(50) NOT NULL,
  `pengacara` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kasus`
--

INSERT INTO `kasus` (`id`, `id_user`, `nomor_kasus`, `nama_klien`, `jenis_kasus`, `deskripsi`, `tanggal_masuk`, `status`, `pengacara`, `created_at`) VALUES
(1, 0, 'KS-2025-001', 'PT. Maju Bersama', 'Bisnis', 'Sengketa kontrak perjanjian kerjasama antara dua perusahaan terkait proyek konstruksi senilai 5 miliar rupiah. Pihak pertama mengklaim keterlambatan pengerjaan melebihi batas toleransi yang disepakati dalam perjanjian.', '2025-01-10', 'Aktif', 'Budi Santoso, S.H.', '2025-01-10 01:30:00'),
(2, 0, 'KS-2025-003', 'CV. Karya Nusantara', 'Ketenagakerjaan', 'Perselisihan hubungan industrial antara perusahaan dan 12 karyawan terkait pemutusan hubungan kerja sepihak tanpa pesangon yang layak sesuai Undang-Undang Ketenagakerjaan No. 13 Tahun 2003.', '2025-02-03', 'Aktif', 'Budi Santoso, S.H.', '2025-02-03 02:00:00'),
(3, 0, 'KS-2025-008', 'PT. Nusa Indah Properti', 'Bisnis', 'Gugatan wanprestasi atas perjanjian jual beli tanah kavling seluas 2 hektar di kawasan Bekasi Timur. Pembeli mengklaim penjual tidak memenuhi kewajibannya menyerahkan sertifikat tanah tepat waktu.', '2025-03-15', 'Aktif', 'Budi Santoso, S.H.', '2025-03-15 03:00:00'),
(4, 0, 'KS-2025-012', 'Bambang Sutrisno', 'Perdata', 'Gugatan kepemilikan tanah warisan seluas 800m2 di kawasan Depok yang dipersengketakan oleh tiga ahli waris. Terdapat indikasi pemalsuan dokumen akta waris oleh salah satu pihak.', '2025-04-01', 'Ditangguhkan', 'Budi Santoso, S.H.', '2025-04-01 01:00:00'),
(5, 0, 'KS-2025-019', 'Yayasan Peduli Anak', 'Perdata', 'Sengketa kepemilikan aset yayasan berupa gedung senilai 3 miliar rupiah yang diklaim oleh mantan pengurus sebagai milik pribadi. Proses mediasi telah gagal dan kini dilanjutkan ke jalur litigasi.', '2025-06-10', 'Selesai', 'Budi Santoso, S.H.', '2025-06-10 04:00:00'),
(6, 0, 'KS-2026-002', 'PT. Garuda Logistik', 'Bisnis', 'Perselisihan terkait pemutusan kontrak distribusi logistik secara sepihak oleh klien korporat besar. Nilai kontrak yang dipermasalahkan mencapai 1,8 miliar rupiah per tahun.', '2026-01-20', 'Aktif', 'Budi Santoso, S.H.', '2026-01-20 02:30:00'),
(7, 0, 'KS-2026-007', 'Koperasi Mandiri Sejahtera', 'Ketenagakerjaan', 'Gugatan mantan direktur koperasi atas tuduhan pencemaran nama baik dan PHK tidak sah setelah terungkapnya dugaan korupsi internal. Melibatkan lebih dari 200 anggota koperasi.', '2026-02-14', 'Aktif', 'Budi Santoso, S.H.', '2026-02-14 03:00:00'),
(8, 0, 'KS-2025-002', 'Ahmad Fauzi', 'Perdata', 'Gugatan kepemilikan tanah warisan seluas 500m2 di kawasan Jakarta Selatan yang dipersengketakan oleh ahli waris. Tanah tersebut saat ini dikuasai oleh pihak ketiga yang mengklaim membeli dari salah satu ahli waris.', '2025-01-15', 'Aktif', 'Siti Rahma, S.H., M.H.', '2025-01-15 02:00:00'),
(9, 0, 'KS-2025-005', 'Riko Pratama', 'Pidana', 'Pendampingan hukum terdakwa kasus penggelapan dana koperasi dengan nilai kerugian 200 juta rupiah. Terdakwa adalah mantan bendahara yang diduga memanipulasi laporan keuangan selama dua tahun berturut-turut.', '2025-03-01', 'Aktif', 'Siti Rahma, S.H., M.H.', '2025-03-01 01:00:00'),
(10, 0, 'KS-2025-009', 'Melinda Hartono', 'Keluarga', 'Permohonan penetapan hak asuh anak pasca perceraian. Ibu kandung mengajukan gugatan balik setelah putusan awal memberikan hak asuh kepada ayah. Melibatkan dua anak usia 7 dan 9 tahun.', '2025-03-20', 'Selesai', 'Siti Rahma, S.H., M.H.', '2025-03-20 03:00:00'),
(11, 0, 'KS-2025-014', 'Drs. Agus Permana', 'Pidana', 'Pembelaan hukum untuk tersangka kasus dugaan korupsi pengadaan barang dan jasa di instansi pemerintah daerah senilai 4,5 miliar rupiah. Kasus tengah dalam tahap penyidikan Kejaksaan Negeri.', '2025-05-07', 'Aktif', 'Siti Rahma, S.H., M.H.', '2025-05-07 01:30:00'),
(12, 0, 'KS-2025-020', 'PT. Cipta Teknologi', 'Bisnis', 'Sengketa hak kekayaan intelektual terkait dugaan pembajakan software akuntansi. Penggugat mengklaim kerugian senilai 800 juta rupiah akibat penggunaan tanpa lisensi selama tiga tahun.', '2025-06-25', 'Ditangguhkan', 'Siti Rahma, S.H., M.H.', '2025-06-25 04:00:00'),
(13, 0, 'KS-2026-003', 'Irwan Setiawan', 'Pidana', 'Pendampingan hukum terdakwa kasus penipuan investasi bodong dengan modus arisan online. Jumlah korban mencapai 45 orang dengan total kerugian 1,2 miliar rupiah.', '2026-01-28', 'Aktif', 'Siti Rahma, S.H., M.H.', '2026-01-28 02:00:00'),
(14, 0, 'KS-2025-004', 'Dewi Lestari', 'Keluarga', 'Proses perceraian disertai gugatan hak asuh anak dan pembagian harta gono-gini. Aset yang dipersengketakan meliputi tiga bidang tanah, satu unit apartemen, dan beberapa kendaraan bermotor.', '2025-02-20', 'Selesai', 'Rina Marlina, S.H.', '2025-02-20 02:00:00'),
(15, 0, 'KS-2025-007', 'Heru Prabowo', 'Keluarga', 'Gugatan cerai talak dari suami dengan alasan perselisihan terus-menerus. Istri menuntut nafkah iddah, mut\'ah, dan nafkah anak sebesar 15 juta rupiah per bulan.', '2025-03-10', 'Selesai', 'Rina Marlina, S.H.', '2025-03-10 03:00:00'),
(16, 0, 'KS-2025-011', 'Nurul Hidayah', 'Keluarga', 'Permohonan dispensasi nikah untuk anak di bawah umur disertai kasus kekerasan dalam rumah tangga (KDRT) yang dilaporkan oleh pemohon. Diperlukan pendampingan psikologis.', '2025-04-15', 'Selesai', 'Rina Marlina, S.H.', '2025-04-15 01:00:00'),
(17, 0, 'KS-2025-016', 'Pasangan Santoso-Wulandari', 'Keluarga', 'Gugatan cerai dengan sengketa pembagian harta bersama berupa bisnis restoran waralaba senilai 2,3 miliar rupiah. Kedua pihak mengklaim kontribusi modal yang berbeda.', '2025-05-20', 'Aktif', 'Rina Marlina, S.H.', '2025-05-20 02:30:00'),
(18, 0, 'KS-2025-022', 'Lina Kusumawati', 'Perdata', 'Gugatan perbuatan melawan hukum terhadap tetangga yang membangun pagar di atas lahan milik klien. Sertifikat tanah klien sudah clear namun pihak lawan bersikukuh tidak mengakui batas kepemilikan.', '2025-07-08', 'Aktif', 'Rina Marlina, S.H.', '2025-07-08 03:00:00'),
(19, 0, 'KS-2026-005', 'Keluarga Hermawan', 'Keluarga', 'Sengketa warisan antara lima ahli waris terkait harta peninggalan almarhum pengusaha. Nilai total aset yang dipersengketakan diperkirakan mencapai 15 miliar rupiah termasuk properti dan saham.', '2026-02-03', 'Aktif', 'Rina Marlina, S.H.', '2026-02-03 01:00:00'),
(20, 0, 'KS-2025-006', 'PT. Surya Energi', 'Bisnis', 'Permohonan kepailitan terhadap perusahaan energi terbarukan yang gagal memenuhi kewajiban pembayaran utang kepada tiga kreditur dengan total tagihan 12 miliar rupiah.', '2025-03-05', 'Aktif', 'Hendra Wijaya, S.H.', '2025-03-05 02:00:00'),
(21, 0, 'KS-2025-010', 'Robby Chandra', 'Pidana', 'Pembelaan tersangka kasus pencurian dengan kekerasan (begal). Klien mengklaim tindakan yang dilakukan adalah pembelaan diri dari serangan lebih dulu oleh pihak pelapor.', '2025-04-02', 'Selesai', 'Hendra Wijaya, S.H.', '2025-04-02 03:00:00'),
(22, 0, 'KS-2025-013', 'UD. Sumber Rejeki', 'Ketenagakerjaan', 'Sengketa upah antara pengusaha UMKM dan 5 karyawan yang menuntut pembayaran lembur selama 18 bulan. Total tuntutan mencapai 75 juta rupiah beserta kompensasi lainnya.', '2025-04-28', 'Selesai', 'Hendra Wijaya, S.H.', '2025-04-28 01:30:00'),
(23, 0, 'KS-2025-018', 'Farhan Ramadhan', 'Pidana', 'Pendampingan kasus narkotika golongan I kepemilikan untuk pemakaian sendiri. Klien adalah mahasiswa semester akhir. Pengacara mengajukan rehabilitasi sebagai alternatif hukuman penjara.', '2025-06-01', 'Aktif', 'Hendra Wijaya, S.H.', '2025-06-01 02:00:00'),
(24, 0, 'KS-2025-023', 'PT. Omega Konstruksi', 'Bisnis', 'Sengketa pengadaan proyek jalan tol senilai 50 miliar rupiah. Klien menggugat panitia tender atas dugaan diskriminasi dan penyimpangan prosedur lelang yang merugikan perusahaan.', '2025-07-15', 'Aktif', 'Hendra Wijaya, S.H.', '2025-07-15 03:00:00'),
(25, 0, 'KS-2026-004', 'Komunitas Warga RT 05', 'Perdata', 'Gugatan kolektif warga terhadap pengembang perumahan yang tidak membangun fasilitas umum (fasum) sesuai janji dalam brosur dan perjanjian PPJB. Melibatkan 120 keluarga sebagai penggugat.', '2026-02-01', 'Aktif', 'Hendra Wijaya, S.H.', '2026-02-01 02:00:00'),
(26, 0, 'KS-2025-015', 'PT. Bumi Artha Tbk.', 'Bisnis', 'Pendampingan proses due diligence dan negosiasi akuisisi saham mayoritas perusahaan FMCG senilai 80 miliar rupiah. Terdapat sengketa penilaian aset antara pembeli dan penjual.', '2025-05-12', 'Selesai', 'Dewi Kusuma, S.H., M.Kn.', '2025-05-12 02:00:00'),
(27, 0, 'KS-2025-017', 'Notaris Suharto, S.H.', 'Perdata', 'Gugatan malpraktik terhadap notaris yang diduga membuat akta jual beli tanah palsu sehingga merugikan klien sebesar 4 miliar rupiah. Notaris terancam sanksi pencabutan izin.', '2025-05-25', 'Aktif', 'Dewi Kusuma, S.H., M.Kn.', '2025-05-25 03:00:00'),
(28, 0, 'KS-2025-021', 'Yusuf Hidayat', 'Perdata', 'Sengketa hak atas merek dagang produk makanan ringan yang telah didaftarkan di DJKI. Pihak lawan mendaftarkan merek serupa dan mengklaim kepemilikan lebih awal.', '2025-07-01', 'Ditangguhkan', 'Dewi Kusuma, S.H., M.Kn.', '2025-07-01 01:00:00'),
(29, 0, 'KS-2025-024', 'CV. Bintang Distribusi', 'Ketenagakerjaan', 'Kasus pemutusan hubungan kerja massal (PHK massal) terhadap 30 karyawan akibat efisiensi perusahaan. Karyawan menuntut pesangon 2x PMTK dan menolak skema pensiun dini yang ditawarkan.', '2025-08-10', 'Aktif', 'Dewi Kusuma, S.H., M.Kn.', '2025-08-10 02:00:00'),
(30, 0, 'KS-2026-006', 'Dr. Andriani Putri', 'Perdata', 'Gugatan malpraktik medis terhadap rumah sakit swasta atas tindakan operasi yang mengakibatkan cacat permanen pada klien. Tuntutan ganti rugi materiil dan immateriil senilai 5 miliar rupiah.', '2026-02-10', 'Aktif', 'Dewi Kusuma, S.H., M.Kn.', '2026-02-10 03:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `nama`, `username`, `password`) VALUES
(1, 'Muhamad Taufikurrahman', 'taufik', '12345');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `kasus`
--
ALTER TABLE `kasus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `kasus`
--
ALTER TABLE `kasus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
