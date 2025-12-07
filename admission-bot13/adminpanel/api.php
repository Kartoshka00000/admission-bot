<?php
header("Content-Type: application/json");
$input = json_decode(file_get_contents("php://input"), true);

require_once __DIR__ . '/../config.php';


// Действие
$action = $input["action"] ?? "";
$table  = $input["table"] ?? "";

if (!$table) {
    echo json_encode(["success" => false, "message" => "Не указана таблица"]);
    exit;
}

// Получаем список колонок
$cols = $pdo->query("DESCRIBE `$table`")->fetchAll(PDO::FETCH_COLUMN);

// UPDATE
if ($action === "update") {
    $id = $input["id"] ?? 0;
    unset($input["table"], $input["action"], $input["id"]);

    $set = [];
    foreach ($input as $col => $val) {
        if (in_array($col, $cols)) $set[] = "`$col` = :$col";
    }

    $sql = "UPDATE `$table` SET ".implode(",", $set)." WHERE `$cols[0]` = :id";
    $stmt = $pdo->prepare($sql);
    $input["id"] = $id;

    try {
        $stmt->execute($input);
        echo json_encode(["success" => true, "message" => "Запись обновлена"]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
    exit;
}

// DELETE
if ($action === "delete") {
    $id = $input["id"];

    $sql = "DELETE FROM `$table` WHERE `$cols[0]` = :id";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute(["id" => $id]);
        echo json_encode(["success" => true]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
    exit;
}

// INSERT
if ($action === "insert") {
    unset($input["table"], $input["action"]);

    $fields = array_keys($input);
    $place  = array_map(fn($x) => ":$x", $fields);

    $sql = "INSERT INTO `$table` (`".implode("`,`", $fields)."`) VALUES (".implode(",", $place).")";
    $stmt = $pdo->prepare($sql);

    try {
        $stmt->execute($input);
        echo json_encode(["success" => true, "id" => $pdo->lastInsertId()]);
    } catch (PDOException $e) {
        echo json_encode(["success" => false, "message" => $e->getMessage()]);
    }
    exit;
}

echo json_encode(["success" => false, "message" => "Неизвестное действие"]);
