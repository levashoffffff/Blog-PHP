<?php

$error = '';
if(count($_POST) > 0) {
    $email = $_POST['email'] ?? null;
    $password = $_POST['password'] ?? null;

    $stmt = $pdo->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user['password'])) {
        $_SESSION['userId'] = $user['id'];
        redirect('/?act=profile');
    } else {
        $error = 'Вы неправильно ввели логин или пароль';
    }
}

require_once 'templates/login.php';