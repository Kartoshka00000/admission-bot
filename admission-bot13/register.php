<?php
session_start();
require_once "config.php";

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $birth_date = $_POST['birth_date'] ?? null;
    $exam_score = $_POST['exam_score'] ?? null;

    if (!$full_name || !$email || !$password) {
        $message = "ФИО, Email и пароль обязательны.";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("
                INSERT INTO applicants 
                (full_name, email, password_hash, phone, birth_date, exam_score, created_at)
                VALUES 
                (:full_name, :email, :password_hash, :phone, :birth_date, :exam_score, NOW())
            ");
            $stmt->execute([
                ':full_name' => $full_name,
                ':email' => $email,
                ':password_hash' => $password_hash,
                ':phone' => $phone,
                ':birth_date' => $birth_date,
                ':exam_score' => $exam_score
            ]);
            $message = "Регистрация прошла успешно! Теперь вы можете войти.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Пользователь с таким Email уже зарегистрирован.";
            } else {
                $message = "Ошибка базы данных: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Регистрация абитуриента</title>
<link rel="stylesheet" href="css/form_login_registr.css">
</head>
<body>

<div class="login-page">
    <div class="login-box">
        <h2>Регистрация абитуриента</h2>

        <?php if($message): ?>
        <p class="error-message"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>ФИО:
                <input type="text" name="full_name" placeholder="Введите ФИО" required>
            </label>

            <label>Email:
                <input type="email" name="email" placeholder="Введите email" required>
            </label>

            <label>Пароль:
                <input type="password" name="password" placeholder="Введите пароль" required>
            </label>

            <label>Телефон:
                <input type="text" name="phone" placeholder="Введите телефон">
            </label>

            <label>Дата рождения:
                <input type="date" name="birth_date">
            </label>

            <label>Баллы ЕНТ:
                <input type="number" name="exam_score" min="0" max="140">
            </label>

            <button type="submit">Зарегистрироваться</button>
        </form>

        <p class="register-link">Уже есть аккаунт? <a href="login.php">Войти</a></p>
        <p class="back-home"><a href="index.php">Вернуться на главную</a></p>
    </div>
</div>

</body>
</html>
