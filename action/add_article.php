<?php

$user = checkUser($pdo);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim(strip_tags($_POST['title'] ?? ''));
    $content = trim($_POST['content'] ?? ''); // Разрешаем HTML для форматирования
    $category = trim(strip_tags($_POST['category'] ?? ''));

    // Валидация
    if (empty($title)) {
        $error = 'Заголовок не может быть пустым.';
    } elseif (empty($content)) {
        $error = 'Содержание статьи не может быть пустым.';
    } elseif (empty($category)) {
        $error = 'Необходимо выбрать категорию.';
    } elseif (empty($_FILES['file']['size'])) {
        $error = 'Необходимо загрузить изображение для статьи.';
    } else {
        // Все основные данные в порядке, можно загружать файл и добавлять в БД
        try {
            $image_filename = upload($user['id']);
            
            $slug = slugify($title);
            // Проверим уникальность слага, добавив суффикс, если он уже занят
            $stmt = $pdo->prepare("SELECT id FROM articles WHERE slug = ?");
            $stmt->execute([$slug]);
            if ($stmt->fetch()) {
                $slug .= '-' . time(); // Добавляем временную метку для уникальности
            }

            $excerpt = mb_substr(strip_tags($content), 0, 500);

            $stmt = $pdo->prepare(
                "INSERT INTO `articles` (`title`, `slug`, `category`, `content`, `excerpt`, `image`, `author_id`, `status`) 
                 VALUES (:title, :slug, :category, :content, :excerpt, :image, :author_id, :status)"
            );

            $stmt->execute([
                ':title' => $title,
                ':slug' => $slug,
                ':category' => $category,
                ':content' => $content,
                ':excerpt' => $excerpt,
                ':image' => $image_filename,
                ':author_id' => $user['id'],
                ':status' => 'published' // По умолчанию
            ]);

            redirect('/?act=articles');

        } catch (Exception $e) {
            // В реальном приложении здесь лучше логировать ошибку
            $error = 'Произошла ошибка при добавлении статьи: ' . $e->getMessage();
        }
    }
}

// Подключаем шаблон, который содержит HTML-форму
require_once 'templates/add_article.php';
