<?php include "config.php"; ?>
<?php include "includes/header.php"; ?>

<section class="hero">
    <div class="hero-content">
        <h1>Интеллектуальный модуль «Приёмная комиссия»</h1>
        <p>Современный чат-бот, который помогает абитуриентам получить полную и актуальную информацию о поступлении в вуз.</p>

        <a href="/chat.php" class="btn-primary">Попробовать чат-бота</a>
    </div>
</section>

<section class="features">
    <h2>Что умеет чат-бот?</h2>

    <div class="features-grid">
        <div class="feature-item">
            <h3>Ответы на частые вопросы</h3>
            <p>Бот отвечает на вопросы о сроках приёма документов, необходимых бумагах и правилах поступления.</p>
        </div>

        <div class="feature-item">
            <h3>Подбор специальности</h3>
            <p>На основе баллов ЕНТ и интересов бот предлагает подходящие направления подготовки.</p>
        </div>

        <div class="feature-item">
            <h3>Информирование о статусе</h3>
            <p>Пользователь может узнать статус подачи документов и получить уведомления.</p>
        </div>

        <div class="feature-item">
            <h3>Обратная связь</h3>
            <p>Если вопрос сложный, бот соединит абитуриента с оператором.</p>
        </div>
    </div>
</section>

<section class="scenario">
    <h2>Как работает чат-бот?</h2>

    <div class="scenario-steps">
        <div class="step">
            <span>1</span>
            <p>Пользователь задаёт вопрос в свободной форме.</p>
        </div>

        <div class="step">
            <span>2</span>
            <p>Модуль NLP анализирует текст и определяет запрос.</p>
        </div>

        <div class="step">
            <span>3</span>
            <p>База знаний предоставляет нужную информацию.</p>
        </div>

        <div class="step">
            <span>4</span>
            <p>Бот формирует ответ и отправляет пользователю.</p>
        </div>
    </div>
</section>

<section class="structure">
    <h2>Структура интеллектуального модуля</h2>

    <div class="structure-grid">
        <div class="structure-item">
            <h3>Интерфейс пользователя</h3>
            <p>Telegram-бот, Web-чат или мобильное приложение.</p>
        </div>

        <div class="structure-item">
            <h3>Модуль обработки запросов</h3>
            <p>Определяет намерение, извлекает данные, анализирует сообщение.</p>
        </div>

        <div class="structure-item">
            <h3>База знаний</h3>
            <p>Хранит FAQ, правила приёма, список специальностей и документы.</p>
        </div>

        <div class="structure-item">
            <h3>Модуль формирования ответов</h3>
            <p>Генерирует ответы на основе логики и NLP-модели.</p>
        </div>
    </div>
</section>

<section class="results">
    <h2>Ожидаемые результаты внедрения</h2>

    <ul class="results-list">
        <li>Снижение нагрузки на сотрудников приёмной комиссии</li>
        <li>Повышение скорости и точности ответов</li>
        <li>Упрощение взаимодействия абитуриентов с вузом</li>
        <li>Возможность дальнейшей автоматизации процессов</li>
    </ul>

    <a href="/chat.php" class="btn-primary">Начать общение с ботом</a>
</section>

<?php include "includes/footer.php"; ?>
