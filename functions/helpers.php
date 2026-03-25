<?php

function checkUser($pdo): array {
    if(empty($_SESSION['userId'])) {
        redirect('/?act=login');
    }
    $userId = (int)$_SESSION['userId'];

    //Запрос pdo на пользователя
    $stmt = $pdo->prepare("SELECT * from user WHERE id = ? LIMIT 1");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    if(!$user) {
        redirect('/?act=login');
    }

    return $user;
}

    function redirect(string $uri):void {
        header('Location: ' . $uri);
        die();
    }