# JobsterATS - Applicant Tracking System

To'liq ishlaydigan ATS tizimi - Pure PHP, Telegram Bot, PDF Generator, HR Integratsiya

## 📋 Xususiyatlar

- ✅ **Telegram Bot** - Webhook orqali ishlaydi
- ✅ **Universal Til** - O'zbekcha / Русский / English
- ✅ **Dinamik Vakansiyalar** - JSON orqali boshqariladi
- ✅ **PDF Generator** - FPDF bilan avtomatik ariza yaratish
- ✅ **HR Guruhi** - Inline tugmalar orqali boshqaruv
- ✅ **Veb Forma** - Online ariza topshirish
- ✅ **GDPR Muvofiq** - Shaxsiy ma'lumotlar himoyasi
- ✅ **1C Ready** - Kelajakda integratsiya uchun tayyor

## 📁 Fayl Tarkibi

```
jobsterats/
├── bot.php                  # Telegram bot webhook handler
├── public/
│   └── apply.php           # Veb forma ariza uchun
├── data/
│   ├── applications.json   # Arizalar bazasi
│   ├── vacancies.json      # Vakansiyalar ro'yxati
│   └── users_sessions.json # Foydalanuvchi sessiyalari
├── includes/
│   ├── functions.php       # Umumiy funksiyalar
│   ├── languages.php       # Tillar paketi
│   ├── pdf_generator.php   # PDF yaratish
│   └── callback_handler.php # Callback tugmalar handler
├── libs/
│   └── fpdf/
│       └── fpdf.php        # FPDF kutubxonasi
├── uploads/                # Yuklangan fayllar (rasm, audio, PDF)
├── .htaccess               # Xavfsizlik sozlamalari
└── README.md               # Ushbu fayl
```

## 🚀 O'rnatish

### 1. Talablar
- PHP 7.4+
- Apache/Nginx serveri
- Telegram Bot Token (@BotFather dan olingan)
- HTTPS (Telegram webhook uchun majburiy)

### 2. Konfiguratsiya

`bot.php` faylida quyidagilarni o'zgartiring:

```php
$bot_token = "SIZNING_BOT_TOKENINGIZ";
$hr_chat_id = -1001234567890;  // HR guruhi chat ID
$base_url = "https://sizningdomen.uz";
```

### 3. Ruxsatnomalar

```bash
chmod 755 data/
chmod 755 uploads/
chmod 644 data/*.json
```

### 4. Webhook Sozlash

Telegram botingiz uchun webhook o'rnating:

```bash
curl -X POST "https://api.telegram.org/bot<SIZNING_TOKEN>/setWebhook?url=https://sizningdomen.uz/bot.php"
```

### 5. Tekshirish

- `/start` - Botni boshlash
- `https://sizningdomen.uz/public/apply.php` - Veb forma

## 🔧 API Endpoints

| Endpoint | Metod | Tavsif |
|----------|-------|---------|
| `/bot.php` | POST | Telegram webhook |
| `/public/apply.php` | GET/POST | Ariza formasi |
| `/api/delete/{user_id}` | DELETE | GDPR o'chirish |

## 📊 Ma'lumotlar Tuzilishi

### applications.json
```json
{
  "id": 123,
  "user_id": 841986077,
  "source": "telegram",
  "language": "uz",
  "status": "received",
  "full_name": "...",
  "phone": "+998...",
  "submitted_at": "2026-04-26 19:53:45"
}
```

### vacancies.json
```json
[
  {
    "id": 1,
    "city": "Tashkent",
    "branch": "KFC Yunusobod",
    "title": {"uz": "Xodim", "ru": "Сотрудник", "en": "Staff"},
    "active": true
  }
]
```

## 🔐 Xavfsizlik

- `.htaccess` orqali uploads papkasini himoya qilish
- Faqat ruxsat berilgan fayl turlari (.jpg, .pdf, .oga)
- CSRF himoyasi (veb forma uchun)
- GDPR muvofiqlik

## 📈 Kelajakdagi Kengaytmalar

- `includes/1c_sync.php` - 1C integratsiyasi
- `admin/dashboard.php` - Admin panel
- `cron/daily_stats.php` - Kunlik statistika
- `webhooks/olx.php` - OLX integratsiyasi

## 📝 Litsenziya

MIT License - Smartbox Enterprise Solutions

## 👨‍💻 Muallif

Smartbox Enterprise Solutions Team

---
**Versiya:** 1.0.0  
**Oxirgi yangilanish:** 2026-04-26
