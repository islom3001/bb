<?php
/**
 * JobsterATS - Telegram Bot Webhook Handler
 * Pure PHP Applicant Tracking System
 * 
 * @version 1.0.0
 * @author Smartbox Enterprise Solutions
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);

// Konfiguratsiya
$bot_token = "YOUR_BOT_TOKEN_HERE";  // <<< Buni o'zgartiring!
$hr_chat_id = -1001234567890;        // <<< HR guruhi chat ID
$base_url = "https://yourdomain.com";

// Yo'llar
define('BASE_PATH', __DIR__);
define('DATA_PATH', BASE_PATH . '/data');
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('INCLUDES_PATH', BASE_PATH . '/includes');

// Fayllarni yuklash
require_once INCLUDES_PATH . '/functions.php';
require_once INCLUDES_PATH . '/languages.php';
require_once INCLUDES_PATH . '/pdf_generator.php';
require_once INCLUDES_PATH . '/callback_handler.php';

// Input olish
$input = file_get_contents('php://input');
$update = json_decode($input, true);

if (!$update) {
    http_response_code(400);
    exit('Invalid input');
}

// Log yozish (debug uchun)
file_put_contents(DATA_PATH . '/webhook.log', date('Y-m-d H:i:s') . " - " . $input . "\n", FILE_APPEND);

// Asosiy handler
handleUpdate($update);

/**
 * Update handler
 */
function handleUpdate($update) {
    global $bot_token;
    
    // Callback query
    if (isset($update['callback_query'])) {
        handleCallback($update['callback_query']);
        return;
    }
    
    // Message
    if (isset($update['message'])) {
        $message = $update['message'];
        $chat_id = $message['chat']['id'];
        $user_id = $message['from']['id'];
        $text = $message['text'] ?? '';
        
        // Reply orqali HR javobi
        if (isset($message['reply_to_message']) && isHRChat($chat_id)) {
            handleHRReply($message);
            return;
        }
        
        // Command
        if (strpos($text, '/') === 0) {
            handleCommand($chat_id, $user_id, $text, $message);
            return;
        }
        
        // Oddiy xabar (ma'lumot to'plash)
        handleUserMessage($chat_id, $user_id, $text, $message);
        return;
    }
    
    // Contact
    if (isset($update['message']['contact'])) {
        handleContact($update['message']);
        return;
    }
}

/**
 * Command handler
 */
function handleCommand($chat_id, $user_id, $text, $message) {
    $command = explode(' ', $text)[0];
    
    switch ($command) {
        case '/start':
            startBot($chat_id, $user_id, $message);
            break;
        case '/help':
            sendHelp($chat_id, $user_id);
            break;
        case '/status':
            checkStatus($chat_id, $user_id);
            break;
        default:
            sendMessage($chat_id, getLang($user_id, 'unknown_command'));
    }
}

/**
 * Botni boshlash - til tanlash
 */
function startBot($chat_id, $user_id, $message) {
    // Sessiyani tozalash
    clearUserSession($user_id);
    
    $text = "*Assalomu alaykum! 👋*\n\n";
    $text .= "*Добро пожаловать! 👋*\n\n";
    $text .= "*Welcome! 👋*\n\n";
    $text .= "Tilni tanlang / Выберите язык / Select language:";
    
    $keyboard = [
        'inline_keyboard' => [
            [['text' => "🇺🇿 O'zbekcha", 'callback_data' => 'lang_uz']],
            [['text' => "🇷🇺 Русский", 'callback_data' => 'lang_ru']],
            [['text' => "🇬🇧 English", 'callback_data' => 'lang_en']]
        ]
    ];
    
    sendMessage($chat_id, $text, $keyboard, 'Markdown');
}

/**
 * Foydalanuvchi xabari handler
 */
function handleUserMessage($chat_id, $user_id, $text, $message) {
    $session = getUserSession($user_id);
    
    if (!$session || !isset($session['step'])) {
        sendMessage($chat_id, getLang($user_id, 'start_first'));
        return;
    }
    
    $step = $session['step'];
    $lang = $session['lang'] ?? 'uz';
    
    switch ($step) {
        case 'city':
            handleCitySelection($chat_id, $user_id, $text, $session);
            break;
        case 'branch':
            handleBranchSelection($chat_id, $user_id, $text, $session);
            break;
        case 'vacancy':
            handleVacancySelection($chat_id, $user_id, $text, $session);
            break;
        case 'full_name':
            saveUserData($chat_id, $user_id, 'full_name', $text, 'fio');
            break;
        case 'birth_date':
            handleBirthDate($chat_id, $user_id, $text, $session);
            break;
        case 'address':
            saveUserData($chat_id, $user_id, 'address', $text, 'manzil');
            break;
        case 'gender':
            handleGenderSelection($chat_id, $user_id, $text, $session);
            break;
        case 'disability':
            handleDisability($chat_id, $user_id, $text, $session);
            break;
        case 'student':
            handleStudent($chat_id, $user_id, $text, $session);
            break;
        case 'education':
            handleEducation($chat_id, $user_id, $text, $session);
            break;
        case 'schedule':
            handleSchedule($chat_id, $user_id, $text, $session);
            break;
        case 'languages':
            handleLanguages($chat_id, $user_id, $text, $session);
            break;
        case 'salary':
            saveUserData($chat_id, $user_id, 'salary', $text, 'maosh');
            setUserStep($user_id, 'offer_confirm');
            sendMessage($chat_id, getLang($user_id, 'offer_confirm'), null, 'Markdown');
            break;
        case 'offer_confirm':
            if (in_array(strtolower($text), ['ha', 'yes', 'да', 'roziman', 'согласен'])) {
                finalizeApplication($chat_id, $user_id, $session);
            } else {
                sendMessage($chat_id, getLang($user_id, 'offer_required'));
            }
            break;
        default:
            sendMessage($chat_id, getLang($user_id, 'unknown_step'));
    }
}

/**
 * Kontakt handler
 */
function handleContact($message) {
    $chat_id = $message['chat']['id'];
    $user_id = $message['from']['id'];
    $contact = $message['contact'];
    
    $session = getUserSession($user_id);
    
    if (!$session || $session['step'] !== 'phone') {
        sendMessage($chat_id, getLang($user_id, 'contact_unexpected'));
        return;
    }
    
    $phone = $contact['phone_number'];
    saveUserData($chat_id, $user_id, 'phone', $phone, 'telefon');
}

/**
 * Shahar tanlash
 */
function handleCitySelection($chat_id, $user_id, $text, $session) {
    $cities = getUniqueCities();
    
    if (!in_array($text, $cities)) {
        sendMessage($chat_id, getLang($user_id, 'invalid_city'));
        return;
    }
    
    saveUserData($chat_id, $user_id, 'city', $text, 'shahar');
    
    // Filiallarni ko'rsatish
    $branches = getBranchesByCity($text);
    $keyboard = ['inline_keyboard' => []];
    
    foreach ($branches as $branch) {
        $keyboard['inline_keyboard'][] = [
            ['text' => $branch, 'callback_data' => "branch_{$branch}"]
        ];
    }
    
    setUserStep($user_id, 'branch');
    sendMessage($chat_id, getLang($user_id, 'select_branch'), $keyboard);
}

/**
 * Filial tanlash (callback)
 */
function handleBranchSelection($chat_id, $user_id, $text, $session) {
    saveUserData($chat_id, $user_id, 'branch', $text, 'filial');
    
    // Vakansiyalarni ko'rsatish
    $vacancies = getActiveVacancies($session['city'], $text);
    $keyboard = ['inline_keyboard' => []];
    
    foreach ($vacancies as $vac) {
        $title = $vac['title'][$session['lang']] ?? $vac['title']['uz'];
        $keyboard['inline_keyboard'][] = [
            ['text' => $title, 'callback_data' => "vacancy_{$vac['id']}"]
        ];
    }
    
    setUserStep($user_id, 'vacancy');
    sendMessage($chat_id, getLang($user_id, 'select_vacancy'), $keyboard);
}

/**
 * Vakansiya tanlash
 */
function handleVacancySelection($chat_id, $user_id, $text, $session) {
    $vacancy = getVacancyById((int)$text);
    
    if (!$vacancy) {
        sendMessage($chat_id, getLang($user_id, 'invalid_vacancy'));
        return;
    }
    
    saveUserData($chat_id, $user_id, 'vacancy_id', (int)$text, 'vakansiya');
    saveUserData($chat_id, $user_id, 'vacancy_title', $vacancy['title'][$session['lang']] ?? $vacancy['title']['uz'], 'vakansiya_nomi');
    
    // Ma'lumot to'plashni boshlash
    setUserStep($user_id, 'full_name');
    
    sendMessage($chat_id, "*✅ Vakansiya tanlandi: {$vacancy['title'][$session['lang']}*\n\n" . getLang($user_id, 'enter_fullname'), null, 'Markdown');
}

/**
 * Jins tanlash
 */
function handleGenderSelection($chat_id, $user_id, $text, $session) {
    if (!in_array($text, ['👨‍🦱 Erkak', '👩‍🦰 Ayol', '👨 Man', '👩 Woman', '👨 Мужчина', '👩 Женщина'])) {
        // Inline keyboard orqali
        return;
    }
    
    saveUserData($chat_id, $user_id, 'gender', $text, 'jins');
    setUserStep($user_id, 'disability');
    sendMessage($chat_id, getLang($user_id, 'ask_disability'), getDisabilityKeyboard($session['lang']));
}

/**
 * Nogironlik savoli
 */
function handleDisability($chat_id, $user_id, $text, $session) {
    saveUserData($chat_id, $user_id, 'disability', $text, 'nogironlik');
    setUserStep($user_id, 'student');
    sendMessage($chat_id, getLang($user_id, 'ask_student'), getStudentKeyboard($session['lang']));
}

/**
 * Talaba savoli
 */
function handleStudent($chat_id, $user_id, $text, $session) {
    saveUserData($chat_id, $user_id, 'student', $text, 'talaba');
    setUserStep($user_id, 'education');
    sendMessage($chat_id, getLang($user_id, 'ask_education'), getEducationKeyboard($session['lang']));
}

/**
 * Ta'lim darajasi
 */
function handleEducation($chat_id, $user_id, $text, $session) {
    saveUserData($chat_id, $user_id, 'education', $text, 'talim');
    setUserStep($user_id, 'schedule');
    sendMessage($chat_id, getLang($user_id, 'ask_schedule'), getScheduleKeyboard($session['lang']));
}

/**
 * Ish jadvali
 */
function handleSchedule($chat_id, $user_id, $text, $session) {
    saveUserData($chat_id, $user_id, 'schedule', $text, 'jadval');
    setUserStep($user_id, 'languages');
    sendMessage($chat_id, getLang($user_id, 'ask_languages'));
}

/**
 * Tillar
 */
function handleLanguages($chat_id, $user_id, $text, $session) {
    saveUserData($chat_id, $user_id, 'languages', $text, 'tillar');
    
    // Keyingi qadam - telefon raqam
    setUserStep($user_id, 'phone');
    
    $keyboard = [
        'keyboard' => [[
            ['text' => '📞 Telefon raqamni yuborish', 'request_contact' => true]
        ]],
        'resize_keyboard' => true,
        'one_time_keyboard' => true
    ];
    
    sendMessage($chat_id, getLang($user_id, 'ask_phone'), $keyboard);
}

/**
 * Tug'ilgan sana tekshirish
 */
function handleBirthDate($chat_id, $user_id, $text, $session) {
    if (!preg_match('/^\d{2}\.\d{2}\.\d{4}$/', $text)) {
        sendMessage($chat_id, getLang($user_id, 'invalid_date'));
        return;
    }
    
    saveUserData($chat_id, $user_id, 'birth_date', $text, 'tugilgan_sana');
    setUserStep($user_id, 'address');
    sendMessage($chat_id, getLang($user_id, 'ask_address'));
}

/**
 * Ma'lumotlarni saqlash
 */
function saveUserData($chat_id, $user_id, $field, $value, $field_uz = null) {
    $session = getUserSession($user_id);
    $session['data'][$field] = $value;
    saveUserSession($user_id, $session);
    
    // Keyingi qadamga o'tish
    nextStep($chat_id, $user_id, $field, $session);
}

/**
 * Keyingi qadam
 */
function nextStep($chat_id, $user_id, $field, $session) {
    $steps = [
        'full_name' => ['next' => 'birth_date', 'msg' => 'ask_birthdate'],
        'birth_date' => ['next' => 'address', 'msg' => 'ask_address'],
        'address' => ['next' => 'gender', 'msg' => 'ask_gender', 'keyboard' => 'gender'],
        'gender' => ['next' => 'disability', 'msg' => 'ask_disability', 'keyboard' => 'disability'],
        'disability' => ['next' => 'student', 'msg' => 'ask_student', 'keyboard' => 'student'],
        'student' => ['next' => 'education', 'msg' => 'ask_education', 'keyboard' => 'education'],
        'education' => ['next' => 'schedule', 'msg' => 'ask_schedule', 'keyboard' => 'schedule'],
        'schedule' => ['next' => 'languages', 'msg' => 'ask_languages'],
        'languages' => ['next' => 'phone', 'msg' => 'ask_phone', 'keyboard' => 'contact'],
        'phone' => ['next' => 'photo', 'msg' => 'ask_photo'],
        'photo' => ['next' => 'audio', 'msg' => 'ask_audio'],
        'audio' => ['next' => 'salary', 'msg' => 'ask_salary'],
        'salary' => ['next' => 'offer_confirm', 'msg' => 'offer_confirm']
    ];
    
    if (!isset($steps[$field])) {
        return;
    }
    
    $stepInfo = $steps[$field];
    setUserStep($user_id, $stepInfo['next']);
    
    $message = getLang($user_id, $stepInfo['msg']);
    $keyboard = null;
    
    if (isset($stepInfo['keyboard'])) {
        $keyboard = getKeyboardByType($stepInfo['keyboard'], $session['lang']);
    }
    
    if ($stepInfo['next'] === 'photo') {
        $message .= "\n\n(Rasm yuboring / Отправьте фото / Send photo)";
    } elseif ($stepInfo['next'] === 'audio') {
        $message .= "\n\n(Audio xabar yuboring / Отправьте голосовое / Send voice message)";
    }
    
    sendMessage($chat_id, $message, $keyboard);
}

/**
 * Arizani yakunlash
 */
function finalizeApplication($chat_id, $user_id, $session) {
    global $hr_chat_id, $base_url;
    
    // Application ID yaratish
    $appId = generateApplicationId();
    
    // Rasm va audio fayllarni tekshirish
    $photoFile = getUserFile($user_id, 'photo');
    $audioFile = getUserFile($user_id, 'audio');
    
    // PDF yaratish
    $pdfPath = generatePDF($appId, $session['data'], $session['lang'], $photoFile, $audioFile);
    
    // Applications.json ga saqlash
    $application = [
        'id' => $appId,
        'user_id' => $user_id,
        'source' => 'telegram',
        'language' => $session['lang'],
        'status' => 'received',
        'city' => $session['data']['city'] ?? '',
        'branch' => $session['data']['branch'] ?? '',
        'vacancy_id' => $session['data']['vacancy_id'] ?? 0,
        'vacancy_title' => $session['data']['vacancy_title'] ?? '',
        'full_name' => $session['data']['full_name'] ?? '',
        'birth_date' => $session['data']['birth_date'] ?? '',
        'address' => $session['data']['address'] ?? '',
        'phone' => $session['data']['phone'] ?? '',
        'gender' => $session['data']['gender'] ?? '',
        'disability' => $session['data']['disability'] ?? '',
        'student' => $session['data']['student'] ?? '',
        'education' => $session['data']['education'] ?? '',
        'schedule' => $session['data']['schedule'] ?? '',
        'languages' => $session['data']['languages'] ?? '',
        'salary' => $session['data']['salary'] ?? '',
        'photo' => $photoFile ? 'uploads/' . basename($photoFile) : '',
        'audio' => $audioFile ? 'uploads/' . basename($audioFile) : '',
        'pdf_file' => 'uploads/' . basename($pdfPath),
        'consent_timestamp' => time(),
        'offer_accepted' => true,
        'submitted_at' => date('Y-m-d H:i:s')
    ];
    
    saveApplication($application);
    
    // Foydalanuvchiga tasdiq
    $text = "*✅ Ariza qabul qilindi!*\n\n";
    $text .= "Ariza raqami: *#{$appId}*\n";
    $text .= "Vakansiya: {$application['vacancy_title']}\n";
    $text .= "Filial: {$application['branch']}\n\n";
    $text .= "Sizning arizangiz HR bo'limiga yuborildi.\n";
    $text .= "Tez orada siz bilan bog'lanishadi.\n\n";
    $text .= "📄 Ilova qilingan fayl - sizning arizangiz.";
    
    // PDF ni yuborish
    sendDocument($chat_id, $pdfPath, $text);
    
    // HR guruhiga xabar
    $hrText = "*📩 YANGI ARIZA*\n\n";
    $hrText .= "*ID:* #{$appId}\n";
    $hrText .= "*FIO:* {$application['full_name']}\n";
    $hrText .= "*Telefon:* {$application['phone']}\n";
    $hrText .= "*Vakansiya:* {$application['vacancy_title']}\n";
    $hrText .= "*Filial:* {$application['branch']}\n";
    $hrText .= "*Shahar:* {$application['city']}\n";
    $hrText .= "*Jinsi:* {$application['gender']}\n";
    $hrText .= "*Yoshi:* " . calculateAge($application['birth_date']) . "\n";
    $hrText .= "*Talaba:* " . ($application['student'] === '✅ Ha' ? 'Ha' : 'Yo\'q') . "\n";
    $hrText .= "*Nogironlik:* " . ($application['disability'] === '✅ Ha' ? 'Ha' : 'Yo\'q') . "\n";
    $hrText .= "*Kutilayotgan maosh:* {$application['salary']}\n";
    
    $hrKeyboard = [
        'inline_keyboard' => [
            [
                ['text' => '✅ Qabul', 'callback_data' => "accept_{$appId}"],
                ['text' => '❌ Rad', 'callback_data' => "reject_{$appId}"]
            ],
            [
                ['text' => '📞 Intervyu', 'callback_data' => "interview_{$appId}"],
                ['text' => '📄 PDF', 'callback_data' => "pdf_{$appId}"]
            ],
            [
                ['text' => 'ℹ️ Ma\'lumot', 'callback_data' => "info_{$appId}"]
            ]
        ]
    ];
    
    // HR guruhiga document bilan yuborish
    $hrMessageId = sendDocument($hr_chat_id, $pdfPath, $hrText, $hrKeyboard);
    
    // HR message ID ni saqlash
    updateApplicationHRMessage($appId, $hrMessageId);
    
    // Sessiyani tozalash
    clearUserSession($user_id);
}

/**
 * HR reply handler
 */
function handleHRReply($message) {
    global $bot_token;
    
    $replyTo = $message['reply_to_message'];
    $hrChatId = $message['chat']['id'];
    $text = $message['text'];
    
    // Reply message dan application ID ni topish
    if (!isset($replyTo['reply_markup']['inline_keyboard'])) {
        return;
    }
    
    // Caption dan ID ni olish
    $caption = $replyTo['caption'] ?? '';
    preg_match('/#(\d+)/', $caption, $matches);
    
    if (!isset($matches[1])) {
        return;
    }
    
    $appId = (int)$matches[1];
    $application = getApplication($appId);
    
    if (!$application) {
        return;
    }
    
    $userId = $application['user_id'];
    
    // Foydalanuvchiga xabar yuborish
    $responseText = "*HR dan javob:*\n\n";
    $responseText .= "Ariza #{$appId} bo'yicha:\n";
    $responseText .= $text;
    
    sendMessage($userId, $responseText, null, 'Markdown');
}

/**
 * Helper funksiyalar
 */

function sendMessage($chat_id, $text, $keyboard = null, $parse_mode = 'HTML') {
    global $bot_token;
    
    $data = [
        'chat_id' => $chat_id,
        'text' => $text,
        'parse_mode' => $parse_mode
    ];
    
    if ($keyboard) {
        if (isset($keyboard['inline_keyboard'])) {
            $data['reply_markup'] = json_encode($keyboard);
        } else {
            $data['reply_markup'] = json_encode($keyboard);
            unset($data['parse_mode']);
        }
    }
    
    return apiRequest('sendMessage', $data);
}

function sendDocument($chat_id, $filePath, $caption = '', $keyboard = null) {
    global $bot_token;
    
    $data = [
        'chat_id' => $chat_id,
        'document' => new CURLFile(realpath($filePath)),
        'caption' => $caption,
        'parse_mode' => 'Markdown'
    ];
    
    if ($keyboard) {
        $data['reply_markup'] = json_encode($keyboard);
    }
    
    return apiRequest('sendDocument', $data);
}

function apiRequest($method, $data = []) {
    global $bot_token;
    
    $url = "https://api.telegram.org/bot{$bot_token}/{$method}";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    
    $result = curl_exec($ch);
    curl_close($ch);
    
    return json_decode($result, true);
}

function isHRChat($chat_id) {
    global $hr_chat_id;
    return $chat_id == $hr_chat_id;
}

function getKeyboardByType($type, $lang) {
    switch ($type) {
        case 'gender':
            return [
                'inline_keyboard' => [
                    [['text' => '👨‍🦱 Erkak', 'callback_data' => 'gender_male'],
                     ['text' => '👩‍🦰 Ayol', 'callback_data' => 'gender_female']]
                ]
            ];
        case 'disability':
            return [
                'inline_keyboard' => [
                    [['text' => '✅ Ha', 'callback_data' => 'disability_yes'],
                     ['text' => '❌ Yo\'q', 'callback_data' => 'disability_no']]
                ]
            ];
        case 'student':
            return [
                'inline_keyboard' => [
                    [['text' => '✅ Ha', 'callback_data' => 'student_yes'],
                     ['text' => '❌ Yo\'q', 'callback_data' => 'student_no']]
                ]
            ];
        case 'education':
            return [
                'inline_keyboard' => [
                    [['text' => 'Oliy', 'callback_data' => 'edu_higher']],
                    [['text' => 'O\'rta maxsus', 'callback_data' => 'edu_secondary_special']],
                    [['text' => 'Kollej', 'callback_data' => 'edu_college']],
                    [['text' => 'Akademik litsey', 'callback_data' => 'edu_lyceum']],
                    [['text' => 'Maktab', 'callback_data' => 'edu_school']]
                ]
            ];
        case 'schedule':
            return [
                'inline_keyboard' => [
                    [['text' => '19:00 – 04:00', 'callback_data' => 'shift_night']],
                    [['text' => '08:00 – 17:00', 'callback_data' => 'shift_day']],
                    [['text' => '2/2', 'callback_data' => 'shift_2_2']],
                    [['text' => 'To\'liq stavka', 'callback_data' => 'shift_full']]
                ]
            ];
        case 'contact':
            return [
                'keyboard' => [[
                    ['text' => '📞 Telefon raqamni yuborish', 'request_contact' => true]
                ]],
                'resize_keyboard' => true,
                'one_time_keyboard' => true
            ];
        default:
            return null;
    }
}

function getDisabilityKeyboard($lang) {
    return getKeyboardByType('disability', $lang);
}

function getStudentKeyboard($lang) {
    return getKeyboardByType('student', $lang);
}

function getEducationKeyboard($lang) {
    return getKeyboardByType('education', $lang);
}

function getScheduleKeyboard($lang) {
    return getKeyboardByType('schedule', $lang);
}

echo json_encode(['status' => 'ok']);
