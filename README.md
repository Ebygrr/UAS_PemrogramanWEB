# Portal Artikel (UAS Pemrograman Web)

PHP 8.1+ (OOP, modular, routing .htaccess), MySQL, Tailwind CSS.

## Cara menjalankan (XAMPP)
1. Salin folder `uas-web` ke `htdocs`.
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, menu Import, pilih `database/uas_web.sql`.
4. Sesuaikan `config.php` bila perlu.
5. Buka `http://localhost/uas-web/`.

## Akun
| Role  | Username | Password | Hak akses |
|-------|----------|----------|-----------|
| admin | admin    | admin123 | CRUD, cari, pagination |
| user  | user     | user123  | lihat, cari, pagination |

## Struktur
- `index.php` : front controller dan routing
- `class/` : Database, Artikel, Form, helpers
- `module/` : auth dan artikel
- `template/` : header dan footer
- `database/` : skema dan data contoh
