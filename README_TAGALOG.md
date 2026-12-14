# Bremb — Laravel project with payment methods

Kasama sa project ang kasalukuyang Laravel pages at checkout payment options: **Cash on Delivery (COD), GCash, at Bank Transfer**. Ang GCash at Bank Transfer ay manual payment/proof verification; hindi ito live payment gateway at hindi ito kusang naniningil. May product comments/rating form sa product page.

## Setup sa Windows + XAMPP

1. I-extract ang `bremb` folder sa `C:\xampp\htdocs\bremb`.
2. Buksan ang XAMPP at i-start ang **Apache** at **MySQL**.
3. Sa phpMyAdmin (`http://localhost/phpmyadmin`), gumawa ng database na `bremb` (o palitan ang `DB_DATABASE` sa `.env` kung ibang pangalan ang gagamitin).
4. Sa VS Code terminal, pumunta sa project folder: `cd C:\xampp\htdocs\bremb`.
5. Kopyahin ang `.env.example` bilang `.env` (PowerShell: `Copy-Item .env.example .env`).
6. I-generate ang application key: `php artisan key:generate`.
7. I-install ang dependencies kung kinakailangan: `composer install`.
8. I-run ang migrations: `php artisan migrate`.
9. I-link ang uploaded files: `php artisan storage:link`.
10. I-clear ang cache: `php artisan optimize:clear`.
11. Patakbuhin ang app gamit ang `php artisan serve`, pagkatapos buksan ang URL na ipinakita sa terminal.

## Database settings

Ang `.env.example` ay naka-set sa MySQL na karaniwang default ng XAMPP (`root` na walang password). Kung may password ang MySQL mo, ilagay ito sa `DB_PASSWORD` sa `.env`. Huwag i-upload o i-share ang aktuwal mong `.env`.

## Payment methods

- **COD** — bayad sa pagdating/pagtanggap ng order.
- **GCash / Bank Transfer** — sundin ang instructions na nasa app at mag-upload ng payment proof kung hinihingi; admin ang magve-verify.
- Walang live gateway integration sa pack na ito. Huwag ilagay sa app ang PIN, OTP, online banking password, o card security details.

## Mahalagang paalala

I-backup muna ang database bago mag-migrate kung ikokonekta mo ito sa existing database. Ang `php artisan migrate` ay gagawa ng mga table na inilalarawan ng migrations ng project na ito.
