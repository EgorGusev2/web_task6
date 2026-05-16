<?php
// includes/functions.php
require_once 'db.php';

// Получение всех языков
function getAllLanguages() {
    global $db;
    return $db->query("SELECT * FROM programming_language ORDER BY name")->fetchAll();
}

// Получение языков пользователя
function getUserLanguages($userId) {
    global $db;
    $stmt = $db->prepare("SELECT pl.name FROM application_language al JOIN programming_language pl ON al.language_id = pl.id WHERE al.application_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_COLUMN);
}

// Получение статистики по языкам
function getLanguageStats() {
    global $db;
    return $db->query("
        SELECT pl.name, COUNT(al.language_id) as count 
        FROM programming_language pl
        LEFT JOIN application_language al ON pl.id = al.language_id
        GROUP BY pl.id, pl.name
        ORDER BY count DESC
    ")->fetchAll();
}

// Проверка авторизации администратора
function checkAdminAuth() {
    if (empty($_SERVER['PHP_AUTH_USER']) || empty($_SERVER['PHP_AUTH_PW'])) {
        return false;
    }
    
    global $db;
    $stmt = $db->prepare("SELECT password_hash FROM admins WHERE login = ?");
    $stmt->execute([$_SERVER['PHP_AUTH_USER']]);
    $admin = $stmt->fetch();
    
    return $admin && md5($_SERVER['PHP_AUTH_PW']) == $admin['password_hash'];
}
?>