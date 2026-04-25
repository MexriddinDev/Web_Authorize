# Laravel Authentication & Authorization Project

Ushbu loyiha Laravel asosida ishlab chiqilgan veb tizim bo‘lib, unda foydalanuvchilarni ro‘yxatdan o‘tkazish, tizimga kirish, rollar va ruxsatlarni boshqarish, middleware/policy orqali avtorizatsiya hamda xavfsiz autentifikatsiya jarayonlari amalga oshiriladi.

## Mundarija

- [Loyiha haqida](#loyiha-haqida)
- [Talablar](#talablar)
- [Loyihani clone qilish](#loyihani-clone-qilish)
- [O‘rnatish tartibi](#ornatish-tartibi)
- [.env faylini sozlash](#env-faylini-sozlash)
- [Ma’lumotlar bazasini sozlash](#malumotlar-bazasini-sozlash)
- [Migratsiya va seederni ishga tushirish](#migratsiya-va-seederni-ishga-tushirish)
- [Frontend fayllarni o‘rnatish](#frontend-fayllarni-ornatish)
- [Loyihani ishga tushirish](#loyihani-ishga-tushirish)
- [Foydali artisan buyruqlar](#foydali-artisan-buyruqlar)
- [GitHub’ga yuklash tartibi](#githubga-yuklash-tartibi)
- [Muammolar va yechimlar](#muammolar-va-yechimlar)

## Loyiha haqida

Loyiha veb ilovalarda autentifikatsiya va avtorizatsiya mexanizmlarini amaliy joriy etishga qaratilgan. Tizimda foydalanuvchi login/parol orqali tizimga kiradi, rollar va ruxsatlar asosida sahifalar hamda amallar boshqariladi.

Asosiy imkoniyatlar:

- Foydalanuvchini ro‘yxatdan o‘tkazish;
- Login va logout qilish;
- Parolni xavfsiz saqlash;
- Rollar bilan ishlash;
- Ruxsatlarni boshqarish;
- Middleware orqali sahifalarni himoyalash;
- Policy orqali resurslarga kirishni nazorat qilish;
- Administrator va oddiy foydalanuvchi huquqlarini ajratish;
- Ma’lumotlar bazasi orqali foydalanuvchi va ruxsatlarni boshqarish.

## Talablar

Loyihani ishga tushirish uchun kompyuterda quyidagilar o‘rnatilgan bo‘lishi kerak:

- PHP 8.1 yoki undan yuqori versiya;
- Composer;
- MySQL yoki MariaDB;
- Node.js va NPM;
- Git;
- Laravel uchun kerakli PHP extensionlar:
    - `openssl`
    - `pdo`
    - `mbstring`
    - `tokenizer`
    - `xml`
    - `ctype`
    - `json`
    - `bcmath`
    - `fileinfo`

Versiyalarni tekshirish:

```bash
php -v
composer -V
node -v
npm -v
git --version
```

## Loyihani clone qilish

Avval terminal yoki Git Bash oynasini oching. Loyihani saqlamoqchi bo‘lgan papkaga kiring:

```bash
cd Desktop
```

GitHub’dagi loyihani clone qiling:

```bash
git clone https://github.com/USERNAME/REPOSITORY_NAME.git
```

Bu yerda:

- `USERNAME` — GitHub foydalanuvchi nomi;
- `REPOSITORY_NAME` — repository nomi.

Masalan:

```bash
git clone https://github.com/asilbek/laravel-auth-project.git
```

Clone qilingan loyiha papkasiga kiring:

```bash
cd laravel-auth-project
```

## O‘rnatish tartibi

Laravel dependency fayllarini Composer orqali o‘rnating:

```bash
composer install
```

Agar Composer bilan bog‘liq xatolik chiqsa, quyidagi buyruqni sinab ko‘rish mumkin:

```bash
composer update
```

## .env faylini sozlash

Laravel loyihasida asosiy sozlamalar `.env` faylida saqlanadi. GitHub’dan clone qilinganda odatda `.env` fayli bo‘lmaydi. Shuning uchun `.env.example` faylidan nusxa oling.

Windows uchun:

```bash
copy .env.example .env
```

Linux yoki macOS uchun:

```bash
cp .env.example .env
```

Keyin Laravel application key yarating:

```bash
php artisan key:generate
```

## Ma’lumotlar bazasini sozlash

MySQL yoki MariaDB’da yangi database yarating.

Masalan, database nomi:

```text
laravel_auth_project
```

`.env` faylini oching va database sozlamalarini kiriting:

```env
APP_NAME="Laravel Auth Project"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_auth_project
DB_USERNAME=root
DB_PASSWORD=
```

Agar MySQL parolingiz bo‘lsa, `DB_PASSWORD` qatoriga yozing:

```env
DB_PASSWORD=your_password
```

## Migratsiya va seederni ishga tushirish

Database jadvallarini yaratish uchun migration buyrug‘ini ishga tushiring:

```bash
php artisan migrate
```

Agar loyihada oldindan tayyorlangan test ma’lumotlar yoki admin user bo‘lsa, seeder ishga tushiriladi:

```bash
php artisan db:seed
```

Migration va seederni birgalikda ishga tushirish:

```bash
php artisan migrate --seed
```

Agar database’ni tozalab, migratsiyalarni boshidan yaratish kerak bo‘lsa:

```bash
php artisan migrate:fresh --seed
```

## Frontend fayllarni o‘rnatish

Agar loyihada Vite, Bootstrap, Tailwind yoki boshqa frontend paketlar ishlatilgan bo‘lsa, Node dependency fayllarni o‘rnating:

```bash
npm install
```

Development rejimida frontend fayllarni ishga tushiring:

```bash
npm run dev
```

Production uchun build qilish:

```bash
npm run build
```

## Loyihani ishga tushirish

Laravel serverni ishga tushiring:

```bash
php artisan serve
```

Brauzerda quyidagi manzilni oching:

```text
http://127.0.0.1:8000
```

Agar frontend ham kerak bo‘lsa, ikkinchi terminal oynasida quyidagi buyruq ishlashi kerak:

```bash
npm run dev
```

Demak, loyiha to‘liq ishlashi uchun odatda ikkita terminal ishlatiladi:

1-terminal:

```bash
php artisan serve
```

2-terminal:

```bash
npm run dev
```

## Foydali artisan buyruqlar

Cache tozalash:

```bash
php artisan cache:clear
```

Config cache tozalash:

```bash
php artisan config:clear
```

Route cache tozalash:

```bash
php artisan route:clear
```

View cache tozalash:

```bash
php artisan view:clear
```

Barcha cache fayllarni tozalash:

```bash
php artisan optimize:clear
```

Migration holatini ko‘rish:

```bash
php artisan migrate:status
```

Route ro‘yxatini ko‘rish:

```bash
php artisan route:list
```

## GitHub’ga yuklash tartibi

Agar loyiha hali GitHub’ga yuklanmagan bo‘lsa, avval loyiha papkasida Git’ni ishga tushiring:

```bash
git init
```

Barcha fayllarni Git staging’ga qo‘shing:

```bash
git add .
```

Commit yarating:

```bash
git commit -m "Initial commit"
```

GitHub’da yangi repository yarating. Keyin terminalda remote repository manzilini ulang:

```bash
git remote add origin https://github.com/USERNAME/REPOSITORY_NAME.git
```

Branch nomini `main` qiling:

```bash
git branch -M main
```

Loyihani GitHub’ga yuboring:

```bash
git push -u origin main
```

Keyingi o‘zgarishlarni yuborish uchun:

```bash
git add .
git commit -m "Update project"
git push
```

## .gitignore haqida

Laravel loyihasida quyidagi fayl va papkalar GitHub’ga yuklanmasligi kerak:

```text
/vendor
/node_modules
/.env
/storage/*.key
/public/storage
```

Odatda Laravel loyihasida `.gitignore` fayli tayyor bo‘ladi. `.env` faylni GitHub’ga yuklamang, chunki unda database paroli va maxfiy kalitlar bo‘lishi mumkin.

GitHub’da faqat `.env.example` fayli bo‘lishi kerak.

## Yangi foydalanuvchi loyihani ishga tushirish uchun qisqa ketma-ketlik

Quyidagi buyruqlar loyiha clone qilingandan keyin ketma-ket bajariladi:

```bash
git clone https://github.com/USERNAME/REPOSITORY_NAME.git
cd REPOSITORY_NAME
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run dev
php artisan serve
```

Linux yoki macOS uchun `.env` nusxalash buyrug‘i:

```bash
cp .env.example .env
```

## Muammolar va yechimlar

### 1. `.env` fayli topilmadi

Agar quyidagiga o‘xshash xatolik chiqsa:

```text
Environment file not found
```

`.env.example` faylidan `.env` yarating:

```bash
copy .env.example .env
```

yoki:

```bash
cp .env.example .env
```

### 2. Application key mavjud emas

Agar quyidagi xatolik chiqsa:

```text
No application encryption key has been specified
```

quyidagi buyruqni bajaring:

```bash
php artisan key:generate
```

### 3. Database connection xatosi

Agar database bilan bog‘liq xatolik chiqsa, `.env` fayldagi quyidagi qatorlarni tekshiring:

```env
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
```

Database nomi MySQL’da yaratilgan bo‘lishi kerak.

### 4. Vendor papkasi yo‘q

Agar quyidagi xatolik chiqsa:

```text
vendor/autoload.php not found
```

Composer dependency fayllarni o‘rnating:

```bash
composer install
```

### 5. Node modules yo‘q

Agar frontend bilan bog‘liq xatolik chiqsa:

```bash
npm install
npm run dev
```

## Muallif

Loyiha muallifi: **Tojiyev Asilbek Eshtemir o‘g‘li**

Yo‘nalish: **Kiberxavfsizlik**

Mavzu: **Veb ilovalarda autentifikatsiya va avtorizatsiya mexanizmlarini amaliy joriy etish**

## Litsenziya

Ushbu loyiha o‘quv va amaliy loyiha ishi sifatida ishlab chiqilgan.
