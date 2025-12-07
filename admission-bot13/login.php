<?php
session_start();
require_once "config.php";

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!$email || !$password) {
        $error = "Введите email и пароль.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM applicants WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            header("Location: index.php");
            exit;
        } else {
            $error = "Неверный email или пароль.";
        }
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Вход в систему — Приёмная комиссия</title>
<link rel="stylesheet" href="css/form_login_registr.css">
</head>
<body>

<div class="login-page">
    <div class="login-box">
        <h2>Вход в систему</h2>

        <?php if($error): ?>
        <p class="error-message"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <form method="POST">
            <label>Email:
                <input type="email" name="email" placeholder="Введите email" required>
            </label>
            <label>Пароль:
                <input type="password" name="password" placeholder="Введите пароль" required>
            </label>
            <button type="submit">Войти</button>
        </form>

        <p class="register-link">Нет аккаунта? <a href="register.php">Зарегистрируйтесь</a></p>
        <p class="back-home"><a href="index.php">Вернуться на главную</a></p>
    </div>
</div>

</body>
</html>
