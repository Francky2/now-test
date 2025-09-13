<?php
$pdo = new PDO('mysql:host=localhost;dbname=matchmaking;charset=utf8mb4', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function cleanInput($data) {
    return htmlspecialchars(trim($data));
}
