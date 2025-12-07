<?php 
include "config.php";
include "includes/functions.php";

// ------------------------
// AJAX режим для поиска и фильтрации
// ------------------------
if (isset($_GET['ajax'])) {
    $search = trim($_GET['search'] ?? '');
    $score  = intval($_GET['score'] ?? 0);

    $sql = "SELECT * FROM specialties WHERE 1";
    $params = [];

    if ($search !== '') {
        $sql .= " AND name LIKE :search";
        $params[':search'] = "%$search%";
    }

    if ($score > 0) {
        $sql .= " AND min_score = :score";
        $params[':score'] = $score;
    }

    $sql .= " ORDER BY id ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $specs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$specs) {
        echo "<p class='no-faq'>Ничего не найдено.</p>";
        exit;
    }

    foreach ($specs as $s) {
        ?>
        <div class="faq-item s-item">
            <h3 class="faq-question"><?= htmlspecialchars($s['name']) ?></h3>
            <div class="faq-answer">
                <p><strong>Минимальный балл:</strong> <?= $s['min_score'] ?></p>
                <p><strong>Описание:</strong><br><?= nl2br(htmlspecialchars($s['description'] ?? 'Описание пока не добавлено.')) ?></p>
                <p><strong>Востребованность:</strong><br>
                    <?php
                        $rate = intval($s['demand'] ?? 3);
                        echo str_repeat("⭐", $rate) . str_repeat("☆", 5 - $rate);
                    ?>
                </p>
                <p><strong>Типичные предметы:</strong><br><?= htmlspecialchars($s['subjects'] ?? 'Не указано.') ?></p>
            </div>
            <div class="faq-tag"></div>
        </div>
        <?php
    }
    exit;
}

// ------------------------
// Обычный вывод страницы
// ------------------------
include "includes/header.php";
?>

<section class="faq-hero">
    <h1>Специальности</h1>
    <p>Выберите направление обучения и узнайте, какие специальности подходят под ваши баллы</p>
</section>

<div class="faq-container">

    <!-- Поиск -->
    <div class="faq-search">
        <input type="text" id="searchInput" placeholder="Поиск специальности...">
    </div>

    <!-- Фильтр по баллам -->
    <div class="faq-categories score-filter">
    <input type="number" id="scoreInput" placeholder="Введите балл" min="0" max="100">
    <button id="scoreBtn">Применить</button>
</div>

    <!-- Список специальностей -->
    <section id="specList">
        <p class="loading">Загрузка...</p>
    </section>

</div>



<script>
// ------------------------
// Загрузка специальностей через AJAX
// ------------------------
function loadSpecialties(score = 0, search = "") {
    fetch("specialties.php?ajax=1&score=" + score + "&search=" + encodeURIComponent(search))
        .then(res => res.text())
        .then(html => {
            document.getElementById("specList").innerHTML = html;
            setupToggle();
        });
}

// ------------------------
// Раскрытие описания специальности
// ------------------------
function setupToggle() {
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {
            const answer = btn.nextElementSibling;
            if (answer.style.display === "block") {
                answer.style.display = "none";
            } else {
                answer.style.display = "block";
            }
        });
    });
}

// ------------------------
// Поиск по названию
// ------------------------
document.getElementById("searchInput").addEventListener("input", () => {
    const search = document.getElementById("searchInput").value;
    const score = parseInt(document.getElementById("scoreInput").value) || 0;
    loadSpecialties(score, search);
});

// ------------------------
// Фильтр по конкретным баллам
// ------------------------
document.getElementById("scoreBtn").addEventListener("click", () => {
    const search = document.getElementById("searchInput").value;
    const score = parseInt(document.getElementById("scoreInput").value) || 0;
    loadSpecialties(score, search);
});

// ------------------------
// Первая загрузка
// ------------------------
loadSpecialties();
</script>

<?php include "includes/footer.php"; ?>
