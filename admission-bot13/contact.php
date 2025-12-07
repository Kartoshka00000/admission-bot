<?php
include "config.php";
include "includes/header.php";
?>

<!-- HERO -->
<section class="faq-hero">
    <h1>Контакты</h1>
    <p>Свяжитесь с приёмной комиссией — мы поможем с любыми вопросами о поступлении.</p>
</section>

<div class="faq-container">

    <!-- Контактные данные -->
    <section class="contact-info">
        <h2>Наши контактные данные</h2>

        <div class="contact-grid">

            <div class="contact-card">
                <h3>📍 Адрес</h3>
                <p>г. Алматы, ул. Университетская 12</p>
            </div>

            <div class="contact-card">
                <h3>📞 Телефон</h3>
                <p><a href="tel:+77270000000">+7 (727) 000-00-00</a></p>
            </div>

            <div class="contact-card">
                <h3>✉ Email</h3>
                <p><a href="mailto:admission@example.kz">admission@example.kz</a></p>
            </div>

            <div class="contact-card">
                <h3>⏰ Время работы</h3>
                <p>Пн–Пт: 09:00 – 18:00<br>Сб: 10:00 – 15:00</p>
            </div>

        </div>
    </section>

    <!-- Карта -->
    <section class="contact-map">
        <h2>Мы на карте</h2>

        <div class="map-box">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2669.676!2d76.945!3d43.238!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDPCsDE0JzE2LjUiTiA3NsKwNTYnNDIuMiJF!5e0!3m2!1sru!2skz!4v000000000"
                width="100%"
                height="300"
                style="border:0;"
                allowfullscreen=""
                loading="lazy">
            </iframe>
        </div>
    </section>

    <!-- Форма обратной связи -->
    <section class="contact-form">
        <h2>Форма обратной связи</h2>
        <p>Оставьте сообщение, и мы свяжемся с вами в ближайшее время.</p>

        <form action="send_message.php" method="POST" class="form-box">
            <input type="text" name="name" placeholder="Ваше имя" required>
            <input type="email" name="email" placeholder="Ваш Email" required>
            <textarea name="message" placeholder="Ваше сообщение..." required></textarea>

            <button type="submit" class="contact-btn">Отправить</button>
        </form>
    </section>

</div>

<?php include "includes/footer.php"; ?>
