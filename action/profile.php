<?php
// Открывающий тег PHP. Начало интерпретации PHP-кода.

// Проверка, является ли текущий запрос AJAX-запросом
// HTTP заголовок X-Requested-With обычно устанавливается JavaScript библиотеками (jQuery, etc.)
$is_ajax_request = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Блок инициализации для AJAX-запросов
// Если это AJAX-запрос, скрипт должен работать независимо (без index.php)
if ($is_ajax_request) {
    // Запуск сессии для доступа к данным аутентифицированного пользователя
    session_start();
    // Подключение конфигурационного файла с константами БД (DB_HOST, DB_NAME, etc.)
    require_once __DIR__ . '/../config/config.php';
    // Подключение файла вспомогательных функций (checkUser, redirect, etc.)
    require_once __DIR__ . '/../functions/helpers.php';

    // Установка соединения с базой данных
    try {
        // Формирование DSN строки для PDO с указанием хоста, БД и кодировки
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        // Создание объекта PDO для работы с БД
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
        // Установка режима ошибок: выбрасывать исключения PDOException
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Установка режима выборки данных по умолчанию: ассоциативные массивы
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // В случае ошибки подключения возвращаем JSON с сообщением об ошибке
        echo json_encode(['success' => false, 'error' => 'Database connection failed.']);
        exit; // Немедленное прекращение выполнения скрипта
    }
} else {
    // Для обычных (не AJAX) запросов предполагаем, что index.php уже:
    // - запустил session_start()
    // - создал $pdo
    // - подключил config.php и helpers.php
    
    // Проверка существования объекта PDO (защита от ошибок в index.php)
    if (!isset($pdo)) {
        die("PDO connection not available. Ensure index.php sets up \$pdo.");
    }
}

// Определение константы для аватара по умолчанию
// Вынесено за пределы is_ajax_request блока, чтобы константа была доступна везде
define('DEFAULT_AVATAR', 'default_avatar.png'); // Убедитесь, что файл существует в uploads/avatars/

// Получение данных текущего пользователя через функцию checkUser
// Функция checkUser определена в helpers.php, возвращает массив с данными пользователя
$user = checkUser($pdo);
// Сохранение данных пользователя в сессию для использования в других местах
$_SESSION['user'] = $user;

// Проверка и установка аватара по умолчанию, если у пользователя нет аватара
// Защита от null, пустой строки или отсутствия поля avatar
if (empty($_SESSION['user']['avatar'])) {
    $_SESSION['user']['avatar'] = DEFAULT_AVATAR;
}

// Инициализация переменных для сообщений пользователю
$message = ''; // Сообщение об успешной операции
$error = '';   // Сообщение об ошибке

// Обработка POST-запросов (отправка формы или AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Определение типа действия (загрузка аватара или обновление профиля)
    $action_type = $_POST['action_type'] ?? 'update_profile';

    // Проверка авторизации пользователя (наличие userId в сессии)
    if (!isset($_SESSION['userId'])) {
        // Для AJAX возвращаем JSON ошибку
        if ($is_ajax_request) {
            echo json_encode(['success' => false, 'error' => 'User not authenticated.']);
            exit;
        } else {
            // Для обычных запросов перенаправляем на страницу входа
            redirect('/login.php');
        }
    }
    // Приведение ID пользователя к целому числу (безопасность)
    $loggedInUserId = (int)$_SESSION['userId'];

    // Обработка загрузки аватара
    if ($action_type === 'upload_avatar') {
        // Проверка наличия загруженного файла и отсутствия ошибок
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            // Временный путь к загруженному файлу
            $fileTmpPath = $_FILES['avatar']['tmp_name'];
            // Оригинальное имя файла
            $fileName = $_FILES['avatar']['name'];
            // Расширение файла в нижнем регистре
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

            // Разрешенные расширения файлов
            $allowedFileExtensions = array('jpg', 'gif', 'png', 'jpeg');
            // Проверка расширения файла
            if (in_array($fileExtension, $allowedFileExtensions)) {
                // Абсолютный путь к директории загрузки аватаров
                $uploadFileDir = __DIR__ . '/../uploads/avatars/';
                // Создание директории, если она не существует (права 0777 - владелец может все)
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0777, true); // true = рекурсивное создание
                }
                
                // Генерация уникального имени файла (MD5 от времени + имя)
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                // Полный путь для сохранения файла
                $dest_path = $uploadFileDir . $newFileName;

                // Перемещение файла из временной папки в постоянную
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Получение старого имени аватара из БД перед обновлением
                    $stmt = $pdo->prepare("SELECT avatar FROM user WHERE id = ?");
                    $stmt->execute([$loggedInUserId]);
                    $oldAvatar = $stmt->fetchColumn(); // Получаем значение первого столбца

                    // Обновление записи в базе данных
                    $sql = "UPDATE user SET avatar = ? WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    
                    if ($stmt->execute([$newFileName, $loggedInUserId])) {
                        // Если обновление БД успешно, удаляем старый файл аватара
                        // Проверяем: есть ли старый аватар, он не является дефолтным, файл существует
                        if ($oldAvatar && $oldAvatar !== DEFAULT_AVATAR && file_exists($uploadFileDir . $oldAvatar)) {
                            unlink($uploadFileDir . $oldAvatar); // Физическое удаление файла
                        }

                        // Обновление данных в сессии для немедленного отображения
                        $_SESSION['user']['avatar'] = $newFileName;
                        // Возвращаем успешный JSON ответ с URL нового аватара
                        echo json_encode(['success' => true, 'avatar_url' => 'uploads/avatars/' . $newFileName]);
                        exit;
                    } else {
                        // Ошибка обновления базы данных
                        echo json_encode(['success' => false, 'error' => 'Failed to update avatar in database.']);
                        exit;
                    }
                } else {
                    // Ошибка перемещения файла (проблемы с правами доступа)
                    echo json_encode(['success' => false, 'error' => 'Failed to move uploaded file. Check directory permissions or server logs.']);
                    exit;
                }
            } else {
                // Недопустимый тип файла
                echo json_encode(['success' => false, 'error' => 'Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.']);
                exit;
            }
        } else {
            // Детальная обработка ошибок загрузки файла
            $uploadError = $_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE;
            // Массив сообщений об ошибках PHP при загрузке файлов
            $phpFileUploadErrors = array(
                UPLOAD_ERR_OK => 'No errors.',
                UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
                UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
                UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
            );
            // Получение сообщения об ошибке или значение по умолчанию
            $errorMessage = $phpFileUploadErrors[$uploadError] ?? 'Unknown upload error.';
            echo json_encode(['success' => false, 'error' => 'Upload failed: ' . $errorMessage]);
            exit;
        }
    } else { // Обработка обновления полей профиля (не загрузка аватара)
        // Получение данных из POST с очисткой (trim) и экранированием HTML
        $name = htmlspecialchars(trim($_POST['name'] ?? ''));
        $surname = htmlspecialchars(trim($_POST['surname'] ?? ''));
        $phone = htmlspecialchars(trim($_POST['phone'] ?? ''));
        $about = htmlspecialchars(trim($_POST['about'] ?? ''));

        // Базовая валидация: имя и фамилия обязательны
        if (empty($name) || empty($surname)) {
            $error = 'Name and surname cannot be empty.';
        } else {
            // ID пользователя из сессии
            $userId = (int)$_SESSION['user']['id'];
            // Подготовка и выполнение UPDATE запроса
            $stmt = $pdo->prepare("UPDATE user SET name = ?, surname = ?, phone = ?, about = ? WHERE id = ?");
            if ($stmt->execute([$name, $surname, $phone, $about, $userId])) {
                // Обновление данных в сессии для немедленного отображения
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['surname'] = $surname;
                $_SESSION['user']['phone'] = $phone;
                $_SESSION['user']['about'] = $about;
                $message = 'Profile updated successfully.';
            } else {
                $error = 'Failed to update profile.';
            }
        }
        // Перенаправление для обычных (не AJAX) форм
        redirect("/profile.php?message=" . urlencode($message) . "&error=" . urlencode($error));
    }
}

// Получение данных пользователя для отображения страницы профиля
// Используем данные из сессии (они всегда актуальны после обновлений)
if (isset($_SESSION['user']) && !empty($_SESSION['user']['id'])) {
    $user = $_SESSION['user']; 
} else {
    // Аварийная ситуация: данные пользователя отсутствуют в сессии
    // Уничтожаем сессию для очистки и перенаправляем на вход
    session_destroy();
    redirect('/login.php?error=' . urlencode('User session data missing or invalid.'));
}

// Передача сообщений в шаблон из GET-параметров (после редиректа)
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}

// Подключение шаблона профиля только для не-AJAX запросов
// Для AJAX запросов вывод уже был через echo json_encode()
if (!$is_ajax_request) {
    require_once 'templates/profile.php';
}