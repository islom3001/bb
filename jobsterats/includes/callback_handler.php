<?php
/**
 * JobsterATS - Callback Handler
 * Pure PHP Applicant Tracking System
 * 
 * @version 1.0.0
 * @author Smartbox Enterprise Solutions
 */

/**
 * Callback query handler
 */
function handleCallback($callback_query) {
    global $bot_token;
    
    $chat_id = $callback_query['message']['chat']['id'];
    $user_id = $callback_query['from']['id'];
    $data = $callback_query['data'];
    $message_id = $callback_query['message']['message_id'];
    
    // Callback ma'lumotlarini ajratish
    $parts = explode('_', $data, 2);
    $action = $parts[0];
    $param = $parts[1] ?? null;
    
    switch ($action) {
        // Til tanlash
        case 'lang':
            handleLangCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Filial tanlash
        case 'branch':
            handleBranchCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Vakansiya tanlash
        case 'vacancy':
            handleVacancyCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Jins tanlash
        case 'gender':
            handleGenderCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Nogironlik
        case 'disability':
            handleDisabilityCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Talaba
        case 'student':
            handleStudentCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Ta'lim
        case 'edu':
            handleEducationCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // Ish jadvali
        case 'shift':
            handleScheduleCallback($chat_id, $user_id, $param, $message_id);
            break;
        
        // HR actions
        case 'accept':
            handleHRAccept($chat_id, $user_id, $param, $message_id);
            break;
        
        case 'reject':
            handleHRReject($chat_id, $user_id, $param, $message_id);
            break;
        
        case 'interview':
            handleHRInterview($chat_id, $user_id, $param, $message_id);
            break;
        
        case 'pdf':
            handleHRPDF($chat_id, $user_id, $param, $message_id);
            break;
        
        case 'info':
            handleHRInfo($chat_id, $user_id, $param, $message_id);
            break;
        
        default:
            answerCallback($callback_query['id'], "Unknown action");
    }
}

/**
 * Til tanlash callback
 */
function handleLangCallback($chat_id, $user_id, $lang, $message_id) {
    if (!in_array($lang, ['uz', 'ru', 'en'])) {
        answerCallback($callback_query_id, "Invalid language");
        return;
    }
    
    // Tilni saqlash
    setUserLang($user_id, $lang);
    
    // Shaharlarni ko'rsatish
    $cities = getUniqueCities();
    $keyboard = ['inline_keyboard' => []];
    
    foreach ($cities as $city) {
        $keyboard['inline_keyboard'][] = [
            ['text' => $city, 'callback_data' => "city_{$city}"]
        ];
    }
    
    // Edit message
    editMessageText($chat_id, $message_id, getLang($user_id, 'select_city'), $keyboard);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Til tanlandi");
}

/**
 * Filial tanlash callback
 */
function handleBranchCallback($chat_id, $user_id, $branch, $message_id) {
    $session = getUserSession($user_id);
    
    saveUserData($chat_id, $user_id, 'branch', $branch, 'filial');
    
    // Vakansiyalarni ko'rsatish
    $vacancies = getActiveVacancies($session['city'], $branch);
    $keyboard = ['inline_keyboard' => []];
    
    foreach ($vacancies as $vac) {
        $title = $vac['title'][$session['lang']] ?? $vac['title']['uz'];
        $keyboard['inline_keyboard'][] = [
            ['text' => $title, 'callback_data' => "vacancy_{$vac['id']}"]
        ];
    }
    
    editMessageText($chat_id, $message_id, getLang($user_id, 'select_vacancy'), $keyboard);
    answerCallback($GLOBALS['callback_id'] ?? '', "Filial tanlandi");
}

/**
 * Vakansiya tanlash callback
 */
function handleVacancyCallback($chat_id, $user_id, $vacancyId, $message_id) {
    $session = getUserSession($user_id);
    $vacancy = getVacancyById((int)$vacancyId);
    
    if (!$vacancy) {
        answerCallback($GLOBALS['callback_id'] ?? '', "Noto'g'ri vakansiya");
        return;
    }
    
    saveUserData($chat_id, $user_id, 'vacancy_id', (int)$vacancyId, 'vakansiya');
    saveUserData($chat_id, $user_id, 'vacancy_title', $vacancy['title'][$session['lang']] ?? $vacancy['title']['uz'], 'vakansiya_nomi');
    
    // Ma'lumot to'plashni boshlash
    setUserStep($user_id, 'full_name');
    
    $text = "*✅ Vakansiya tanlandi: {$vacancy['title'][$session['lang']}*\n\n";
    $text .= getLang($user_id, 'enter_fullname');
    
    editMessageText($chat_id, $message_id, $text, null, 'Markdown');
    answerCallback($GLOBALS['callback_id'] ?? '', "Vakansiya tanlandi");
}

/**
 * Jins tanlash callback
 */
function handleGenderCallback($chat_id, $user_id, $gender, $message_id) {
    $session = getUserSession($user_id);
    
    $genderText = $gender === 'male' ? '👨‍🦱 Erkak' : '👩‍🦰 Ayol';
    saveUserData($chat_id, $user_id, 'gender', $genderText, 'jins');
    
    // Keyingi savol - nogironlik
    setUserStep($user_id, 'disability');
    
    $keyboard = getDisabilityKeyboard($session['lang']);
    sendMessage($chat_id, getLang($user_id, 'ask_disability'), $keyboard);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Jins tanlandi");
}

/**
 * Nogironlik callback
 */
function handleDisabilityCallback($chat_id, $user_id, $answer, $message_id) {
    $session = getUserSession($user_id);
    
    $disabilityText = $answer === 'yes' ? '✅ Ha' : '❌ Yo\'q';
    saveUserData($chat_id, $user_id, 'disability', $disabilityText, 'nogironlik');
    
    // Keyingi savol - talaba
    setUserStep($user_id, 'student');
    
    $keyboard = getStudentKeyboard($session['lang']);
    sendMessage($chat_id, getLang($user_id, 'ask_student'), $keyboard);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Ma'lumot saqlandi");
}

/**
 * Talaba callback
 */
function handleStudentCallback($chat_id, $user_id, $answer, $message_id) {
    $session = getUserSession($user_id);
    
    $studentText = $answer === 'yes' ? '✅ Ha' : '❌ Yo\'q';
    saveUserData($chat_id, $user_id, 'student', $studentText, 'talaba');
    
    // Keyingi savol - ta'lim
    setUserStep($user_id, 'education');
    
    $keyboard = getEducationKeyboard($session['lang']);
    sendMessage($chat_id, getLang($user_id, 'ask_education'), $keyboard);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Ma'lumot saqlandi");
}

/**
 * Ta'lim callback
 */
function handleEducationCallback($chat_id, $user_id, $edu, $message_id) {
    $session = getUserSession($user_id);
    
    $eduLabels = [
        'higher' => 'Oliy',
        'secondary_special' => "O'rta maxsus",
        'college' => 'Kollej',
        'lyceum' => 'Akademik litsey',
        'school' => 'Maktab'
    ];
    
    $eduText = $eduLabels[$edu] ?? $edu;
    saveUserData($chat_id, $user_id, 'education', $eduText, 'talim');
    
    // Keyingi savol - ish jadvali
    setUserStep($user_id, 'schedule');
    
    $keyboard = getScheduleKeyboard($session['lang']);
    sendMessage($chat_id, getLang($user_id, 'ask_schedule'), $keyboard);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Ma'lumot saqlandi");
}

/**
 * Ish jadvali callback
 */
function handleScheduleCallback($chat_id, $user_id, $shift, $message_id) {
    $session = getUserSession($user_id);
    
    $shiftLabels = [
        'night' => '19:00 – 04:00',
        'day' => '08:00 – 17:00',
        '2_2' => '2/2',
        'full' => "To'liq stavka"
    ];
    
    $shiftText = $shiftLabels[$shift] ?? $shift;
    saveUserData($chat_id, $user_id, 'schedule', $shiftText, 'jadval');
    
    // Keyingi savol - tillar
    setUserStep($user_id, 'languages');
    
    sendMessage($chat_id, getLang($user_id, 'ask_languages'));
    answerCallback($GLOBALS['callback_id'] ?? '', "Ma'lumot saqlandi");
}

/**
 * HR - Qabul qilish
 */
function handleHRAccept($chat_id, $user_id, $appId, $message_id) {
    $application = getApplication((int)$appId);
    
    if (!$application) {
        answerCallback($GLOBALS['callback_id'] ?? '', "Ariza topilmadi");
        return;
    }
    
    // Status yangilash
    updateApplicationStatus((int)$appId, 'accepted');
    
    // Foydalanuvchiga xabar
    $text = "*✅ Tabriklaymiz!*\n\n";
    $text .= "Sizning arizangiz qabul qilindi.\n";
    $text .= "Vakansiya: {$application['vacancy_title']}\n";
    $text .= "Filial: {$application['branch']}\n\n";
    $text .= "Tez orada siz bilan bog'lanishamiz.";
    
    sendMessage($application['user_id'], $text, null, 'Markdown');
    
    // HR xabarini yangilash
    editMessageCaption($chat_id, $message_id, "✅ QABUL QILINDI\n\n" . $application['full_name']);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Ariza qabul qilindi");
}

/**
 * HR - Rad etish
 */
function handleHRReject($chat_id, $user_id, $appId, $message_id) {
    $application = getApplication((int)$appId);
    
    if (!$application) {
        answerCallback($GLOBALS['callback_id'] ?? '', "Ariza topilmadi");
        return;
    }
    
    // Status yangilash
    updateApplicationStatus((int)$appId, 'rejected');
    
    // Foydalanuvchiga xabar
    $text = "Arizangiz ko'rib chiqildi.\n";
    $text .= "Hozircha vakansiyaga nomzodlar tanlab olindi.\n";
    $text .= "Kelajakda boshqa vakansiyalarda ishtirok etishingiz mumkin.";
    
    sendMessage($application['user_id'], $text);
    
    // HR xabarini yangilash
    editMessageCaption($chat_id, $message_id, "❌ RAD ETILDI\n\n" . $application['full_name']);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Ariza rad etildi");
}

/**
 * HR - Intervyu
 */
function handleHRInterview($chat_id, $user_id, $appId, $message_id) {
    $application = getApplication((int)$appId);
    
    if (!$application) {
        answerCallback($GLOBALS['callback_id'] ?? '', "Ariza topilmadi");
        return;
    }
    
    // Status yangilash
    updateApplicationStatus((int)$appId, 'interview');
    
    // Foydalanuvchiga xabar
    $text = "*📞 Intervyu taklifi*\n\n";
    $text .= "Sizni intervyuga taklif qilamiz!\n";
    $text .= "Vakansiya: {$application['vacancy_title']}\n";
    $text .= "Filial: {$application['branch']}\n\n";
    $text .= "HR menejer siz bilan bog'lanadi va intervju sanasini kelishadi.";
    
    sendMessage($application['user_id'], $text, null, 'Markdown');
    
    // HR xabarini yangilash
    editMessageCaption($chat_id, $message_id, "📞 INTERVYU BELGILANDI\n\n" . $application['full_name']);
    
    answerCallback($GLOBALS['callback_id'] ?? '', "Intervyu belgilandi");
}

/**
 * HR - PDF yuborish
 */
function handleHRPDF($chat_id, $user_id, $appId, $message_id) {
    $application = getApplication((int)$appId);
    
    if (!$application) {
        answerCallback($GLOBALS['callback_id'] ?? '', "Ariza topilmadi");
        return;
    }
    
    $pdfPath = BASE_PATH . '/' . $application['pdf_file'];
    
    if (!file_exists($pdfPath)) {
        answerCallback($GLOBALS['callback_id'] ?? '', "PDF topilmadi");
        return;
    }
    
    sendDocument($chat_id, $pdfPath, "Ariza #{$appId} - {$application['full_name']}");
    answerCallback($GLOBALS['callback_id'] ?? '', "PDF yuborildi");
}

/**
 * HR - Ma'lumot
 */
function handleHRInfo($chat_id, $user_id, $appId, $message_id) {
    $application = getApplication((int)$appId);
    
    if (!$application) {
        answerCallback($GLOBALS['callback_id'] ?? '', "Ariza topilmadi");
        return;
    }
    
    $text = "*📋 To'liq ma'lumot*\n\n";
    $text .= "*ID:* #{$application['id']}\n";
    $text .= "*FIO:* {$application['full_name']}\n";
    $text .= "*Telefon:* {$application['phone']}\n";
    $text .= "*Tug'ilgan sana:* {$application['birth_date']}\n";
    $text .= "*Manzil:* {$application['address']}\n";
    $text .= "*Jinsi:* {$application['gender']}\n";
    $text .= "*Talaba:* {$application['student']}\n";
    $text .= "*Nogironlik:* {$application['disability']}\n";
    $text .= "*Ta'lim:* {$application['education']}\n";
    $text .= "*Ish jadvali:* {$application['schedule']}\n";
    $text .= "*Tillar:* {$application['languages']}\n";
    $text .= "*Maosh:* {$application['salary']}\n";
    $text .= "*Vakansiya:* {$application['vacancy_title']}\n";
    $text .= "*Filial:* {$application['branch']}\n";
    $text .= "*Shahar:* {$application['city']}\n";
    $text .= "*Holat:* " . getStatusText($application['status']) . "\n";
    $text .= "*Sana:* {$application['submitted_at']}";
    
    sendMessage($chat_id, $text, null, 'Markdown');
    answerCallback($GLOBALS['callback_id'] ?? '', "Ma'lumot ko'rsatildi");
}

/**
 * Helper funksiyalar
 */

function answerCallback($callback_id, $text = '') {
    global $bot_token;
    
    $data = [
        'callback_query_id' => $callback_id,
        'text' => $text,
        'show_alert' => false
    ];
    
    apiRequest('answerCallbackQuery', $data);
}

function editMessageText($chat_id, $message_id, $text, $keyboard = null, $parse_mode = 'HTML') {
    global $bot_token;
    
    $data = [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'text' => $text,
        'parse_mode' => $parse_mode
    ];
    
    if ($keyboard) {
        $data['reply_markup'] = json_encode($keyboard);
    }
    
    return apiRequest('editMessageText', $data);
}

function editMessageCaption($chat_id, $message_id, $caption) {
    global $bot_token;
    
    $data = [
        'chat_id' => $chat_id,
        'message_id' => $message_id,
        'caption' => $caption,
        'parse_mode' => 'Markdown'
    ];
    
    return apiRequest('editMessageCaption', $data);
}

function updateApplicationStatus($appId, $status) {
    $path = DATA_PATH . '/applications.json';
    
    if (!file_exists($path)) {
        return;
    }
    
    $data = json_decode(file_get_contents($path), true);
    
    foreach ($data as &$app) {
        if ($app['id'] == $appId) {
            $app['status'] = $status;
            break;
        }
    }
    
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// Global callback_id ni saqlash
if (isset($_GET['callback_id'])) {
    $GLOBALS['callback_id'] = $_GET['callback_id'];
}

?>
