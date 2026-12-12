<?php

$host = "sql102.infinityfree.com";
$dbname = "if0_43634906_automarket";
$username = "if0_43634906";
$password = "WfDPzm70j2T";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Дерекқорға қосылу қатесі. Код: " . 
        htmlspecialchars((string)$e->getCode()));
}