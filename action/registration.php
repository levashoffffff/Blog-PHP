<?php
    require_once 'templates/header.php';
    require_once 'templates/menu.php';

    if(count($_POST) > 0) {
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        $password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO user SET email = ?, password = ?");
        $stmt->execute([$email, $password]);

        redirect('/?act=login');
    }









/*     if(count($_POST) > 0) {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;
    $password2 = $_POST['password2'] ?? null;

    $password = password_hash($password, PASSWORD_DEFAULT);

    //Запрос pdo
    $stmt = $pdo->prepare("INSERT INTO user SET email = ?, password = ?");
    $stmt->execute([$email, $password]);

    sendEmail('Регистрация прошла успешно', body: 'Поздравляем, регистрация прошла успешно');
    
    redirect('/?act=login');
} */
    

    require_once 'templates/registration.php';