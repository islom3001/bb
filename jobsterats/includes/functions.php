<?php
/**
 * JobsterATS - Umumiy Funksiyalar
 * Pure PHP Applicant Tracking System
 * 
 * @version 1.0.0
 * @author Smartbox Enterprise Solutions
 */

/**
 * Foydalanuvchi sessiyasini olish
 */
function getUserSession($user_id) {
    $path = DATA_PATH . '/users_sessions.json';
    
    if (!file_exists($path)) {
        return null;
    }
    
    $data = json_decode(file_get_contents($path), true);
    return $data[$user_id] ?? null;
}

/**
 * Foydalanuvchi sessiyasini saqlash
 */
function saveUserSession($user_id, $session) {
    $path = DATA_PATH . '/users_sessions.json';
    
    if (!file_exists($path)) {
        $data = [];
    } else {
        $data = json_decode(file_get_contents($path), true);
    }
    
    $data[$user_id] = $session;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Foydalanuvchi sessiyasini tozalash
 */
function clearUserSession($user_id) {
    $path = DATA_PATH . '/users_sessions.json';
    
    if (!file_exists($path)) {
        return;
    }
    
    $data = json_decode(file_get_contents($path), true);
    unset($data[$user_id]);
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Foydalanuvchi qadamini o'rnatish
 */
function setUserStep($user_id, $step) {
    $session = getUserSession($user_id);
    
    if (!$session) {
        $session = [
            'step' => $step,
            'lang' => 'uz',
            'data' => []
        ];
    } else {
        $session['step'] = $step;
    }
    
    saveUserSession($user_id, $session);
}

/**
 * Tilni o'rnatish
 */
function setUserLang($user_id, $lang) {
    $session = getUserSession($user_id);
    
    if (!$session) {
        $session = [
            'step' => 'city',
            'lang' => $lang,
            'data' => []
        ];
    } else {
        $session['lang'] = $lang;
    }
    
    saveUserSession($user_id, $session);
}

/**
 * Application ID yaratish
 */
function generateApplicationId() {
    $path = DATA_PATH . '/applications.json';
    
    if (!file_exists($path)) {
        return 1001;
    }
    
    $data = json_decode(file_get_contents($path), true);
    
    if (empty($data)) {
        return 1001;
    }
    
    $maxId = 0;
    foreach ($data as $app) {
        if ($app['id'] > $maxId) {
            $maxId = $app['id'];
        }
    }
    
    return $maxId + 1;
}

/**
 * Arizani saqlash
 */
function saveApplication($application) {
    $path = DATA_PATH . '/applications.json';
    
    if (!file_exists($path)) {
        $data = [];
    } else {
        $data = json_decode(file_get_contents($path), true);
    }
    
    $data[] = $application;
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Arizani olish
 */
function getApplication($id) {
    $path = DATA_PATH . '/applications.json';
    
    if (!file_exists($path)) {
        return null;
    }
    
    $data = json_decode(file_get_contents($path), true);
    
    foreach ($data as $app) {
        if ($app['id'] == $id) {
            return $app;
        }
    }
    
    return null;
}

/**
 * HR message ID ni yangilash
 */
function updateApplicationHRMessage($appId, $hrMessageId) {
    $path = DATA_PATH . '/applications.json';
    
    if (!file_exists($path)) {
        return;
    }
    
    $data = json_decode(file_get_contents($path), true);
    
    foreach ($data as &$app) {
        if ($app['id'] == $appId) {
            $app['hr_group_message_id'] = $hrMessageId;
            break;
        }
    }
    
    file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

/**
 * Vakansiyalarni yuklash
 */
function getVacancies() {
    $path = DATA_PATH . '/vacancies.json';
    
    if (!file_exists($path)) {
        return [];
    }
    
    return json_decode(file_get_contents($path), true);
}

/**
 * Aktiv vakansiyalarni olish
 */
function getActiveVacancies($city = null, $branch = null) {
    $vacancies = getVacancies();
    $active = array_filter($vacancies, function($v) {
        return isset($v['active']) && $v['active'] === true;
    });
    
    if ($city && $branch) {
        $active = array_filter($active, function($v) use ($city, $branch) {
            return $v['city'] === $city && $v['branch'] === $branch;
        });
    } elseif ($city) {
        $active = array_filter($active, function($v) use ($city) {
            return $v['city'] === $city;
        });
    }
    
    return array_values($active);
}

/**
 * Vakansiyani ID bo'yicha olish
 */
function getVacancyById($id) {
    $vacancies = getVacancies();
    
    foreach ($vacancies as $vac) {
        if ($vac['id'] == $id) {
            return $vac;
        }
    }
    
    return null;
}

/**
 * Unikal shaharlarni olish
 */
function getUniqueCities() {
    $vacancies = getVacancies();
    $cities = [];
    
    foreach ($vacancies as $vac) {
        if (!in_array($vac['city'], $cities)) {
            $cities[] = $vac['city'];
        }
    }
    
    return $cities;
}

/**
 * Shahar bo'yicha filiallarni olish
 */
function getBranchesByCity($city) {
    $vacancies = getVacancies();
    $branches = [];
    
    foreach ($vacancies as $vac) {
        if ($vac['city'] === $city && !in_array($vac['branch'], $branches)) {
            $branches[] = $vac['branch'];
        }
    }
    
    return $branches;
}

/**
 * Rasm faylini saqlash
 */
function savePhoto($user_id, $file_id) {
    global $bot_token;
    
    // Faylni Telegramdan yuklab olish
    $url = "https://api.telegram.org/bot{$bot_token}/getFile?file_id={$file_id}";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if (!isset($data['result']['file_path'])) {
        return false;
    }
    
    $filePath = $data['result']['file_path'];
    $downloadUrl = "https://api.telegram.org/file/bot{$bot_token}/{$filePath}";
    
    // Faylni yuklab olish
    $imageData = file_get_contents($downloadUrl);
    
    if (!$imageData) {
        return false;
    }
    
    // Saqlash
    $filename = "photo_{$user_id}_" . date('Y-m-d_H-i-s') . ".jpg";
    $savePath = UPLOADS_PATH . '/' . $filename;
    
    file_put_contents($savePath, $imageData);
    
    return $savePath;
}

/**
 * Audio faylini saqlash
 */
function saveAudio($user_id, $file_id) {
    global $bot_token;
    
    // Faylni Telegramdan yuklab olish
    $url = "https://api.telegram.org/bot{$bot_token}/getFile?file_id={$file_id}";
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if (!isset($data['result']['file_path'])) {
        return false;
    }
    
    $filePath = $data['result']['file_path'];
    $downloadUrl = "https://api.telegram.org/file/bot{$bot_token}/{$filePath}";
    
    // Faylni yuklab olish
    $audioData = file_get_contents($downloadUrl);
    
    if (!$audioData) {
        return false;
    }
    
    // Saqlash
    $filename = "file_{$user_id}_" . date('Y-m-d_H-i-s') . ".oga";
    $savePath = UPLOADS_PATH . '/' . $filename;
    
    file_put_contents($savePath, $audioData);
    
    return $savePath;
}

/**
 * Foydalanuvchi faylini olish
 */
function getUserFile($user_id, $type) {
    $files = scandir(UPLOADS_PATH);
    
    foreach ($files as $file) {
        if ($type === 'photo' && strpos($file, "photo_{$user_id}_") === 0) {
            return UPLOADS_PATH . '/' . $file;
        }
        if ($type === 'audio' && strpos($file, "file_{$user_id}_") === 0) {
            return UPLOADS_PATH . '/' . $file;
        }
    }
    
    return null;
}

/**
 * Yoshni hisoblash
 */
function calculateAge($birthDate) {
    if (empty($birthDate)) {
        return 'N/A';
    }
    
    $birth = DateTime::createFromFormat('d.m.Y', $birthDate);
    
    if (!$birth) {
        return 'N/A';
    }
    
    $today = new DateTime();
    $diff = $today->diff($birth);
    
    return $diff->y . ' yosh';
}

/**
 * Statusni tekshirish
 */
function checkStatus($chat_id, $user_id) {
    $path = DATA_PATH . '/applications.json';
    
    if (!file_exists($path)) {
        sendMessage($chat_id, "Arizalar topilmadi.");
        return;
    }
    
    $data = json_decode(file_get_contents($path), true);
    
    foreach ($data as $app) {
        if ($app['user_id'] == $user_id) {
            $statusText = getStatusText($app['status']);
            $text = "*Ariza holati:*\n\n";
            $text .= "ID: #{$app['id']}\n";
            $text .= "Vakansiya: {$app['vacancy_title']}\n";
            $text .= "Filial: {$app['branch']}\n";
            $text .= "Holat: {$statusText}\n";
            $text .= "Sana: {$app['submitted_at']}";
            
            sendMessage($chat_id, $text, null, 'Markdown');
            return;
        }
    }
    
    sendMessage($chat_id, "Sizda arizalar yo'q.");
}

/**
 * Status matni
 */
function getStatusText($status) {
    $texts = [
        'received' => '📩 Qabul qilindi',
        'reviewing' => '👀 Ko\'rib chiqilmoqda',
        'interview' => '📞 Intervyu belgilandi',
        'accepted' => '✅ Qabul qilindi',
        'rejected' => '❌ Rad etildi'
    ];
    
    return $texts[$status] ?? $status;
}

/**
 * Yordam xabari
 */
function sendHelp($chat_id, $user_id) {
    $text = "*JobsterATS - Yordam*\n\n";
    $text .= "Mavjud buyruqlar:\n";
    $text .= "/start - Botni qayta boshlash\n";
    $text .= "/help - Yordam\n";
    $text .= "/status - Ariza holatini tekshirish\n\n";
    $text .= "Qo'llab-quvvatlash: @support";
    
    sendMessage($chat_id, $text, null, 'Markdown');
}

?>
