<?php
include "config.php";
include "includes/functions.php";

// ------------------------
//  AJAX режим (fetch)
// ------------------------
if (isset($_GET['ajax'])) {

    $category = $_GET['category'] ?? 'all';
    $search   = trim($_GET['search'] ?? '');

    $sql = "SELECT * FROM faq WHERE 1";
    $params = [];

    if ($category !== 'all') {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }

    if ($search !== '') {
        $sql .= " AND (question LIKE :search OR answer LIKE :search)";
        $params[':search'] = "%$search%";
    }

    $sql .= " ORDER BY id DESC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $faq = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (!$faq) {
        echo "<p class='no-faq'>Ничего не найдено.</p>";
        exit;
    }

    foreach ($faq as $item) {
        ?>
        <div class="faq-item">
            <h3 class="faq-question"><?= htmlspecialchars($item['question']) ?></h3>
            <p class="faq-answer"><?= nl2br(htmlspecialchars($item['answer'])) ?></p>
            <div class="faq-tag"></div>
        </div>
        <?php
    }
    exit;
}

// ------------------------
//  Обычный вывод страницы
// ------------------------

include "includes/header.php";

// Получение категорий
$catStmt = $pdo->query("SELECT DISTINCT category FROM faq ORDER BY category ASC");
$dbCats  = $catStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<section class="faq-hero">
    <h1>Часто задаваемые вопросы</h1>
    <p>Здесь вы найдете ответы на самые популярные вопросы абитуриентов.</p>
</section>

<div class="faq-container">

    <!-- Поиск -->
    <div class="faq-search">
        <input type="text" id="searchInput" placeholder="Поиск...">
    </div>

    <!-- Категории -->
    <div class="faq-categories">
        <button class="cat-btn active" data-category="all">Все</button>

        <?php foreach ($dbCats as $cat): ?>
            <button class="cat-btn" data-category="<?= htmlspecialchars($cat) ?>">
                <?= htmlspecialchars($cat) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Список FAQ -->
    <section id="faqList">
        <p class="loading">Загрузка...</p>
    </section>

</div>


<script>
// ------------------------
//  Загрузка FAQ без перезагрузки
// ------------------------
function loadFAQ(category = "all", search = "") {
    fetch("faq.php?ajax=1&category=" + encodeURIComponent(category) + "&search=" + encodeURIComponent(search))
        .then(res => res.text())
        .then(html => {
            document.getElementById("faqList").innerHTML = html;
            setupToggle();
        });
}

// ------------------------
//  Составные элементы
// ------------------------
function setupToggle() {
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {
            btn.nextElementSibling.classList.toggle('open');
        });
    });
}

// Категории
document.querySelectorAll(".cat-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        document.querySelectorAll(".cat-btn").forEach(b => b.classList.remove("active"));
        btn.classList.add("active");

        loadFAQ(btn.dataset.category, document.getElementById("searchInput").value);
    });
});

// Поиск
document.getElementById("searchInput").addEventListener("input", () => {
    const activeCat = document.querySelector(".cat-btn.active").dataset.category;
    loadFAQ(activeCat, document.getElementById("searchInput").value);
});


function setupToggle() {
    document.querySelectorAll('.faq-question').forEach(btn => {
        btn.addEventListener('click', () => {
            // Находим соседний элемент с классом faq-answer внутри того же faq-item
            const faqItem = btn.closest('.faq-item');
            const answer = faqItem.querySelector('.faq-answer');
            if(answer) {
                // Переключаем видимость
                if(answer.style.display === "block") {
                    answer.style.display = "none";
                } else {
                    answer.style.display = "block";
                }
            }
        });
    });
}

// Первая загрузка
loadFAQ();


// Первая загрузка
loadFAQ();
</script>

<?php include "includes/footer.php"; ?>
