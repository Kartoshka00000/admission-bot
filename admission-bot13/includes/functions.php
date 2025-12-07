<?php

function getFAQ($pdo) {
    $stmt = $pdo->query("SELECT * FROM faq ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getSpecialties($pdo) {
    $stmt = $pdo->query("SELECT * FROM specialties ORDER BY id DESC");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
