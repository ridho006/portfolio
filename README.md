# Portfolio (Laravel)

Butuh PHP 8.2+ dan Composer. Database default: SQLite.

## Jalankan lokal
1. `composer create-project laravel/laravel portfolio`
2. Salin semua isi folder `portfolio-overlay` ke folder `portfolio` (timpa file yang sama).
3. Tambahkan di `portfolio/.env`:
       ADMIN_EMAIL=emailkamu@example.com
       ADMIN_PASSWORD=ganti-dengan-password-kuat
4. Di folder `portfolio`:
       php artisan migrate --seed
       php artisan storage:link
       php artisan serve
5. Situs: http://127.0.0.1:8000 — Admin: http://127.0.0.1:8000/login

## Deploy
- Document root arahkan ke folder `public`.
- .env: APP_ENV=production, APP_DEBUG=false, APP_URL=https://domainmu, SESSION_SECURE_COOKIE=true
- `composer install --no-dev -o`, `php artisan migrate --seed --force`, `php artisan storage:link`, `php artisan optimize`
- Pakai HTTPS. Folder `storage` dan `bootstrap/cache` (serta `database` kalau SQLite) harus bisa ditulis.
- Database production menggunakan PostgreSQL Supabase. Isi variabel `DB_*` dari Connection Pooler dan `DB_DIRECT_*` dari Direct Connection.
