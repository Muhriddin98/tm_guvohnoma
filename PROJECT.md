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
- **Holati:** Laravel karkas tayyor, birinchi commit GitHub'ga push qilingan (`006a72a`). `.env` va `vendor/` `.gitignore` da (repo'ga kirmaydi)

## 2. Texnologiyalar (versiyalar)

| Qism | Versiya |
|---|---|
| PHP | 8.1.9 (OSPanel) |
| Composer | 2.2.30 |
| Laravel | skeleton 10.3.3, framework 10.50.5 |
| Ma'lumotlar bazasi | MariaDB 10.8.4 (OSPanel), baza nomi `tm_guvohnoma` |
| UI shablon | Tabler (Bootstrap 5.3, MIT) — tanlangan, hali integratsiya qilinmagan |
| PDF | DomPDF (rejalashtirilgan, eski tizimdagidek) |

## 3. Qabul qilingan qarorlar

1. **Eloquent modellar** ishlatiladi. Eski tizimdagiidek hamma joyda `DB::table()` **qilinmaydi** (eski tizim qisqa muddatda, qo'lda yozilgan edi).
2. **Migrationlar to'liq** bo'ladi — barcha jadvallar migration orqali yaratiladi.
3. **To'lov tizimi yo'q** — Payme/invoyislar hozircha bo'lmaydi. Keyinchalik buyurtma bo'lsa, alohida modul sifatida qo'shiladi.
4. **Route'lar to'g'ri** yoziladi. Eski tizimdagi `/public/public/` kabi hostingga moslangan hiyla-nayranglar bo'lmaydi, dashboard `/` da ochiladi.
5. **Alohida `students` jadvali YO'Q.** O'quvchi ma'lumotlari (F.I.O, pinfl va boshqalar) guvohnoma berish formasida qo'lda kiritiladi va guvohnoma yozuvining o'zida saqlanadi.
6. **Auth:** oddiy web login + `auth` middleware, **register yo'q** (xuddi eski tizimdagidek). Login maydoni (email yoki username) — hali aniqlanmagan, keyingi bosqichda hal qilinadi.
7. **UI:** NiceAdmin ishlatilmaydi. **Tabler** tanlandi (Bootstrap 5.3, MIT litsenziya).
8. **DB konflikti qoidasi:** OSPanel va Laragon bir vaqtda qo'shilgan bo'lsa, faqat bittasining DB serveri ishlatiladi. Ikkalasi ham 3306 ni talab qilgani uchun bazalar aralash ko'rinib qoladi. Bu loyiha OSPanelda bo'lgani uchun ishlayotganda Laragon to'xtatiladi (va aksincha).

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
`Imtixon` → `Imtihon`, `uquv` → `o'quv`

**Traktor rasmi haqida:** PDF ichidagi yagona rasm 283×178 px (chopda ~85 mm kenglikda, sifati pastroq).
Yaxshiroq sifat kerak bo'lsa, Word faylidagi asl nusxani so'rash kerak (buyurtmachi yuborishi mumkin).

**QR mazmuni (reja):** eski tizimdagidek guvohnomani tekshirish/yuklab olish havolasi (id + guvohnoma raqami).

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

## 7. Boshqa kompyuterda ishni davom ettirish

1. Repo'ni clone qiling: `git clone https://github.com/Muhriddin98/tm_guvohnoma.git`
2. PHP 8.1+ va Composer o'rnatilganini tekshiring: `php -v`, `composer -v`
3. Paketlar: `composer install`
4. `.env` yarating (repo'da yo'q!): `.env.example` dan nusxa oling, `php artisan key:generate`
5. DB: MariaDB 10.8 (yoki MySQL) ishga tushiring, `tm_guvohnoma` bazasini yarating,
   `.env` dagi DB_* qiymatlarini shu mashinaga moslang (port/user/parol)
6. **Muhim:** OSPanel va Laragon ikkalasi ham yoqilgan bo'lsa, ishlatilmayotgan stackning
   DB serverini to'xtating — aks holda 3306 konflikt bo'ladi (3-banddagi 8-qarorga qarang)
7. Migrationlar: `php artisan migrate`
8. Tekshiruv: `php artisan test`, keyin `php artisan serve`

## 8. Keyingi qadamlar (hali aniqlanmagan)

- [ ] Guvohnoma formasi maydonlarining aniq ro'yxati (blanka asosida: F.I.O, pinfl?, toifa, sanalar, soat, bayon raqami, 3 baho, komissiya rahbari F.I.O, berilgan sana...)
- [ ] `certificates` jadvali migrationi + `Certificate` Eloquent modeli (students jadvali yo'q)
- [ ] Auth: login sahifasi (Tabler sign-in), middleware, login maydoni (email/username) tanlash
- [ ] Tabler layout: sidebar/topbar, Blade integration (Vite yoki static asset)
- [ ] Dashboard (sonlar: foydalanuvchilar, guvohnomalar)
- [ ] CRUD: guvohnomalar ro'yxati/qidiruv, qo'shish, tahrirlash, ko'rish, o'chirish
- [ ] PDF blanka: HTML/DomPDF, traktor rasmi, QR (M.O' QK o'rnida), A4 portrait layout
- [ ] Guvohnoma raqami generatsiyasi (6 xonali ketma-ketlik)
- [ ] Birinchi commit va push

## 9. Eslatmalar

- Payme parollari eski tizimda kodga hardcode qilingan edi — bu loyihada parol/secret yozilsa, `.env` ga qo'yiladi, kodga emas.
- Har bir yangi ish shu faylning "Bajarilgan ishlar tarixi" bo'limiga sana bilan qo'shib boriladi.
