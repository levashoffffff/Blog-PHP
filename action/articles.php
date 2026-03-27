<?php

$user = checkUser($pdo);

//Запрос pdo
$stmt = $pdo->prepare("SELECT * from articles WHERE author_id = ? ORDER BY id DESC");
$stmt->execute([$user['id']]);
$results = $stmt->fetchAll();

require_once 'templates/articles.php';