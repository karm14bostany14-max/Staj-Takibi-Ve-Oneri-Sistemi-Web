<?php
header('Content-Type: application/json; charset=utf-8');

require '../config/ai_config.php';
require '../config/db.php';

$message = trim($_POST['message'] ?? '');

if ($message === '') {
    echo json_encode(['reply' => 'Lütfen bir mesaj yazın.'], JSON_UNESCAPED_UNICODE);
    exit;
}

$lowerMessage = mb_strtolower($message, 'UTF-8');

function reply($text) {
    echo json_encode(['reply' => $text], JSON_UNESCAPED_UNICODE);
    exit;
}

function hasAny($text, $words) {
    foreach ($words as $word) {
        if (str_contains($text, mb_strtolower($word, 'UTF-8'))) {
            return true;
        }
    }
    return false;
}

/* =========================
   GENEL SAYILAR
========================= */

if (hasAny($lowerMessage, ['kaç şirket', 'kac sirket', 'kaç firma', 'kac firma', 'şirket sayısı'])) {
    $count = $db->query("SELECT COUNT(*) FROM companies WHERE status='approved'")->fetchColumn();
    reply("Sistemde şu anda {$count} onaylı şirket bulunmaktadır.");
}

if (hasAny($lowerMessage, ['kaç öğrenci', 'kac ogrenci', 'öğrenci sayısı', 'ogrenci sayisi'])) {
    $count = $db->query("SELECT COUNT(*) FROM users WHERE role='student'")->fetchColumn();
    reply("Sistemde toplam {$count} öğrenci bulunmaktadır.");
}

if (hasAny($lowerMessage, ['kaç başvuru', 'kac basvuru', 'başvuru sayısı', 'basvuru sayisi'])) {
    $count = $db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
    reply("Sistemde toplam {$count} staj başvurusu bulunmaktadır.");
}

/* =========================
   BAŞVURU DURUMLARI
========================= */

if (hasAny($lowerMessage, ['kabul edilen', 'kabul edildi', 'onaylanan başvuru'])) {
    $count = $db->query("SELECT COUNT(*) FROM applications WHERE status='Kabul Edildi'")->fetchColumn();
    reply("Şu anda {$count} başvuru kabul edilmiştir.");
}

if (hasAny($lowerMessage, ['reddedilen', 'reddedildi', 'ret edilen'])) {
    $count = $db->query("SELECT COUNT(*) FROM applications WHERE status='Reddedildi'")->fetchColumn();
    reply("Şu anda {$count} başvuru reddedilmiştir.");
}

if (hasAny($lowerMessage, ['beklemede', 'pending', 'onay bekliyor'])) {
    $count = $db->query("SELECT COUNT(*) FROM applications WHERE status='Beklemede'")->fetchColumn();
    reply("Şu anda {$count} başvuru beklemededir.");
}

/* =========================
   ONAYLI ŞİRKETLERİ GÖSTER
========================= */

if (hasAny($lowerMessage, ['şirketleri göster', 'sirketleri goster', 'firmaları göster', 'firmalari goster', 'onaylı şirketler'])) {

    $stmt = $db->query("
        SELECT company_name, field, location, description
        FROM companies
        WHERE status='approved'
        ORDER BY created_at DESC
        LIMIT 10
    ");

    $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$companies) {
        reply("Şu anda onaylı şirket bulunmamaktadır.");
    }

    $text = "Onaylı şirketler:\n\n";

    foreach ($companies as $c) {
        $text .= "• {$c['company_name']}\n";
        $text .= "Alan: {$c['field']}\n";
        $text .= "Konum: {$c['location']}\n\n";
    }

    reply($text);
}

/* =========================
   ALANA GÖRE ŞİRKET FİLTRELEME
========================= */

$fields = [
    'yazılım' => ['yazılım', 'software', 'bilgisayar', 'programlama'],
    'mimarlık' => ['mimarlık', 'mimarlik', 'architecture'],
    'mekatronik' => ['mekatronik', 'mechatronics'],
    'robotik' => ['robotik', 'robotics', 'robot'],
    'grafik' => ['grafik', 'tasarım', 'tasarim', 'design'],
    'pazarlama' => ['pazarlama', 'marketing'],
    'elektrik' => ['elektrik', 'elektronik'],
];

foreach ($fields as $mainField => $keywords) {
    if (hasAny($lowerMessage, $keywords)) {

        $stmt = $db->prepare("
            SELECT company_name, field, location
            FROM companies
            WHERE status='approved'
            AND (
                company_name LIKE ?
                OR field LIKE ?
                OR location LIKE ?
                OR description LIKE ?
            )
            ORDER BY created_at DESC
            LIMIT 10
        ");

        $search = "%{$mainField}%";
        $stmt->execute([$search, $search, $search, $search]);

        $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!$companies) {
            reply("{$mainField} alanında onaylı şirket bulunamadı.");
        }

        $text = ucfirst($mainField) . " alanına uygun şirketler:\n\n";

        foreach ($companies as $c) {
            $text .= "• {$c['company_name']}\n";
            $text .= "Alan: {$c['field']}\n";
            $text .= "Konum: {$c['location']}\n\n";
        }

        reply($text);
    }
}

/* =========================
   ŞEHRE / KONUMA GÖRE FİLTRELEME
========================= */

if (hasAny($lowerMessage, ['istanbul', 'ankara', 'izmir', 'bursa', 'antalya'])) {

    $cities = ['istanbul', 'ankara', 'izmir', 'bursa', 'antalya'];
    $city = '';

    foreach ($cities as $c) {
        if (str_contains($lowerMessage, $c)) {
            $city = $c;
            break;
        }
    }

    $stmt = $db->prepare("
        SELECT company_name, field, location
        FROM companies
        WHERE status='approved'
        AND location LIKE ?
        ORDER BY created_at DESC
        LIMIT 10
    ");

    $stmt->execute(["%{$city}%"]);
    $companies = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$companies) {
        reply(ucfirst($city) . " konumunda onaylı şirket bulunamadı.");
    }

    $text = ucfirst($city) . " konumundaki şirketler:\n\n";

    foreach ($companies as $c) {
        $text .= "• {$c['company_name']}\n";
        $text .= "Alan: {$c['field']}\n";
        $text .= "Konum: {$c['location']}\n\n";
    }

    reply($text);
}

/* =========================
   SON BAŞVURULAR
========================= */

if (hasAny($lowerMessage, ['son başvurular', 'son basvurular', 'başvuruları göster', 'basvurulari goster'])) {

    $stmt = $db->query("
        SELECT fullname, company_name, department, status, internship_start, internship_end
        FROM applications
        ORDER BY created_at DESC
        LIMIT 10
    ");

    $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$apps) {
        reply("Henüz başvuru bulunmamaktadır.");
    }

    $text = "Son başvurular:\n\n";

    foreach ($apps as $a) {
        $text .= "• {$a['fullname']}\n";
        $text .= "Şirket: {$a['company_name']}\n";
        $text .= "Bölüm: {$a['department']}\n";
        $text .= "Durum: {$a['status']}\n";
        $text .= "Tarih: {$a['internship_start']} - {$a['internship_end']}\n\n";
    }

    reply($text);
}

/* =========================
   BELİRLİ ÖĞRENCİ / BAŞVURU ARAMA
========================= */

if (hasAny($lowerMessage, ['başvurum', 'basvurum', 'durumum', 'başvuru durum'])) {

    $words = explode(' ', $message);
    $keyword = end($words);

    $stmt = $db->prepare("
        SELECT fullname, company_name, department, status, internship_start, internship_end
        FROM applications
        WHERE fullname LIKE ?
        OR email LIKE ?
        OR username LIKE ?
        ORDER BY created_at DESC
        LIMIT 5
    ");

    $search = "%{$keyword}%";
    $stmt->execute([$search, $search, $search]);

    $apps = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$apps) {
        reply("Bu bilgiyle başvuru bulunamadı. Lütfen ad, kullanıcı adı veya e-posta yazın.");
    }

    $text = "Başvuru bilgileri:\n\n";

    foreach ($apps as $a) {
        $text .= "• {$a['fullname']}\n";
        $text .= "Şirket: {$a['company_name']}\n";
        $text .= "Bölüm: {$a['department']}\n";
        $text .= "Durum: {$a['status']}\n";
        $text .= "Tarih: {$a['internship_start']} - {$a['internship_end']}\n\n";
    }

    reply($text);
}

/* =========================
   NASIL BAŞVURU YAPILIR
========================= */

if (hasAny($lowerMessage, ['başvuru nasıl', 'basvuru nasil', 'nasıl başvur', 'nasil basvur'])) {
    reply("Staj başvurusu yapmak için öğrenci hesabınızla giriş yapın. Daha sonra onaylı şirketlerden birini seçip başvuru formunu doldurun ve CV dosyanızı yükleyin.");
}

if (str_contains($lowerMessage, 'cv')) {
    reply("Başvuru sırasında CV dosyanızı PDF formatında yüklemeniz gerekir.");
}

/* =========================
   GEMINI FALLBACK
========================= */

$url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key=" . GEMINI_API_KEY;

$prompt = "
Sen Staj Pusulası adlı staj başvuru platformunun AI asistanısın.

Kısa, net ve Türkçe cevap ver.

Platform veritabanı tabloları:
- users: öğrenciler, şirket hesapları ve adminler
- companies: şirketler
- applications: staj başvuruları

Başvuru durumları:
- Beklemede
- Kabul Edildi
- Reddedildi

Şirket durumları:
- pending
- approved
- rejected

Kullanıcı sorusu:
{$message}
";

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $prompt]
            ]
        ]
    ]
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    curl_close($ch);
    reply("AI bağlantısında hata oluştu.");
}

curl_close($ch);

$result = json_decode($response, true);

$aiReply = $result['candidates'][0]['content']['parts'][0]['text']
    ?? "Şu anda cevap üretilemiyor.";

reply($aiReply);
?>