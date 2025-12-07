<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Приёмная комиссия — Чат-бот</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/faq.css">
    <link rel="stylesheet" href="css/chat.css">
</head>
<body>

<header>
    <h1>Чат-бот «Приёмная комиссия»</h1>

    <nav>
        <a href="index.php">Главная</a>
        <a href="faq.php">FAQ</a>
        <a href="specialties.php">Специальности</a>
        <a href="chat.php">Чат-бот</a>
        <a href="contact.php">Контакты</a>
    </nav>

    <div class="auth-buttons">
        <?php
        session_start();
        if (isset($_SESSION['full_name'])) {
            echo '<span class="user-name">' . htmlspecialchars($_SESSION['full_name']) . '</span>';
            echo '<a href="login.php?logout=1" class="btn-auth">Выйти</a>';
        } else {
            echo '<a href="login.php" class="btn-auth">Войти</a>';
            echo '<a href="register.php" class="btn-auth btn-register">Регистрация</a>';
        }
        ?>
    </div>
</header>


<main>
