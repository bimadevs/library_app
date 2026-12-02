# Deploy Perpustakaan SMK Mudita

Panduan ini untuk pemasangan baru di VPS Linux AMD64 dengan domain HTTPS. GitHub Actions membangun image dan menerbitkannya di GitHub Container Registry. Server menjalankan aplikasi dan MySQL lewat Docker Compose.

## 1. Siapkan server dan domain

- Gunakan VPS AMD64 dengan 2 GB RAM sebagai titik awal. Sediakan ruang untuk image, data MySQL, unggahan, dan cadangan.
- Pasang Docker Engine dan plugin Docker Compose. Dari terminal server, pastikan `docker version` menampilkan bagian Server dan `docker compose version` menampilkan versi. [Panduan resmi Docker](https://docs.docker.com/engine/install/)
- Pastikan `git` dan `openssl` tersedia. Arahkan DNS domain perpustakaan ke IP server. Reverse proxy di server akan menangani HTTPS dan menerima koneksi dari port 80 serta 443.

Port host 21754 hanya terikat ke localhost server. MySQL terhubung ke aplikasi melalui jaringan internal Compose.

## 2. Ambil konfigurasi dan buat rahasia

Jalankan perintah berikut dari terminal server.

```bash
git clone --branch release/docker https://github.com/bimadevs/library_app.git
cd library_app
```

Ganti `https://perpustakaan.example.com` dengan domain Anda pada blok berikut, lalu jalankan seluruh blok sekali. Ia membuat file `.env.production` dengan izin baca dan tulis untuk pemilik serta mencegah file yang sudah ada tertimpa.

```bash
(
  umask 077
  set -C
  cat > .env.production <<EOF_ENV
APP_URL=https://perpustakaan.example.com
APP_PORT=21754
APP_IMAGE=ghcr.io/bimadevs/library_app:release
APP_KEY=base64:$(openssl rand -base64 32)
DB_PASSWORD=$(openssl rand -hex 24)
DB_ROOT_PASSWORD=$(openssl rand -hex 24)
EOF_ENV
)
```

Simpan salinan `.env.production` di tempat yang aksesnya dibatasi. Pertahankan `APP_KEY` dan kedua kata sandi MySQL pada pembaruan rutin. Compose memakai kredensial MySQL saat menginisialisasi volume kosong.

## 3. Tarik image dan jalankan aplikasi

Sebelum instalasi pertama, periksa apakah port 21754 sudah digunakan di server.

```bash
ss -H -ltn 'sport = :21754'
```

Jika muncul baris hasil, pilih port kosong dan ubah `APP_PORT` di `.env.production`. Untuk instalasi lama yang ingin pindah ke port baru, ubah `APP_PORT` menjadi 21754 setelah memeriksa ketersediaannya, lalu jalankan langkah berikut dan sesuaikan alamat upstream reverse proxy.

```bash
docker compose --env-file .env.production pull
docker compose --env-file .env.production up -d --wait --wait-timeout 300
docker compose --env-file .env.production ps
```

Pengunduhan pertama dapat memakan beberapa menit. MySQL menginisialisasi database, lalu kontainer aplikasi menjalankan migrasi. Kedua layanan akan berstatus `healthy` saat siap.

Buat akun petugas pertama. Terminal meminta nama, alamat email, dan kata sandi minimal 6 karakter sebanyak dua kali. Karakter kata sandi disembunyikan saat diketik.

```bash
docker compose --env-file .env.production exec app php artisan library:create-staff
```

Ulangi perintah tersebut untuk petugas berikutnya. Semua akun petugas memiliki akses aplikasi yang sama.

## 4. Sambungkan HTTPS

Arahkan reverse proxy yang berjalan langsung di host ke `http://127.0.0.1:21754`. Gunakan nilai `APP_PORT` sebagai port upstream jika Anda memilih port lain.

### Caddy

Tambahkan blok ini ke konfigurasi Caddy, ganti domainnya, lalu muat ulang layanan.

```caddyfile
perpustakaan.example.com {
    reverse_proxy 127.0.0.1:21754
}
```

```bash
sudo caddy validate --config /etc/caddy/Caddyfile
sudo systemctl reload caddy
```

Caddy mengurus sertifikat saat DNS dan port publik sudah siap. [Panduan HTTPS Caddy](https://caddyserver.com/docs/automatic-https)

### Nginx

Di dalam blok `server` HTTPS domain yang sudah memiliki sertifikat, tambahkan konfigurasi berikut. Jalankan `sudo nginx -t` lalu `sudo systemctl reload nginx`.

```nginx
client_max_body_size 64m;

location / {
    proxy_pass http://127.0.0.1:21754;
    proxy_set_header Host $host;
    proxy_set_header X-Forwarded-Proto $scheme;
    proxy_set_header X-Forwarded-For $remote_addr;
    proxy_read_timeout 300s;
}
```

Gunakan satu reverse proxy untuk domain yang sama. Proxy meneruskan protokol dan alamat klien agar Laravel membuat URL HTTPS dan membatasi percobaan masuk berdasarkan alamat klien. Jika proxy juga berjalan sebagai kontainer, contoh upstream localhost di atas berlaku untuk proxy dengan akses ke jaringan host.

Buka `https://domain-anda/login` dan masuk dengan akun petugas. Endpoint `/up` dapat dipakai untuk pemantauan HTTP.

## 5. Perbarui aplikasi

Setiap build berhasil menerbitkan tag `sha-<SHA commit>`. Push ke `release/docker` juga memperbarui `:release`. Push ke `main` memperbarui `:latest`. Untuk deployment yang mudah dilacak, salin tag SHA dari ringkasan GitHub Actions dan isi `APP_IMAGE` di `.env.production` dengan tag tersebut.

Cadangkan data terlebih dahulu. Jalankan perintah berikut dari folder aplikasi di server setelah memilih image.

```bash
docker compose --env-file .env.production pull
docker compose --env-file .env.production up -d --wait --wait-timeout 300
docker compose --env-file .env.production ps
```

Compose memakai volume yang sama untuk data dan unggahan. Simpan tag SHA versi sebelumnya. Jika pembaruan bermasalah, Anda dapat menukar kembali tag tersebut dan mengulang perintah pembaruan selama skema database kompatibel. Jika migrasi mengubah skema secara tidak kompatibel, pulihkan cadangan database yang sesuai dengan versi sebelumnya.

## 6. Cadangkan database, unggahan, dan konfigurasi

Jalankan dari folder aplikasi. Gunakan folder baru untuk tiap cadangan.

```bash
umask 077
backup_dir="cadangan-$(date +%F-%H%M%S)"
mkdir -m 700 "$backup_dir"

docker compose --env-file .env.production exec -T mysql sh -c \
  'MYSQL_PWD="$MYSQL_PASSWORD" mysqldump --single-transaction --no-tablespaces -u "$MYSQL_USER" "$MYSQL_DATABASE"' \
  > "$backup_dir/database.sql"

docker compose --env-file .env.production exec -T app \
  tar -czf - -C /app/storage/app . > "$backup_dir/unggahan.tar.gz"

cp .env.production "$backup_dir/env.production"
ls -lh "$backup_dir"
```

Periksa bahwa perintah berhasil dan file berisi data. Simpan salinan di lokasi lain yang aksesnya dibatasi. Perintah `docker compose down --volumes` menghapus volume data.

### Uji pemulihan di proyek terpisah

Ganti nama folder cadangan pada baris pertama. Gunakan versi image yang sesuai dengan cadangan. Pilih port lokal kosong untuk proyek pemulihan melalui `APP_PORT` di `.env.restore`, misalnya 18081.

```bash
backup_dir=cadangan-YYYY-MM-DD-HHMMSS
cp -i "$backup_dir/env.production" .env.restore
chmod 600 .env.restore
nano .env.restore
```

Jalankan langkah berikut dengan nama proyek `mudita-restore` agar Compose membuat volume terpisah.

```bash
docker compose -p mudita-restore --env-file .env.restore up -d --wait --wait-timeout 300 mysql

docker compose -p mudita-restore --env-file .env.restore exec -T mysql sh -c \
  'MYSQL_PWD="$MYSQL_PASSWORD" mysql -u "$MYSQL_USER" "$MYSQL_DATABASE"' \
  < "$backup_dir/database.sql"

docker compose -p mudita-restore --env-file .env.restore run --rm --no-deps -T \
  --entrypoint tar app -xzf - -C /app/storage/app < "$backup_dir/unggahan.tar.gz"

docker compose -p mudita-restore --env-file .env.restore up -d --wait --wait-timeout 300
```

Uji kesehatan, login, data, dan unggahan lewat domain HTTPS yang diarahkan ke port pemulihan sebelum mengalihkan lalu lintas produksi.

## 7. Periksa kendala

| Gejala | Pemeriksaan |
| --- | --- |
| Proxy menampilkan 502 | Cocokkan port upstream dengan `APP_PORT`. Jalankan `curl -f http://127.0.0.1:21754/up` dari server. |
| MySQL sempat `unhealthy` saat instalasi pertama | Pantau log MySQL. Jika MySQL sudah siap menerima koneksi di port 3306 dan statusnya `healthy`, jalankan kembali perintah `up` dari langkah 3 untuk memulai aplikasi. |
| Aplikasi gagal start | Baca log `app` dan `mysql`. Periksa `APP_KEY`, kredensial MySQL, dan ruang disk. |
| Halaman masuk berulang atau aset terbuka lewat HTTP | Pastikan `APP_URL` diawali `https://` dan proxy meneruskan `Host` serta `X-Forwarded-Proto`. |
| `docker compose pull` gagal dengan `unauthorized` | Periksa nama dan tag image di GitHub Packages. Paket yang baru diterbitkan perlu diatur ke visibilitas publik untuk pull anonim. |

```bash
docker compose --env-file .env.production logs --tail=100 app mysql
docker compose --env-file .env.production ps
```

Pengiriman email reset memerlukan SMTP. Jika dibutuhkan, tambahkan `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, serta `MAIL_SCHEME` sesuai penyedia di `.env.production`, lalu jalankan kembali Compose.

## Build dan publikasi

Workflow `Build dan publikasi image Docker` menjalankan build Linux AMD64, menguji instalasi bersih dengan MySQL, lalu menerbitkan image ke GHCR. Setelah workflow ada di default branch, build juga dapat dipilih lewat tab Actions dengan `Run workflow`. [GitHub Actions](https://github.com/bimadevs/library_app/actions)
