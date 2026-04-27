<?php
/**
 * JobsterATS - PDF Generator (FPDF)
 * Pure PHP Applicant Tracking System
 * 
 * @version 1.0.0
 * @author Smartbox Enterprise Solutions
 */

require_once INCLUDES_PATH . '/../libs/fpdf/fpdf.php';

/**
 * PDF yaratish
 */
function generatePDF($appId, $data, $lang = 'uz', $photoPath = null, $audioPath = null) {
    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->AddPage();
    
    // Sarlavha
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'ARIZA MA\'LUMOTLARI', 0, 1, 'C');
    $pdf->Ln(5);
    
    // Ariza raqami
    $pdf->SetFont('Arial', '', 10);
    $pdf->Cell(0, 6, "Ariza raqami: #{$appId}", 0, 1, 'R');
    $pdf->Ln(3);
    
    // Rasm (agar mavjud bo'lsa)
    if ($photoPath && file_exists($photoPath)) {
        $pdf->Image($photoPath, 10, 35, 40, 50);
        $startY = 95;
    } else {
        $startY = 35;
    }
    
    // Jadval boshlash
    $pdf->SetXY(60, $startY);
    
    $pdf->SetFont('Arial', 'B', 11);
    
    // Ma'lumotlar
    $fields = [
        'F.I.O.' => $data['full_name'] ?? '',
        'Tug\'ilgan sana' => $data['birth_date'] ?? '',
        'Telefon' => $data['phone'] ?? '',
        'Manzil' => $data['address'] ?? '',
        'Jinsi' => $data['gender'] ?? '',
        'Talaba' => $data['student'] ?? '',
        'Nogironlik' => $data['disability'] ?? '',
        'Ta\'lim' => $data['education'] ?? '',
        'Ish jadvali' => $data['schedule'] ?? '',
        'Tillar' => $data['languages'] ?? '',
        'Kutilayotgan maosh' => $data['salary'] ?? ''
    ];
    
    $pdf->SetFont('Arial', '', 10);
    
    foreach ($fields as $label => $value) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 7, $label . ':', 1, 0, 'L');
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(80, 7, $value, 1, 'L');
        $pdf->SetX(60);
    }
    
    // Vakansiya ma'lumotlari
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'B', 11);
    $pdf->Cell(0, 8, 'VAKANSIYA MA\'LUMOTLARI', 0, 1, 'L');
    
    $vacancyFields = [
        'Shahar' => $data['city'] ?? '',
        'Filial' => $data['branch'] ?? '',
        'Vakansiya' => $data['vacancy_title'] ?? ''
    ];
    
    $pdf->SetFont('Arial', '', 10);
    
    foreach ($vacancyFields as $label => $value) {
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(50, 7, $label . ':', 1, 0, 'L');
        $pdf->SetFont('Arial', '', 10);
        $pdf->MultiCell(80, 7, $value, 1, 'L');
        $pdf->SetX(60);
    }
    
    // Audio fayl (agar mavjud bo'lsa)
    if ($audioPath) {
        $pdf->Ln(5);
        $pdf->SetFont('Arial', 'B', 11);
        $pdf->Cell(0, 8, 'AUDIO XABAR', 0, 1, 'L');
        
        $pdf->SetFont('Arial', '', 10);
        $audioName = basename($audioPath);
        $pdf->Cell(0, 7, "Fayl: {$audioName}", 1, 1, 'L');
    }
    
    // Oferta roziligi
    $pdf->Ln(10);
    $pdf->SetFont('Arial', 'I', 9);
    $pdf->MultiCell(0, 6, "Oferta shartlariga rozilik bildirilgan. Shaxsiy ma'lumotlarni qayta ishlashga ruxsat berilgan.", 0, 'L');
    
    // Sana va imzo
    $pdf->Ln(15);
    $pdf->SetFont('Arial', '', 10);
    
    $currentDate = date('d.m.Y H:i');
    $pdf->Cell(90, 8, "Sana: {$currentDate}", 0, 0, 'L');
    $pdf->Cell(90, 8, "Imzo: _________________", 0, 1, 'R');
    
    // QR Code (ixtiyoriy)
    global $base_url;
    if (isset($base_url)) {
        $qrUrl = "{$base_url}/public/status.php?id={$appId}";
        
        $pdf->Ln(10);
        $pdf->SetFont('Arial', 'I', 8);
        $pdf->Cell(0, 5, "Statusni tekshirish: {$qrUrl}", 0, 1, 'C');
    }
    
    // Footer
    $pdf->SetY(-20);
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(0, 5, 'JobsterATS - Smartbox Enterprise Solutions', 0, 1, 'C');
    $pdf->Cell(0, 5, "Generatsiya qilindi: " . date('d.m.Y H:i:s'), 0, 1, 'C');
    
    // Faylni saqlash
    $filename = "application_{$appId}.pdf";
    $savePath = UPLOADS_PATH . '/' . $filename;
    
    $pdf->Output('F', $savePath);
    
    return $savePath;
}

/**
 * Oddiy PDF yaratish (test uchun)
 */
function createTestPDF($text = 'Test PDF') {
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(40, 10, $text);
    
    $filename = 'test_' . time() . '.pdf';
    $savePath = UPLOADS_PATH . '/' . $filename;
    
    $pdf->Output('F', $savePath);
    
    return $savePath;
}

?>
