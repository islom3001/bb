<?php
/**
 * JobsterATS - Veb Forma Ariza
 * Pure PHP Applicant Tracking System
 * 
 * @version 1.0.0
 * @author Smartbox Enterprise Solutions
 */

// Konfiguratsiya
define('BASE_PATH', dirname(__DIR__));
define('DATA_PATH', BASE_PATH . '/data');
define('UPLOADS_PATH', BASE_PATH . '/uploads');
define('INCLUDES_PATH', BASE_PATH . '/includes');

require_once INCLUDES_PATH . '/functions.php';
require_once INCLUDES_PATH . '/languages.php';

$message = '';
$messageType = '';

// Formani yuborish
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ma'lumotlarni olish
    $fullName = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $birthDate = trim($_POST['birth_date'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $disability = $_POST['disability'] ?? '';
    $student = $_POST['student'] ?? '';
    $education = $_POST['education'] ?? '';
    $schedule = $_POST['schedule'] ?? '';
    $languages = trim($_POST['languages'] ?? '');
    $salary = trim($_POST['salary'] ?? '');
    $city = $_POST['city'] ?? '';
    $branch = $_POST['branch'] ?? '';
    $vacancyId = (int)($_POST['vacancy_id'] ?? 0);
    $offerAccepted = isset($_POST['offer_accepted']);
    
    // Validatsiya
    if (empty($fullName) || empty($phone) || empty($city) || empty($vacancyId)) {
        $message = "Barcha majburiy maydonlarni to'ldiring!";
        $messageType = 'error';
    } elseif (!$offerAccepted) {
        $message = "Oferta shartlariga rozilik berishingiz kerak!";
        $messageType = 'error';
    } else {
        // Rasm yuklash
        $photoPath = null;
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
            $allowedExt = ['jpg', 'jpeg', 'png'];
            
            if (in_array(strtolower($ext), $allowedExt)) {
                $filename = "photo_web_" . time() . "." . $ext;
                $savePath = UPLOADS_PATH . '/' . $filename;
                
                if (move_uploaded_file($_FILES['photo']['tmp_name'], $savePath)) {
                    $photoPath = $savePath;
                }
            }
        }
        
        // Application ID yaratish
        $appId = generateApplicationId();
        
        // Vakansiyani olish
        $vacancy = getVacancyById($vacancyId);
        
        // Ariza ma'lumotlari
        $application = [
            'id' => $appId,
            'user_id' => 0, // Veb forma uchun 0
            'source' => 'web',
            'language' => 'uz',
            'status' => 'received',
            'city' => $city,
            'branch' => $branch,
            'vacancy_id' => $vacancyId,
            'vacancy_title' => $vacancy['title']['uz'] ?? 'N/A',
            'full_name' => $fullName,
            'birth_date' => $birthDate,
            'address' => $address,
            'phone' => $phone,
            'gender' => $gender,
            'disability' => $disability,
            'student' => $student,
            'education' => $education,
            'schedule' => $schedule,
            'languages' => $languages,
            'salary' => $salary,
            'photo' => $photoPath ? 'uploads/' . basename($photoPath) : '',
            'audio' => '',
            'pdf_file' => '',
            'consent_timestamp' => time(),
            'offer_accepted' => $offerAccepted,
            'submitted_at' => date('Y-m-d H:i:s')
        ];
        
        // Arizani saqlash
        saveApplication($application);
        
        // PDF yaratish (agar FPDF mavjud bo'lsa)
        $pdfPath = '';
        if (file_exists(INCLUDES_PATH . '/../libs/fpdf/fpdf.php')) {
            require_once INCLUDES_PATH . '/pdf_generator.php';
            $data = [
                'full_name' => $fullName,
                'birth_date' => $birthDate,
                'phone' => $phone,
                'address' => $address,
                'gender' => $gender,
                'student' => $student,
                'disability' => $disability,
                'education' => $education,
                'schedule' => $schedule,
                'languages' => $languages,
                'salary' => $salary,
                'city' => $city,
                'branch' => $branch,
                'vacancy_title' => $vacancy['title']['uz'] ?? 'N/A'
            ];
            
            $pdfPath = generatePDF($appId, $data, 'uz', $photoPath);
            $application['pdf_file'] = 'uploads/' . basename($pdfPath);
            
            // Yangilash
            $path = DATA_PATH . '/applications.json';
            $data = json_decode(file_get_contents($path), true);
            
            foreach ($data as &$app) {
                if ($app['id'] == $appId) {
                    $app = $application;
                    break;
                }
            }
            
            file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }
        
        $message = "✅ Arizangiz muvaffaqiyatli qabul qilindi!\n\nAriza raqami: #{$appId}\n\nTez orada siz bilan bog'lanishamiz.";
        $messageType = 'success';
    }
}

// Vakansiyalarni yuklash
$cities = getUniqueCities();
$vacancies = getActiveVacancies();

?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JobsterATS - Ariza Topshirish</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        h1 {
            color: #333;
            margin-bottom: 10px;
            font-size: 28px;
        }
        
        .subtitle {
            color: #666;
            margin-bottom: 30px;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
        }
        
        input[type="text"],
        input[type="tel"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        input:focus,
        select:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .radio-group,
        .checkbox-group {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        
        .radio-option,
        .checkbox-option {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        input[type="radio"],
        input[type="checkbox"] {
            width: 20px;
            height: 20px;
        }
        
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .required {
            color: #e74c3c;
        }
        
        .file-input {
            border: 2px dashed #e0e0e0;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            cursor: pointer;
        }
        
        .offer-checkbox {
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📝 Ariza Topshirish</h1>
        <p class="subtitle">JobsterATS - Ishga qabul tizimi</p>
        
        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?>">
                <?php echo nl2br(htmlspecialchars($message)); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($messageType !== 'success'): ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Shahar <span class="required">*</span></label>
                <select name="city" required>
                    <option value="">Tanlang...</option>
                    <?php foreach ($cities as $city): ?>
                        <option value="<?php echo htmlspecialchars($city); ?>"><?php echo htmlspecialchars($city); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Filial <span class="required">*</span></label>
                <select name="branch" required>
                    <option value="">Tanlang...</option>
                    <?php
                    $branches = [];
                    foreach ($vacancies as $vac) {
                        if (!in_array($vac['branch'], $branches)) {
                            $branches[] = $vac['branch'];
                            echo '<option value="' . htmlspecialchars($vac['branch']) . '">' . htmlspecialchars($vac['branch']) . '</option>';
                        }
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Vakansiya <span class="required">*</span></label>
                <select name="vacancy_id" required>
                    <option value="">Tanlang...</option>
                    <?php foreach ($vacancies as $vac): ?>
                        <option value="<?php echo $vac['id']; ?>">
                            <?php echo htmlspecialchars($vac['title']['uz']); ?> (<?php echo htmlspecialchars($vac['branch']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>F.I.O. <span class="required">*</span></label>
                <input type="text" name="full_name" required placeholder="To'liq ismingizni kiriting">
            </div>
            
            <div class="form-group">
                <label>Telefon raqam <span class="required">*</span></label>
                <input type="tel" name="phone" required placeholder="+998 90 123 45 67">
            </div>
            
            <div class="form-group">
                <label>Tug'ilgan sana</label>
                <input type="text" name="birth_date" placeholder="dd.mm.yyyy (masalan: 15.05.1995)">
            </div>
            
            <div class="form-group">
                <label>Manzil</label>
                <textarea name="address" rows="2" placeholder="Yashash manzilingiz"></textarea>
            </div>
            
            <div class="form-group">
                <label>Jinsi</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" name="gender" value="👨‍🦱 Erkak" id="gender_male">
                        <label for="gender_male">Erkak</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="gender" value="👩‍🦰 Ayol" id="gender_female">
                        <label for="gender_female">Ayol</label>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Nogironlik</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" name="disability" value="✅ Ha" id="disability_yes">
                        <label for="disability_yes">Ha</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="disability" value="❌ Yo'q" id="disability_no" checked>
                        <label for="disability_no">Yo'q</label>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Talaba</label>
                <div class="radio-group">
                    <div class="radio-option">
                        <input type="radio" name="student" value="✅ Ha" id="student_yes">
                        <label for="student_yes">Ha</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" name="student" value="❌ Yo'q" id="student_no" checked>
                        <label for="student_no">Yo'q</label>
                    </div>
                </div>
            </div>
            
            <div class="form-group">
                <label>Ta'lim darajasi</label>
                <select name="education">
                    <option value="">Tanlang...</option>
                    <option value="Oliy">Oliy</option>
                    <option value="O'rta maxsus">O'rta maxsus</option>
                    <option value="Kollej">Kollej</option>
                    <option value="Akademik litsey">Akademik litsey</option>
                    <option value="Maktab">Maktab</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Ish jadvali</label>
                <select name="schedule">
                    <option value="">Tanlang...</option>
                    <option value="19:00 – 04:00">19:00 – 04:00</option>
                    <option value="08:00 – 17:00">08:00 – 17:00</option>
                    <option value="2/2">2/2</option>
                    <option value="To'liq stavka">To'liq stavka</option>
                </select>
            </div>
            
            <div class="form-group">
                <label>Tillar</label>
                <textarea name="languages" rows="2" placeholder="Masalan: Rus tili - o'rta, O'zbek tili - mukammal"></textarea>
            </div>
            
            <div class="form-group">
                <label>Kutilayotgan maosh</label>
                <input type="text" name="salary" placeholder="Masalan: 3-4 million so'm">
            </div>
            
            <div class="form-group">
                <label>Rasm (selfie)</label>
                <input type="file" name="photo" accept="image/*" class="file-input">
            </div>
            
            <div class="offer-checkbox">
                <div class="checkbox-option">
                    <input type="checkbox" name="offer_accepted" id="offer_accepted" required>
                    <label for="offer_accepted">
                        Oferta shartlariga roziman va shaxsiy ma'lumotlarimni qayta ishlashga ruxsat beraman. <span class="required">*</span>
                    </label>
                </div>
            </div>
            
            <button type="submit" class="btn">Arizani Yuborish</button>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
