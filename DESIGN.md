---
name: Perpustakaan SMK Mudita Singkawang
description: Identitas visual untuk ruang petugas, akses akun, dan buku tamu perpustakaan sekolah.
colors:
  pine: '#142e25'
  pine-raised: '#244538'
  pine-text: '#c7d8cd'
  primary: '#245e49'
  primary-hover: '#1a4737'
  primary-soft: '#eef6f0'
  focus: '#297558'
  gold: '#f4d379'
  gold-hover: '#ffe4a4'
  gold-ink: '#1c3326'
  canvas: '#f4f6f2'
  surface: '#ffffff'
  ink: '#172a22'
  muted: '#52665b'
  line: '#dde5dd'
  field-line: '#7e8f83'
  error: '#e11d48'
  error-ink: '#be123c'
  warning-ink: '#b45309'
  success-ink: '#047857'
  info-ink: '#1d4ed8'
typography:
  display:
    fontFamily: 'Onest, ui-sans-serif, system-ui, sans-serif'
    fontSize: 'clamp(1.85rem, 1.35rem + 1.7vw, 2.75rem)'
    fontWeight: 730
    lineHeight: 1.1
    letterSpacing: '-0.035em'
  headline:
    fontFamily: 'Onest, ui-sans-serif, system-ui, sans-serif'
    fontSize: 'clamp(1.6rem, 1.15rem + 1.2vw, 2.3rem)'
    fontWeight: 750
    lineHeight: 1.15
    letterSpacing: '-0.035em'
  title:
    fontFamily: 'Onest, ui-sans-serif, system-ui, sans-serif'
    fontSize: '1.04rem'
    fontWeight: 730
    lineHeight: 1.3
    letterSpacing: '-0.015em'
  body:
    fontFamily: 'Onest, ui-sans-serif, system-ui, sans-serif'
    fontSize: '0.875rem'
    fontWeight: 400
    lineHeight: 1.25rem
  label:
    fontFamily: 'Onest, ui-sans-serif, system-ui, sans-serif'
    fontSize: '0.75rem'
    fontWeight: 600
    lineHeight: 1rem
    letterSpacing: '0.05em'
  button:
    fontFamily: 'Onest, ui-sans-serif, system-ui, sans-serif'
    fontSize: '0.875rem'
    fontWeight: 600
    lineHeight: 1.25rem
rounded:
  control: '8px'
  table: '12px'
  panel: '16px'
  pill: '9999px'
spacing:
  icon-gap: '8px'
  panel-gap: '14px'
  compact-panel: '16px'
  panel: '24px'
  touch: '44px'
components:
  button-primary:
    backgroundColor: '{colors.primary}'
    textColor: '{colors.surface}'
    typography: '{typography.button}'
    rounded: '{rounded.control}'
    padding: '8px 16px'
  button-primary-hover:
    backgroundColor: '{colors.primary-hover}'
  button-secondary:
    backgroundColor: '{colors.surface}'
    typography: '{typography.button}'
    rounded: '{rounded.control}'
    padding: '8px 16px'
  button-gold:
    backgroundColor: '{colors.gold}'
    textColor: '{colors.gold-ink}'
    typography: '{typography.button}'
    rounded: '{rounded.control}'
    padding: '8px 16px'
  button-gold-hover:
    backgroundColor: '{colors.gold-hover}'
  button-on-dark:
    backgroundColor: '{colors.pine}'
    textColor: '{colors.surface}'
    typography: '{typography.button}'
    rounded: '{rounded.control}'
    padding: '8px 16px'
  input:
    backgroundColor: '{colors.surface}'
    textColor: '{colors.ink}'
    rounded: '{rounded.control}'
    padding: '10px 12px'
  navigation:
    backgroundColor: '{colors.pine}'
    textColor: '{colors.pine-text}'
  navigation-active:
    backgroundColor: '{colors.pine-raised}'
    textColor: '{colors.surface}'
    rounded: '{rounded.control}'
    padding: '7px 11px'
  badge-primary:
    backgroundColor: '{colors.primary-soft}'
    textColor: '{colors.primary}'
    rounded: '{rounded.pill}'
    padding: '2px 10px'
  card:
    backgroundColor: '{colors.surface}'
    textColor: '{colors.ink}'
    rounded: '{rounded.panel}'
    padding: '{spacing.compact-panel}'
---

# Perpustakaan SMK Mudita Singkawang

## Overview

**Creative North Star** — “Meja layanan perpustakaan”

Ruang kerja petugas mengambil warna dari logo sekolah dan bahan yang akrab di perpustakaan. Hijau tua membingkai ruang kerja, panel putih memudahkan petugas membaca data, dan kuning sampul buku menandai tindakan yang perlu segera terlihat.

Komponen cukup rapat untuk pekerjaan berulang. Judul, label, dan ikon garis membantu petugas berpindah antara pencatatan transaksi dan pemantauan koleksi. Ilustrasi terbit pada area pengenal yang punya ruang untuk gambar dan teks, seperti panel layanan dan halaman akun.

- Navigasi hijau tua dengan ikon garis dan aksen kuning pada halaman aktif.
- Panel data putih dengan garis pemisah tipis.
- Label tindakan dalam Bahasa Indonesia dan fokus yang terlihat saat memakai papan ketik.

## Colors

Hijau hutan mengikat identitas sekolah dengan ruang kerja. Kuning hangat menjadi aksen pada aksi utama di panel gelap dan ikon navigasi aktif.

### Primary

- **Hijau hutan** (`pine`, `pine-raised`) membingkai sidebar dan bilah buku tamu. Warna yang lebih terang menandai tautan aktif dan keadaan saat penunjuk berada di atas tautan.
- **Hijau tindakan** (`primary`, `primary-hover`) mengisi tombol utama pada permukaan terang dan memberi warna pada tautan laporan. Hijau lembut (`primary-soft`) menjadi latar ikon statistik dan lencana ringkasan.

### Secondary

- **Kuning sampul** (`gold`) menonjolkan tombol «Catat peminjaman» pada panel layanan. Warna ini juga menandai fokus pada permukaan gelap.

### Neutral

- **Kertas hijau lembut** (`canvas`) menjadi latar ruang kerja. Putih (`surface`) menandai bidang baca, tabel, dan formulir.
- **Tinta hijau tua** (`ink`) dipakai untuk judul dan nilai. Tinta redup (`muted`) dipakai untuk label statistik dan penjelasan. Teks navigasi (`pine-text`) dibaca di atas hijau hutan.
- **Garis panel** (`line`) membatasi kelompok informasi. **Garis bidang** (`field-line`) memberi tepi yang lebih tegas pada masukan formulir.

Warna mawar, ambar, zamrud, dan biru menunjukkan galat atau bahaya, peringatan, keberhasilan, dan informasi. Status tampil bersama teks yang menyebutkan artinya.

## Typography

Onest dipakai dari judul sampai isi formulir. Font variabel disajikan dari [`public/fonts/onest-latin.woff2`](public/fonts/onest-latin.woff2) dengan bobot 400–800 dan lisensi [SIL Open Font License](public/fonts/OFL-Onest.txt).

- **Display** menggunakan bobot 730 untuk judul panel layanan dan layar pemindaian. Judul panel visual halaman akun tumbuh hingga 5,3 rem pada layar lebar.
- **Headline** menggunakan bobot 750 dan rentang 1,6–2,3 rem untuk judul halaman ruang kerja.
- **Title** menggunakan bobot 730 dan ukuran 1,04 rem untuk judul panel dashboard.
- **Body** menggunakan ukuran 0,875 rem pada tabel dan teks pendukung. Angka statistik memakai digit tabular agar nilai mudah dibandingkan.
- **Label** pada kepala tabel menggunakan kapital, bobot 600, dan spasi huruf 0,05 em. Label formulir, tautan navigasi, dan tombol menggunakan kapitalisasi kalimat.

## Layout

- **Ruang petugas** memakai sidebar tetap mulai 1024 px. Lebarnya 248 px dalam keadaan terbuka dan 76 px saat diringkas. Di bawah 1024 px tombol di bilah atas membuka sidebar di atas latar redup. Bilah atas tetap di bagian atas saat halaman digulir.
- **Konten** dibatasi hingga 1600 px dengan jarak horizontal 16–38 px. Panel memakai jarak dalam 16 px, naik menjadi 24 px mulai 640 px. Tabel lebar dapat digulir di dalam wadahnya.
- **Dashboard** meletakkan Peminjaman dan Pengembalian di panel layanan, kemudian statistik, tren, dan daftar tindak lanjut. Di bawah 640 px kedua aksi ditumpuk. Statistik tersusun dalam dua kolom, lalu empat mulai 768 px. Tren dan tindak lanjut tampil berdampingan mulai 1170 px.
- **Halaman masuk** memakai satu panel putih di atas latar hijau hutan. Ilustrasi buku berada di bawah formulir pada layar sempit dan berdampingan mulai 800 px. Formulir memuat alamat email, kata sandi, pilihan «Ingat saya», dan tombol «Masuk».
- **Halaman akun lainnya** memakai satu kolom pada layar sempit. Panel buku dan formulir tampil berdampingan mulai 768 px dengan lebar formulir maksimal 405 px.
- **Buku tamu** menampilkan formulir pemindaian terlebih dahulu. Formulir dan daftar kunjungan tersusun berdampingan mulai 768 px dalam kontainer dengan lebar maksimal 1180 px.

## Elevation & Depth

Panel data rata dengan garis batas tipis. Perbedaan latar antara kanvas, permukaan putih, dan sidebar memberi kedalaman pada tata letak. Latar redup menandai keadaan saat sidebar seluler atau dialog pencarian siswa terbuka. Bayangan tipis muncul pada beberapa tombol status.

Ilustrasi panel layanan memakai gradasi hijau tua supaya judul dan label tetap terbaca. Gerakan masuk pada panel layanan dan panel visual akun berlangsung 320 ms dengan perpindahan 5 px. Aturan `prefers-reduced-motion` mempersingkat animasi dan transisi bila pengguna memilih gerakan minimal.

## Shapes

Sudut 8 px dipakai pada tombol, masukan, dan tautan navigasi. Wadah tabel memakai 12 px; panel dan kelompok statistik memakai 16 px. Lencana berbentuk pil, sedangkan avatar petugas berbentuk lingkaran. Ikon garis umumnya berukuran 16–20 px dan mendampingi label tindakan.

## Components

### Buttons

Tombol utama pada latar terang memakai hijau tindakan. Tombol sekunder memakai permukaan putih dengan garis batas. Pada panel layanan, «Catat peminjaman» memakai kuning dan «Catat pengembalian» memakai hijau tua dengan garis terang. Tinggi minimum tombol 44 px. Fokus memakai garis luar 2 px dengan jarak 3 px dari tepi, berwarna hijau pada permukaan terang dan kuning pada permukaan gelap.

### Inputs & status

Label diletakkan di atas bidang 44 px dengan sudut 8 px. Saat fokus, garis bidang berubah hijau. Teks galat muncul di dekat masukan. Lencana pil dipakai untuk angka ringkasan, tahun, atau keterangan status yang singkat. Pemindaian pada buku tamu menggunakan bidang 53 px dengan digit tabular.

### Cards & navigation

Panel putih menampung data, grafik, dan formulir. Statistik dashboard dikelompokkan dalam satu panel dengan garis antarsel. Grafik tren disertai rincian «Jumlah per bulan» dalam bentuk teks. Tautan aktif di navigasi memakai latar hijau yang lebih terang, teks putih, dan ikon kuning. Tautan Peminjaman dan Pengembalian tersedia di kelompok «Meja layanan».

### Identitas & ilustrasi

- [`public/logo.png`](public/logo.png) adalah logo resmi yang disediakan sekolah. Versi WebP transparan [`public/images/mudita-mark.webp`](public/images/mudita-mark.webp) berukuran 192 × 192 dan menjadi logo bawaan saat tidak ada logo khusus dari pengaturan.
- [`public/images/mudita-books.webp`](public/images/mudita-books.webp) adalah ilustrasi susunan buku yang dibuat dengan OpenAI ImageGen, diekspor ke WebP 1360 × 907. Panel layanan dan halaman akun menggunakan potongan gambar dari berkas yang sama.

## Do's and Don'ts

- Utamakan akses ke Peminjaman dan Pengembalian sebelum data pemantauan pada dashboard.
- Gunakan label tindakan dalam Bahasa Indonesia dan pertahankan fokus papan ketik yang terlihat.
- Gunakan teks bersama warna untuk menyatakan status.
- Gunakan logo dari pengaturan sekolah bila tersedia dan pertahankan proporsinya.
