<?php
/**
 * JobsterATS - Tillar Paketi
 * Pure PHP Applicant Tracking System
 * 
 * @version 1.0.0
 * @author Smartbox Enterprise Solutions
 */

$languages = [
    'uz' => [
        'start_first' => "Iltimos, avval /start buyrug'ini bosing.",
        'unknown_command' => "Noto'g'ri buyruq. /help orqali yordamni ko'ring.",
        'select_city' => "Shaharni tanlang:",
        'invalid_city' => "Noto'g'ri shahar. Iltimos, ro'yxatdan tanlang.",
        'select_branch' => "Filialni tanlang:",
        'select_vacancy' => "Vakansiyani tanlang:",
        'invalid_vacancy' => "Noto'g'ri vakansiya.",
        'enter_fullname' => "F.I.O. ni kiriting (to'liq ism):",
        'ask_birthdate' => "Tug'ilgan sanani kiriting (dd.mm.yyyy):\n\nMisol: 15.05.1995",
        'invalid_date' => "Noto'g'ri format. dd.mm.yyyy formatida kiriting.",
        'ask_address' => "Manzilingizni kiriting:",
        'ask_gender' => "Jinsingizni tanlang:",
        'ask_disability' => "Nogironlik bormi?",
        'ask_student' => "Talabamisiz?",
        'ask_education' => "Ta'lim darajangiz:",
        'ask_schedule' => "Qaysi ish jadvali qulay?",
        'ask_languages' => "Qaysi tillarni bilasiz va qanday darajada?\n\nMisol: Rus tili - o'rta, O'zbek tili - mukammal",
        'ask_phone' => "Telefon raqamingizni yuboring:",
        'contact_unexpected' => "Iltimos, telefon raqamni so'ralganda yuboring.",
        'ask_photo' => "O'zingiz haqingizda rasm yuboring (selfie):",
        'ask_audio' => "O'zingiz haqingizda qisqacha audio xabar yuboring (1-2 daqiqa):",
        'ask_salary' => "Qancha maosh kutmoqdasiz?\n\nMisol: 3-4 million so'm",
        'offer_confirm' => "*Oferta shartlariga rozimisiz?*\n\nHa deb javob bering.",
        'offer_required' => "Ariza topshirish uchun oferta shartlariga rozilik bildirishingiz kerak.\n\nHa deb yozing.",
        'unknown_step' => "Xatolik yuz berdi. Iltimos, /start orqali qayta boshlang.",
        'application_received' => "✅ Arizangiz qabul qilindi!",
        'hr_notification' => "📩 Yangi ariza kelib tushdi"
    ],
    'ru' => [
        'start_first' => "Пожалуйста, сначала нажмите команду /start.",
        'unknown_command' => "Неверная команда. Используйте /help для справки.",
        'select_city' => "Выберите город:",
        'invalid_city' => "Неверный город. Пожалуйста, выберите из списка.",
        'select_branch' => "Выберите филиал:",
        'select_vacancy' => "Выберите вакансию:",
        'invalid_vacancy' => "Неверная вакансия.",
        'enter_fullname' => "Введите ФИО (полное имя):",
        'ask_birthdate' => "Введите дату рождения (дд.мм.гггг):\n\nПример: 15.05.1995",
        'invalid_date' => "Неверный формат. Введите в формате дд.мм.гггг.",
        'ask_address' => "Введите ваш адрес:",
        'ask_gender' => "Выберите ваш пол:",
        'ask_disability' => "Есть ли у вас инвалидность?",
        'ask_student' => "Вы студент?",
        'ask_education' => "Ваш уровень образования:",
        'ask_schedule' => "Какой график работы вам удобен?",
        'ask_languages' => "Какими языками вы владеете и на каком уровне?\n\nПример: Русский - средний, Узбекский - отлично",
        'ask_phone' => "Отправьте ваш номер телефона:",
        'contact_unexpected' => "Пожалуйста, отправляйте номер телефона когда его попросят.",
        'ask_photo' => "Отправьте ваше фото (селфи):",
        'ask_audio' => "Отправьте короткое голосовое сообщение о себе (1-2 минуты):",
        'ask_salary' => "Какую зарплату вы ожидаете?\n\nПример: 3-4 миллиона сум",
        'offer_confirm' => "*Вы согласны с условиями оферты?*\n\nОтветьте Да.",
        'offer_required' => "Для подачи заявки необходимо согласие с условиями оферты.\n\nНапишите Да.",
        'unknown_step' => "Произошла ошибка. Пожалуйста, начните заново через /start.",
        'application_received' => "✅ Ваша заявка принята!",
        'hr_notification' => "📩 Новая заявка получена"
    ],
    'en' => [
        'start_first' => "Please use /start command first.",
        'unknown_command' => "Invalid command. Use /help for assistance.",
        'select_city' => "Select your city:",
        'invalid_city' => "Invalid city. Please select from the list.",
        'select_branch' => "Select branch:",
        'select_vacancy' => "Select vacancy:",
        'invalid_vacancy' => "Invalid vacancy.",
        'enter_fullname' => "Enter your full name:",
        'ask_birthdate' => "Enter your birth date (dd.mm.yyyy):\n\nExample: 15.05.1995",
        'invalid_date' => "Invalid format. Use dd.mm.yyyy format.",
        'ask_address' => "Enter your address:",
        'ask_gender' => "Select your gender:",
        'ask_disability' => "Do you have a disability?",
        'ask_student' => "Are you a student?",
        'ask_education' => "Your education level:",
        'ask_schedule' => "Which work schedule is convenient for you?",
        'ask_languages' => "What languages do you speak and at what level?\n\nExample: Russian - intermediate, Uzbek - fluent",
        'ask_phone' => "Send your phone number:",
        'contact_unexpected' => "Please send phone number when requested.",
        'ask_photo' => "Send your photo (selfie):",
        'ask_audio' => "Send a short voice message about yourself (1-2 minutes):",
        'ask_salary' => "What salary do you expect?\n\nExample: 3-4 million sum",
        'offer_confirm' => "*Do you agree to the offer terms?*\n\nReply Yes.",
        'offer_required' => "You must agree to the offer terms to submit application.\n\nWrite Yes.",
        'unknown_step' => "An error occurred. Please restart with /start.",
        'application_received' => "✅ Your application received!",
        'hr_notification' => "📩 New application received"
    ]
];

/**
 * Til bo'yicha matn olish
 */
function getLang($user_id, $key) {
    global $languages;
    
    $session = getUserSession($user_id);
    $lang = $session['lang'] ?? 'uz';
    
    return $languages[$lang][$key] ?? $languages['uz'][$key] ?? $key;
}

/**
 * Barcha tillarni olish
 */
function getAllLanguages() {
    return array_keys($GLOBALS['languages']);
}

?>
