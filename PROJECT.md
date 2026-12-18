# tm_guvohnoma — Loyiha hujjati

> Bu fayl loyihaning "xotirasi". Har bir bosqichda bajarilgan ishlar, qabul qilingan
> qarorlar va keyingi qadamlar shu yerga yozib boriladi. Ishni boshqa kompyuterda
> davom ettirishdan oldin shu faylni (va oxiridagi "Davom ett", bo'limini) o'qing.

Oxirgi yangilanish: 2026-12-17

---

## 1. Loyiha haqida

- **Nomi:** tm_guvohnoma (Traktorchi-mashinist guvohnomalari)
- **Maqsad:** Eski "guvohnoma" tiziminin biznes mantiqini yangi, to'g'ri yozilgan tizimda qayta yaratish (guvohnoma berish + PDF blanka chiqarish)
- **Lokal path:** `D:\OSPanel\domains\tm_guvohnoma`
- **Git remote:** `https://github.com/Muhriddin98/tm_guvohnoma.git`, branch `main`
- **Domen:** `tmt-guvohnoma.uz` (AIRNET, ID 11701, 2027-12-18 gacha to'langan, ccTLD.UZ ro'yxatdan o'tkazgan).
  **Holat (2026-12-18):** NS delegatsiya qo'llandi (dns1/dns2.airnet.uz, A 176.96.243.100);
  SSL AutoSSL (Let's Encrypt wildcard) aktiv, muddati 2027-03-18, avtomatik yangilanadi. **Sayt deploy qilindi va ishlayapti (2026-12-18)** — https://tmt-guvohnoma.uz/login ochiladi, QR havola PDF beradi
- **Holati:** Laravel karkas tayyor, birinchi commit GitHub'ga push qilingan (`006a72a`). `.env` va `vendor/` `.gitignore` da (repo'ga kirmaydi)

## 2. Texnologiyalar (versiyalar)

| Qism | Versiya |
|---|---|
| PHP | 8.1.9 (OSPanel) |
| Composer | 2.2.30 |
| Laravel | skeleton 10.3.3, framework 10.50.5 |
| Ma'lumotlar bazasi | MariaDB 10.8.4 (OSPanel), baza nomi `tm_guvohnoma` |
| UI shablon | Tabler 1.8.4 (Bootstrap 5.3, MIT) — statik fayllar `public/assets/tabler/`, login + Bosh sahifa tayyor |
| PDF | barryvdh/laravel-dompdf 3.1 + dompdf 3.1.6 |
| QR | simplesoftwareio/simple-qrcode 4.2 (eski tizimdagidek; paket abandoned deb belgilangan, lekin ishlaydi) |

## 3. Qabul qilingan qarorlar

1. **Eloquent modellar** ishlatiladi. Eski tizimdagiidek hamma joyda `DB::table()` **qilinmaydi** (eski tizim qisqa muddatda, qo'lda yozilgan edi).
2. **Migrationlar to'liq** bo'ladi — barcha jadvallar migration orqali yaratiladi.
3. **To'lov tizimi yo'q** — Payme/invoyislar hozircha bo'lmaydi. Keyinchalik buyurtma bo'lsa, alohida modul sifatida qo'shiladi.
4. **Route'lar to'g'ri** yoziladi. Eski tizimdagi `/public/public/` kabi hostingga moslangan hiyla-nayranglar bo'lmaydi, dashboard `/` da ochiladi.
5. **Alohida `students` jadvali YO'Q.** O'quvchi ma'lumotlari (F.I.O, pinfl va boshqalar) guvohnoma berish formasida qo'lda kiritiladi va guvohnoma yozuvining o'zida saqlanadi.
6. **Auth:** oddiy web login + `auth` middleware, **register yo'q** (xuddi eski tizimdagidek). Login maydoni — **email** (Laravel standart `users` jadvali; eski tizimdagi `username` ishlatilmadi).
7. **UI:** NiceAdmin ishlatilmaydi. **Tabler** tanlandi (Bootstrap 5.3, MIT litsenziya). Node paketlari ishlatilmaydi — Tabler tayyor CSS/JS + ikonka shriftlari `public/assets/tabler/` ga statik nusxalangan (CDN `@tabler/core@1.8.4`,
   `@tabler/icons-webfont@3` dan olingan).
   **Sababi:** domen/xosting hali olinmagan, olinadigan xosting Node modullarini/build vositalarini qo'llamasligi ehtimoli bor
   (buyurtmachining oldingi tajribasi shuni ko'rsatgan). Statik fayllar bilan UI xostingda hech qanday build'siz ishlaydi —
   fayllar `public/` ichida bo'lgani uchun oddiy upload bilan ketadi.
8. **DB konflikti qoidasi:** OSPanel va Laragon bir vaqtda qo'shilgan bo'lsa, faqat bittasining DB serveri ishlatiladi. Ikkalasi ham 3306 ni talab qilgani uchun bazalar aralash ko'rinib qoladi. Bu loyiha OSPanelda bo'lgani uchun ishlayotganda Laragon to'xtatiladi (va aksincha).
9. **Sidebar tuzilishi (3 ta menyu):** Bosh sahifa, Guvohnomalar (mavjudlar ro'yxati), Yangi guvohnoma (berish formasi).
   Sidebar tepasidagi brend: `"TRAKTORCHI-MASHINIST TALABI" MChJ`.
10. **Blankada kirill harflari ishlatilmaydi** — hamma yozuv lotin yozuvida (masalan `MCHJ`, `F.I.Sh`).

## 4. Blanka (PDF) tahlili

Manba PDF: loyiha papkasidagi `QK  қўйиш керак (2).pdf` — 1 sahifa, A4 portrait.

Blank yuqori qismda ikki ustunli ramkada:

**Chap ustun:**
- `O'ZBEKISTON RESPUBLIKASI / TOSHKENT SHAHRI / "TRAKTORCHI-MASHINIST TALABI" MCHJ`
- `GUVOHNOMA № 000`
- `Berildi: [F.I.O] ga` — F.I.O bitta maydon
- Asos: VM 2023-yil 29-aprel 170-son qarori, `000 soatli` o'quv dasturi
- Toifa: `AAAAA toifasiga` (AAAAA — ko'p harfli toifalar yozilishi mumkin bo'lgan joy)
- Kurs davri: from_date — to_date ("202__ yil «__» yanvardan ... iyungacha")
- Imtihon: exam_date + majlis/bayon raqami ("202__ yil «__» iyundagi 00-raqamli majlis qaroriga asosan")

**O'ng ustun:**
- 3 ta baho: **YHHQ bo'yicha**, **Nazariy amaliyot bo'yicha**, **Texnikani boshqarish** — har biri `qoniqarli / yaxshi / a'lo`
- `Ushbu hujjat «__» iyun 202__ yilda berildi` — berilgan sanasi (issue_date)
- Imtihon komissiyasi rahbari: F.I.O + imzo chizig'i
- "M.O' QK" yozuvi — **to'liq olib tashlanadi**, uning o'rniga **QR-kod** joylashtiriladi (QR Muhr o'rnida xizmat qiladi, o'lchami yozuvdan kattaroq ~35–40 mm)
- O'zagroinspeksiya bloki (tuman bo'limi, sana, serial, raqam, inspektor F.I.O/imzo, pastdagi M.O') — **tizim maydoni emas**, blankada bo'sh chiziqlar qoladi, qog'ozda qo'lda yoziladi

**Pastki qism:**
- Katta yashil `GUVOHNOMA` yozuvi
- Traktor rasmi — blankaning bir qismi (tasdiqlangan)

**Imlo tuzatishlar (manba PDFdagi xatolar final blankada tuzatiladi):**
`SHAXRI` → `SHAHRI`, `buyisha` → `bo'yicha`, `Nazaryi amalyet` → `Nazariy amaliyot`,
`bulimi` → `bo'limi`, `traktorshi-machinist` → `traktorchi-mashinist`,
`Imtixon` → `Imtihon`, `uquv` → `o'quv`,
`МЧЖ` (kirill) → `MCHJ` (lotin), `Ф.И.Ш` (kirill) → `F.I.Sh` (lotin)

**Traktor rasmi haqida:** Buyurtmachi blanka uchun traktor rasmini alohida yubordi — PDF ichidagi
rasm bilan bir xil ekani tekshirildi. Aset loyihaga joylashtirildi: `resources/blank/tractor.jpg`
(283×178 px, PDF'dan ajratilgan — chatdagi biriktirilgan fayl kompyuterga saqlanmadi).
Sifat yetarli bo'lmasa, Word faylidagi asl nusxa bilan almashtiriladi.

**QR mazmuni (reja):** eski tizimdagidek guvohnomani tekshirish/yuklab olish havolasi (id + guvohnoma raqami).

**Yangi guvohnoma formasi maydonlari (har bir o'quvchi uchun o'zgaradigan qiymatlar):**

| Forma maydoni | DB ustuni (reja) | Blanka joyi |
|---|---|---|
| F.I.O (familiya, ism, sharif) | `full_name` | Berildi: ... ga |
| Necha soat o'qigani | `training_hours` | 000 soatli o'quv dasturi |
| Qaysi toifa | `categories` | AAAAA toifasiga |
| Boshlang'ich sana | `start_date` | 202__ yil «__» dan |
| Tugatish sanasi | `end_date` | ... gacha |
| Imtihon sanasi | `exam_date` | majlis qarori sanasi |
| Majlis qarori raqami | `meeting_number` | 00-raqamli majlis qarori |
| Baholar (3 ta: YHHQ, Nazariy amaliyot, Texnikani boshqarish) | `grade_yhhq`, `grade_theory_practice`, `grade_machine_control` | o'ng ustun baholari |
| Hujjat berilgan sana | `issue_date` | Ushbu hujjat «__» ... berildi |
| Komissiya rahbari F.I.O | `commission_head_name` | Imtihon komissiyasi rahbari |

Qolgan standart yozuvlar (tashkilot sarlavhasi, 170-son qaror matni, O'zagroinspeksiya bo'sh
chiziqlari, traktor rasmi, "GUVOHNOMA" yozuvi) tizimning o'zi blankaga yozib beradi.
**Ish oqimi:** forma to'ldiriladi → **Saqlash** bosiladi → yozuv saqlanadi va QR-kodli blanka (PDF) chiqariladi.

## 5. Eski tizim (guvohnoma)dan olingan andoza

Yo'l: `D:\OSPanel\domains\guvohnoma` — Laravel 8, `DB::table()` uslubi, faqat `users` migratsiyasi bor,
jadvallar: `students_table`, `certificates_table`, `invoices_table`, `transactions` (Payme).
Bu loyihada undan faqat biznes mantiq olinadi: guvohnoma raqami avtomatik (000101 dan),
baholar matn ko'rinishi (3=qoniqarli, 4=yaxshi, 5=a'lo), PDF + QR g'oyasi.

## 6. Bajarilgan ishlar tarixi

### 2026-12-17
- [x] Eski `guvohnoma` loyihasi to'liq tahlil qilindi (modullar, routelar, DB sxemasi koddan tiklandi)
- [x] Laravel 10 karkasi `composer create-project laravel/laravel 10.*` bilan o'rnatildi, `.git` saqlanib `D:\OSPanel\domains\tm_guvohnoma` ga ko'chirildi
- [x] `.env` / `.env.example`: `APP_NAME=tm_guvohnoma`, `DB_DATABASE=tm_guvohnoma` (mysql, 127.0.0.1:3306, root, parolsiz), `APP_TIMEZONE=Asia/Tashkent` (+ `config/app.php` timezone env'dan oladi)
- [x] OSPanel/Laragon DB port konflikti aniqlandi va hal qilindi: bitta stack to'xtatiladi (bu loyihada Laragon to'xtatilgan)
- [x] `tm_guvohnoma` bazasi yaratildi, standart migrationlar ishga tushirildi:
  `users`, `password_reset_tokens`, `failed_jobs`, `personal_access_tokens` (+ `migrations`)
- [x] Testlar: 2 passed
- [x] Blanka PDF tahlil qilindi, Tabler shabloni tanlandi, QR/inspektor/imlo bo'yicha qarorlar yuqorida qayd etildi
- [x] Shu hujjat (`PROJECT.md`) yaratildi
- [x] Birinchi commit (`006a72a`, 81 fayl — Laravel karkas, PROJECT.md, blanka PDF) GitHub `main` ga push qilindi
- [x] Blanka uchun traktor rasmi tasdiqlandi va `resources/blank/tractor.jpg` ga joylashtirildi (PDF'dan ajratilgan nusxa)
- [x] Tabler UI integratsiyasi (statik, Node'siz): `public/assets/tabler/` (tabler.min.css/js + tabler-icons shriftlari)
- [x] Login sahifasi (Tabler sign-in, email+parol, "eslab qolish", xato xabari) va `AuthController` (login/authenticate/logout, `guest`/`auth` middleware)
- [x] Bosh sahifa (`/` = dashboard, `auth` middleware): sidebar + topbar layout, foydalanuvchi menyusi (logout), stat kartalar (Foydalanuvchilar — real son, Guvohnomalar — modul keyin)
- [x] Admin foydalanuvchi seed qilindi: `admin@example.com` / `admin123` (lokal demo — ishlab chiqarishda parol albatta almashtiriladi)
- [x] Testlar yangilandi: mehmon `/` dan login'ga, login/logout oqimi; phpunit sqlite yoqildi. Hammasi: 5 passed
- [x] UI ko'rinishi buyurtmachi tomonidan ma'qullandi; sidebar'ga o'zgartirish kiritildi: tepasida `"TRAKTORCHI-MASHINIST TALABI" MChJ`,
  menyular — Bosh sahifa / Guvohnomalar / Yangi guvohnoma. Blankada kirill ishlatilmasligi haqida ham qayd etildi
- [x] Login tepasidagi brend ham tashkilot nomi bilan almashtirildi (`layouts/auth.blade.php`)
- [x] Katta ekranda o'qish qulayligi uchun asosiy shrift 16px → 20px ga oshirildi (`public/assets/css/app-custom.css`,
  ikkala layout'ga ham ulangan; 20px buyurtmachi tomonidan tasdiqlandi — shunday qoladi)
- [x] Guvohnoma formasi maydonlari aniqlandi (buyurtmachi): F.I.O, soat, toifa, start/end sana, imtihon sanasi,
  majlis qarori raqami, 3 baho, berilgan sana, komissiya rahbari F.I.O; qolgan matnlarni tizim yozadi.
  Oqim: Saqlash → QR-kodli blanka (PDF) chiqadi. Toifa maydoni — oddiy matn (checkbox emas)
- [x] Composer paketlar o'rnatildi (buyurtmachi roziligi bilan): `barryvdh/laravel-dompdf ^3.1`, `simplesoftwareio/simple-qrcode ^4.2`
- [x] `certificates` migrationi + `Certificate` modeli (Eloquent, students jadvalisiz): raqam (3 xonali, `209` dan — buyurtmachi aniqladi),
  F.I.O, soat, toifa (matn), sanalar, majlis raqami, 3 baho (3/4/5), berilgan sana, komissiya rahbari, `pdf_path`
- [x] CRUD: ro'yxat (qidiruv: raqam/F.I.O, pagination), Yangi guvohnoma formasi, ko'rish, tahrirlash (PDF qayta tayyorlanadi), o'chirish
- [x] PDF blanka (A4 portrait, 1 sahifa): chap/o'ng ustunli ramka, 3 baho matni, QR-kod M.O' QK o'rnida (Muhr vazifasi),
  inspektor bloki bo'sh chiziqlar bilan, pastda yashil "GUVOHNOMA" + traktor rasmi (`resources/blank/tractor.jpg`).
  Imlo tuzatildi, kirill yo'q (`MCHJ`, `F.I.Sh` lotincha)
- [x] QR havola: `GET /guvohnoma/{id}/{raqam}` (ommaviy) → PDF; noto'g'ri raqamda 404
- [x] Dashboard'dagi guvohnomalar soni real (`Certificate::count()`), sidebar menyulari aktiv havolaga aylandi
- [x] Testlar: 10 passed (32+ assertion — yaratish+PDF fayl, ro'yxat, QR havola 200/404, yangilash, o'chirish)
- [x] **Raqam aniqlandi:** 3 xonali, **209 dan** boshlanadi (buyurtmachi). Mavjud sinov yozuvi ham 209 ga o'tkazildi
- [x] Blankaga tuzatish (buyurtmachi sinovidan keyin): ustunlar nisbati **60/40** (chap/o'ng) — chap ustunda
  "malakasini oshirdi." bir qatorda tugaydi; QR-kod markazda va atrofida 5px margin bilan.
  Eslatma: DomPDF'da `table-layout: fixed` + `<col>` bo'lmasa 50% nisbat ishlamaydi (kontentga qarab taqsimlaydi)
- [x] **Blankani Word namunasiga (docx v3) birga-bir moslash (buyurtmachi talabi):** Times New Roman o'rniga
  metrik bir xil **Liberation Serif** (OFL, 2.1.5) `resources/fonts/liberation-serif/` ga embed qilindi;
  sahifa chetlari 20mm/10mm, jadval ustunlari 91.9mm + 4.6mm + 93.3mm, chegara 0.5pt, asosiy matn 12pt,
  sarlavha harflari 16pt, pastdagi yozuv 28pt `#00B050`, rasm 85mm atrofi (hujjatdagi traktor rasmi docx'dan olindi).
  Word matni qabul qilindi (yangi jumla: "...nazariy va amaliy bilimini oshirdi va kursini tamomladi" — imlo tuzatilgan).
  60/40 nisbati Word nisbatiga qaytarildi. QR markazda + 5px margin saqlandi, imlo tuzatishlar va lotin `MCHJ` ham saqlandi.
  Texnik eslatma: DomPDF `<colgroup>` va mm kengliklarni e'tiborsiz qoldiradi (ustunlar teng bo'lib qoladi) —
  kengliklar foizda (`48.4% / 2.4% / 49.1%`) berilishi shart. Pastdagi blok ham xuddi shu usulda (52.6% katakda, 28pt yozuv, 85.2mm rasm)
- [x] **2026-12-18 ishlari commit/push qilindi (`bb0b04c`):** Gemini landscape dizayn qo'llandi (fon PNG, Liberation Sans+Serif subset,
  PDF ~379KB), raqam 209 dan, o'chirish modal tasdiqlash, ikonka/footer/header UI tuzatishlar, buyurtmachi talablari
  (Toshkent shahri yo'q, toifa yangi qatorda, jumla bold). Ertaga: domen faollashsa deploy qilib sinab ko'rish
- [x] **Deploy bajarildi (2026-12-18, ZIP usuli):** loyiha xostingda `~/tm` papkasiga joylashtirildi, document root `~/tm/public`, PHP 8.1, `DB_HOST=localhost`, server `.env` da `APP_URL=https://tmt-guvohnoma.uz`. Login, guvohnoma yaratish+PDF va QR havolasi (`/guvohnoma/{id}/{raqam}`) xostingda ishlaydi (№ 209 sinov yozuvi). **Darslar:** (1) panelda ZIP ochilganda papkalar 0644 bo'lib chiqadi — rekursiv 0755 (storage/bootstrap/cache 0775) zarur, bir martalik skript bilan qilindi; (2) `public/.htaccess` dagi `Options -MultiViews -Indexes` qatori shu xostingda 500 beradi — repo'dan olib tashlandi; (3) Laravel logiga DB paroli stacktrace'da tushib qoladi — logni tozalab turish kerak; (4) DB user paroli panel generatorida yaratilgan bo'lishi kerak.

## 7. Boshqa kompyuterda ishni davom ettirish

1. Repo'ni clone qiling: `git clone https://github.com/Muhriddin98/tm_guvohnoma.git`
2. PHP 8.1+ va Composer o'rnatilganini tekshiring: `php -v`, `composer -v`
3. Paketlar: `composer install`
4. `.env` yarating (repo'da yo'q!): `.env.example` dan nusxa oling, `php artisan key:generate`
5. DB: MariaDB 10.8 (yoki MySQL) ishga tushiring, `tm_guvohnoma` bazasini yarating,
   `.env` dagi DB_* qiymatlarini shu mashinaga moslang (port/user/parol)
6. **Muhim:** OSPanel va Laragon ikkalasi ham yoqilgan bo'lsa, ishlatilmayotgan stackning
   DB serverini to'xtating — aks holda 3306 konflikt bo'ladi (3-banddagi 8-qarorga qarang)
7. Migrationlar: `php artisan migrate`, admin foydalanuvchi: `php artisan db:seed`
   (demo: `admin@example.com` / `admin123`)
8. Tekshiruv: `php artisan test`, keyin `php artisan serve`
9. Tabler UI `public/assets/tabler/` da statik turibdi — Node/npm kerak emas

## 8. Keyingi qadamlar (hali aniqlanmagan)

- [x] Guvohnoma formasi maydonlarining aniq ro'yxati (4-bo'limdagi jadval: F.I.O, soat, toifa, start/end sana, imtihon sanasi + majlis raqami, 3 baho, berilgan sana, komissiya rahbari F.I.O)
- [x] `certificates` jadvali migrationi + `Certificate` Eloquent modeli (students jadvali yo'q)
- [x] Auth: login sahifasi (Tabler sign-in), middleware, login maydoni = email
- [x] Tabler layout: sidebar/topbar Blade (statik asset, Node'siz)
- [x] Dashboard (sonlar: foydalanuvchilar — real, guvohnomalar — real)
- [x] CRUD: guvohnomalar ro'yxati/qidiruv, qo'shish, tahrirlash, ko'rish, o'chirish
- [x] PDF blanka: HTML/DomPDF, traktor rasmi, QR (M.O' QK o'rnida), A4 portrait layout, 1 sahifa
- [x] Guvohnoma raqami generatsiyasi (3 xonali, 209 dan boshlanadi — buyurtmachi aniqladi)
- [x] Blankaga oxirgi tuzatishlar (buyurtmachi): tashkilot yozuvlari 11pt ga kattalashtirildi, "G U V O H N O M A"
  harf-oraliq bilan (word-space), pastdagi blok kengligi yuqori o'ng ustunchalik (93.3mm, rasm ham shuncha),
  QR-kod "Imtihon komissiyasi rahbari:" yozuvi yonida (atrofida 5pt margin bilan — burchakka yopishib qolmasligi uchun)
- [x] Ro'yxatdagi amallar tugmalari/ikonkalari kattalashtirildi (`btn-sm` olib tashlandi, ikonkalar `fs-2`)
- [x] O'chirish xavfsizligi: Tabler modal tasdiqlash (raqam + F.I.O ko'rsatiladi, "Ha, o'chirish" bosilsagina o'chadi).
  Eslatma: eski inline `confirm()` dagi apostrof (`o'chirilsinmi`) JS sintaksisini buzib, tasdiqlash ishlamay qolgan edi — tuzatildi
- [x] **Blanka dizayni yangilandi (Gemini namunasi asosida):** A4 landscape, to'liq sahifali fon PNG
  (`resources/blank/certificate-background.png`, 1248×832), Liberation Sans + Serif (namunadagi aniq o'lcham/ranglar:
  sarlavha 18/11.5/17pt, "GUVOHNOMA" 25pt qizil, matn 12pt, baholar 10.5pt, pastki yozuvlar 10–12pt).
  QR markazda oltin ramkada; eski Word layoutidagi pastki blok (yashil yozuv + traktor fotosi) yangi dizaynda yo'q.
  Namuna fayllar: `Code_Generated_Image.png`, `yangiguvohnoma.pdf` (loyiha ildizida).
  Hajm optimallashtirish: shriftlar subset qilingan (har biri ~19KB, faqat blankada ishlatiladigan belgilar),
  PDF hajmi 1.73MB → ~379KB. Fon PNG'da qoldirilgan (JPEG variant DomPDF'da yuklanmadi). Eslatma: `storage/fonts/`
  keshi tozalanmasa eski to'liq shriftlar ishlatilaveradi — deploy'da shu papka bo'sh/temiz bo'lishi kerak.
  Buyurtmachi tuzatishlari: "TOSHKENT SHAHRI" qatori olib tashlandi (tashkilot nomi 2 qator),
  "nazariy va amaliy bilimini oshirdi va kursini tamomladi" to'liq bold. (Toifani yangi qatordan boshlash sharti keyin bekor qilindi;
  "nazariy va amaliy..." jumlasining o'zi yangi qatordan boshlanadi, qator oralig'i 1.35, matn 14pt)
  **Portrait sinovi (2026-12-18):** A4 portraitga joylash variantlari sinab ko'rildi va rad etildi —
  landscape holatiga qaytarildi. Asosiy matnlar (decree/imtihon paragraflari) 12pt → **14pt** ga oshirildi
  Tuzatish: tashkilotning 3 qatori bir xil (17pt, to'q ko'k, Liberation Sans Bold); A4 landscape
  (297×210mm) chop etish tekshiruvi — barcha matn printer maydonidan xavfsiz ichkarida (chetlar ≥12.9mm), fon chetlari kesilishi mumkin (dekor)
- [x] Birinchi commit va push (`006a72a` + `ef48d72`); Guvohnomalar moduli ham commit/push qilindi (`5b1c73f`, 85 fayl)

## 9. Xosting va joylashtirish (deploy) — AIRNET cPanel, SSH yo'q

Domen/xosting AIRNET'dan olingan (cPanel hosting). Xostingda terminal/SSH yo'q — u faqat
VDS/VPS'da beriladi (provayder yordam xizmati yozuvi, 2026-12-17). Laravel uchun muqobil deploy:

- Turi: loyiha lokalda to'liq yig'iladi (`composer install` → `vendor/` bilan birga yuklanadi).
  Tabler statik (`public/assets/tabler/`) bo'lgani Node/build talab qilmaydi — shu qaror aynan shunga mos.
- `.env` serverda qo'lda yaratiladi (lokal `APP_KEY` nusxalanadi, `APP_DEBUG=false`, DB — cPanel MySQL),
  `bootstrap/cache` dagi config cache yuklanmaydi.
- Migrationlar: lokalda `php artisan schema:dump` → SQL phpMyAdmin orqali import qilinadi.
- Bir martalik artisan buyruqlari kerak bo'lsa: cPanel Cron Jobs (daqiqa bo'yicha bir marta qo'yib,
  keyin o'chiriladi) yoki himoyalangan vaqtincha installer sahifasi (token bilan, ish bitgach darhol o'chiriladi).
- **Asosiy API usuli (rejalashtirilgan):** cPanel Git Version Control + `.cpanel.yml` deployment tasks.
  Repo'ga `.cpanel.yml` qo'yiladi, cPanel "Deploy HEAD Commit" bosilganda yoki cPanel UAPI
  (`VersionControlDeployment/create`, API token bilan) orqali tasks'dagi BASH buyruqlarini serverda bajaradi —
  shu orqali `composer install`, `php artisan migrate --force`, cache tozalash SSH'siz ishlaydi.
  PHP/Composer to'liq yo'llarini AIRNET qo'llab-quvvatlashidan aniqlash kerak.
  Zaxira usul: token bilan himoyalangan vaqtincha HTTP endpoint (`Artisan::call('migrate')`),
  faqat deploy paytida ochilib, darhol o'chiriladi (ochiq qoldirish xavfli).
- `storage:link` ga tayanilmaydi — fayllar (PDF) kontroller orqali beriladi (eski tizimdagidek).
- `public_html` muammosi: Laravel `public/` si symlink yoki `index.php` ko'chirish orqali ulanadi.
- **Qaror (2026-12-17):** cPanel'da davom etamiz, VPS'ga ko'chmaymiz. Domen ham AIRNET'da qoladi.
  Deployda cPanel PHP versiyasi Laravel 10 uchun >= 8.1 bo'lishi tekshiriladi.

## 10. Eslatmalar

- Payme parollari eski tizimda kodga hardcode qilingan edi — bu loyihada parol/secret yozilsa, `.env` ga qo'yiladi, kodga emas.
- Har bir yangi ish shu faylning "Bajarilgan ishlar tarixi" bo'limiga sana bilan qo'shib boriladi.
