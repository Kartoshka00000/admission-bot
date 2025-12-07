<?php
require_once __DIR__ . '/../config.php';


// Получаем список таблиц БД
$stmt = $pdo->query("SHOW TABLES");
$all_tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

$table = $_GET['table'] ?? $all_tables[0];

// Защита — только существующие таблицы
if (!in_array($table, $all_tables)) {
    $table = $all_tables[0];
}

// Получаем столбцы
$stmtCols = $pdo->query("DESCRIBE `$table`");
$columns = $stmtCols->fetchAll(PDO::FETCH_COLUMN);

// --- ФИЛЬТРАЦИЯ ---
$where = [];
$params = [];
foreach ($columns as $col) {
    if (!empty($_GET[$col])) {
        $where[] = "`$col` LIKE :$col";
        $params[":$col"] = "%" . $_GET[$col] . "%";
    }
}

$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : "";
$sql = "SELECT * FROM `$table` $whereSQL";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<link rel="stylesheet" href="admin.css">
<title>Админ панель — <?= htmlspecialchars($table) ?></title>


</head>
<body>

<div class="wrapper">
    
    <div class="sidebar">
        <h2>Таблицы</h2>
        <?php foreach ($all_tables as $t): ?>
            <a href="?table=<?= $t ?>" <?= ($t == $table ? "class='active'" : "") ?>>
                <?= $t ?>
            </a>
        <?php endforeach; ?>
    </div>

    <main class="content">

        <h1>Таблица: <?= $table ?></h1>

        <h3>Фильтр</h3>
        <form method="GET">
            <input type="hidden" name="table" value="<?= $table ?>">
            <table>
                <tr>
                <?php foreach ($columns as $col): ?>
                    <td>
                        <input type="text" name="<?= $col ?>" placeholder="<?= $col ?>"
                               value="<?= htmlspecialchars($_GET[$col] ?? '') ?>">
                    </td>
                <?php endforeach; ?>
                    <td><button type="submit">Фильтр</button></td>
                </tr>
            </table>
        </form>

        <h2>Данные</h2>

        <table>
            <thead>
                <tr>
                    <?php foreach ($columns as $col): ?>
                        <th><?= $col ?></th>
                    <?php endforeach; ?>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>

            <?php foreach ($rows as $row): ?>
                <tr data-id="<?= $row[$columns[0]] ?>">
                    <?php foreach ($columns as $col): ?>
                        <td contenteditable="true" data-column="<?= $col ?>">
                            <?= htmlspecialchars($row[$col]) ?>
                        </td>
                    <?php endforeach; ?>

                    <td>
                        <button class="save-btn">💾</button>
                        <button class="delete-btn">🗑</button>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>

        <h3>Добавить запись</h3>
        <form id="add-form">
            <table class="add-table"><tr>
            <?php foreach ($columns as $col): if ($col == 'id') continue; ?>
                <td>
                    <?= $col ?><br>
                    <input name="<?= $col ?>">
                </td>
            <?php endforeach; ?>
                <td><button type="submit">Добавить</button></td>
            </tr></table>
        </form>

    </main>
</div>

<script>
const table = "<?= $table ?>";

document.querySelectorAll(".save-btn").forEach(btn => {
    btn.onclick = () => {
        const tr = btn.closest("tr");
        const id = tr.dataset.id;
        let data = {action:"update", table, id};

        tr.querySelectorAll("td[contenteditable]").forEach(td => {
            data[td.dataset.column] = td.innerText;
        });

        fetch("api.php", {
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify(data)
        }).then(r => r.json()).then(r => alert(r.message));
    };
});

document.querySelectorAll(".delete-btn").forEach(btn => {
    btn.onclick = () => {
        if (!confirm("Удалить?")) return;

        const tr = btn.closest("tr");
        const id = tr.dataset.id;

        fetch("api.php", {
            method:"POST",
            headers:{"Content-Type":"application/json"},
            body:JSON.stringify({action:"delete", table, id})
        }).then(r => r.json()).then(r => {
            if (r.success) tr.remove();
            else alert(r.message);
        });
    };
});

document.getElementById("add-form").onsubmit = e => {
    e.preventDefault();
    let data = {action:"insert", table};

    new FormData(e.target).forEach((v,k) => data[k] = v);

    fetch("api.php", {
        method:"POST",
        headers:{"Content-Type":"application/json"},
        body:JSON.stringify(data)
    }).then(r => r.json()).then(r => {
        alert("Добавлено");
        location.reload();
    });
};
</script>

</body>
</html>
