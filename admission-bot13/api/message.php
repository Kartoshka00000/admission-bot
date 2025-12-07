<?php
header("Content-Type: application/json");
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

require_once "../config.php";

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['reply' => 'Вы должны войти в систему, чтобы пользоваться ботом.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$data = json_decode(file_get_contents("php://input"), true);

// =========================================================
// 1. ОБРАБОТКА ВЫБОРА СПЕЦИАЛЬНОСТИ
// =========================================================
if (!empty($data['specialty_id'])) {
    try {
        $specialty_id = intval($data['specialty_id']);
        
        $stmt = $pdo->prepare("SELECT name FROM specialties WHERE id = ?");
        $stmt->execute([$specialty_id]);
        $spec = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$spec) {
            echo json_encode(['reply' => 'Ошибка: специальность не найдена.']);
            exit;
        }

        // Добавление заявки в таблицу applications
        $stmt = $pdo->prepare("
            INSERT INTO applications (applicant_id, specialty_id, status, created_at)
            VALUES (?, ?, 'pending', NOW())
        ");
        $stmt->execute([$user_id, $specialty_id]);

        // Логирование в chat_history
        $stmtHistory = $pdo->prepare("
            INSERT INTO chat_history (user_id, role, message, model, tokens_used, created_at)
            VALUES (?, ?, ?, ?, ?, NOW())
        ");
        $stmtHistory->execute([$user_id, 'user', "Выбор специальности: ".$spec['name'], 'system', 0]);
        $stmtHistory->execute([$user_id, 'bot', "Заявка отправлена. Вы выбрали специальность: ".$spec['name'], 'system', 0]);

        echo json_encode([
            'reply' => "Заявка успешно добавлена! Вы выбрали специальность: ".$spec['name']
        ]);
        exit;

    } catch (Exception $e) {
        error_log("Ошибка при выборе специальности: " . $e->getMessage());
        echo json_encode(['reply' => 'Ошибка сервера при выборе специальности']);
        exit;
    }
}

// =========================================================
// 2. ОБРАБОТКА ВОПРОСА ОТ ПОЛЬЗОВАТЕЛЯ
// =========================================================
$userMessage = trim($data['message'] ?? "");

if (!$userMessage) {
    echo json_encode(['reply' => 'Пустой запрос']);
    exit;
}

// Загрузка специальностей для AI
$stmt = $pdo->query("SELECT id, name, description, min_score, duration_years, subjects, demand FROM specialties");
$specialties = $stmt->fetchAll(PDO::FETCH_ASSOC);

// История заявок пользователя
$stmt2 = $pdo->prepare("
    SELECT s.name, a.created_at 
    FROM applications a 
    JOIN specialties s ON s.id = a.specialty_id
    WHERE applicant_id = ?
");
$stmt2->execute([$user_id]);
$history = $stmt2->fetchAll(PDO::FETCH_ASSOC);

// =========================================================
// 3. СИСТЕМНЫЙ ПРОМПТ
// =========================================================
$systemPrompt = "
Ты — чат-бот приёмной комиссии. 
Обязанности:
- Помогать абитуриенту.
- Рассказывать о специальностях.
- Если пользователь хочет выбрать специальность — обязательно скажи:
  'После выбора специальности будет создана заявка и отправлена в таблицу кандидатов.'
- Если нужно вывести список специальностей — добавь в конце ответа строку #SHOW_SPECIALTIES

Данные: ".json_encode([
    'specialties' => $specialties,
    'history' => $history
], JSON_UNESCAPED_UNICODE);

// =========================================================
// 4. ЗАПРОС К DEEPSEEK (БЕСПЛАТНЫЙ)
// =========================================================
$payload = [
    "model" => "deepseek-chat",
    "messages" => [
        ["role" => "system", "content" => $systemPrompt],
        ["role" => "user", "content" => $userMessage]
    ]
];

// Используй свой бесплатный ключ DeepSeek
$apiKey = "sk-da3542e32d994a7aaef7e8aeea3879f5"; // <- небольшой ключ для теста

$ch = curl_init("https://api.deepseek.com/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer $apiKey"
    ],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    $reply = "Ошибка CURL: $error";
} else {
    $json = json_decode($response, true);
    if (!isset($json['choices'][0]['message']['content'])) {
        error_log("Ошибка DeepSeek: " . $response);
        $reply = "Ошибка AI или ключ недействителен";
    } else {
        $reply = $json['choices'][0]['message']['content'];
    }
}

// =========================================================
// 5. ЛОГИРОВАНИЕ ИСТОРИИ
// =========================================================
$stmtHistory = $pdo->prepare("
    INSERT INTO chat_history (user_id, role, message, model, tokens_used, created_at)
    VALUES (?, ?, ?, ?, ?, NOW())
");
$stmtHistory->execute([$user_id, 'user', $userMessage, 'deepseek-chat', 0]);
$stmtHistory->execute([$user_id, 'bot', $reply, 'deepseek-chat', 0]);

// =========================================================
// 6. ОПРЕДЕЛЕНИЕ, НУЖНО ЛИ ПОКАЗЫВАТЬ СПЕЦИАЛЬНОСТИ
// =========================================================
$show = false;
if (str_contains($reply, "#SHOW_SPECIALTIES")) {
    $reply = str_replace("#SHOW_SPECIALTIES", "", $reply);
    $show = true;
}

// =========================================================
// 7. ОТПРАВКА JSON-КЛИЕНТУ
// =========================================================
echo json_encode([
    'reply' => $reply,
    'specialties' => $show ? $specialties : null
], JSON_UNESCAPED_UNICODE);
?>
