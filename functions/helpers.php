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

function upload(int $userId):string {
    $img = $_FILES['file']['tmp_name'];
        $size_img = getimagesize($img);
        $width = $size_img[0];
        $height = $size_img[1];
        $mime = $size_img['mime'];
        switch ($size_img['mime']) {
            case 'image/jpeg':
                $src = imagecreatefromjpeg($img);
                $ext = "jpg";
                break;
            case 'image/gif':
                $src = imagecreatefromgif($img);
                $ext = "gif";
                break;
            case 'image/png':
                $src = imagecreatefrompng($img);
                $ext = "png";
        }

        $wNew = 348;
        $hNew = floor($height / ($width / $wNew));
        $dest = imagecreatetruecolor($wNew, $hNew);

        imagecopyresampled($dest, $src, 0, 0, 0, 0, $wNew, $hNew, $width, $height);
        
        $microtime = str_replace('.', '', microtime(true));
        $random = rand(100, 999);
        $filename = "photo-" . $userId . "-" . $microtime . "-" . $random . '.' . $ext;
        $fullFilename = $_SERVER['DOCUMENT_ROOT'] . "/uploads/articles/" . $filename;

        switch ($mime) {
            case 'image/jpeg':
                imagejpeg($dest, $fullFilename, 100);
                break;
            case 'image/gif':
                imagegif($dest, $fullFilename);
                break;
            case 'image/png':
                imagepng($dest, $fullFilename);
                break;
        }

    return $filename;
}

// Функция для создания "слага" (URL-дружественного идентификатора)
function slugify($text) {
    // Удаляем все символы, не являющиеся буквами, цифрами или пробелами
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    // Транслитерация
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    // Удаляем все, что не является буквой, цифрой, дефисом или подчеркиванием
    $text = preg_replace('~[^-\w]+~', '', $text);
    // Убираем лишние дефисы
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    // Приводим к нижнему регистру
    $text = strtolower($text);
    if (empty($text)) {
        return 'n-a';
    }
    return $text;
}