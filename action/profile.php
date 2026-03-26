<?php
// Открывающий тег PHP. Начало интерпретации PHP-кода.

// Проверка, является ли текущий запрос AJAX-запросом
$is_ajax_request = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// Блок инициализации для AJAX-запросов
if ($is_ajax_request) {
    session_start();
    require_once __DIR__ . '/../config/config.php';
    require_once __DIR__ . '/../functions/helpers.php';

    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => 'Database connection failed.']);
        exit;
    }
} else {
    if (!isset($pdo)) {
        die("PDO connection not available. Ensure index.php sets up \$pdo.");
    }
}

// --- Улучшенная логика управления пользователями ---
// 1. Проверяем, есть ли пользователь в сессии. Если нет, получаем его из БД.
if (!isset($_SESSION['user']) || empty($_SESSION['user']['id'])) {
    // checkUser использует $_SESSION['userId'], который устанавливается при входе в систему
    $user_from_db = checkUser($pdo);
    $_SESSION['user'] = $user_from_db;
}

// 2. Теперь $_SESSION['user'] является единственным источником правды.
$user = $_SESSION['user'];

// Проверка и установка аватара по умолчанию, если у пользователя нет аватара
if (empty($user['avatar'])) {
    $user['avatar'] = DEFAULT_AVATAR;
    $_SESSION['user']['avatar'] = DEFAULT_AVATAR;
}

// Инициализация переменных для сообщений пользователю
$message = ''; 
$error = '';

// Обработка POST-запросов
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action_type = $_POST['action_type'] ?? 'update_profile';
    $loggedInUserId = (int)($user['id'] ?? 0);

    if ($loggedInUserId === 0) {
        if ($is_ajax_request) {
            echo json_encode(['success' => false, 'error' => 'User not authenticated.']);
            exit;
        } else {
            redirect('/login.php');
        }
    }

    if ($action_type === 'upload_avatar') {
        // ... (логика загрузки аватара остается прежней)
        if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['avatar']['tmp_name'];
            $fileName = $_FILES['avatar']['name'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedFileExtensions = array('jpg', 'gif', 'png', 'jpeg');
            if (in_array($fileExtension, $allowedFileExtensions)) {
                $uploadFileDir = __DIR__ . '/../uploads/avatars/';
                if (!is_dir($uploadFileDir)) {
                    mkdir($uploadFileDir, 0777, true);
                }
                $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
                $dest_path = $uploadFileDir . $newFileName;
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    $stmt = $pdo->prepare("SELECT avatar FROM user WHERE id = ?");
                    $stmt->execute([$loggedInUserId]);
                    $oldAvatar = $stmt->fetchColumn();

                    $sql = "UPDATE user SET avatar = ? WHERE id = ?";
                    $stmt = $pdo->prepare($sql);
                    
                    if ($stmt->execute([$newFileName, $loggedInUserId])) {
                        if ($oldAvatar && $oldAvatar !== DEFAULT_AVATAR && file_exists($uploadFileDir . $oldAvatar)) {
                            unlink($uploadFileDir . $oldAvatar);
                        }
                        $_SESSION['user']['avatar'] = $newFileName;
                        echo json_encode(['success' => true, 'avatar_url' => 'uploads/avatars/' . $newFileName]);
                        exit;
                    } else {
                        echo json_encode(['success' => false, 'error' => 'Failed to update avatar in database.']);
                        exit;
                    }
                } else {
                    echo json_encode(['success' => false, 'error' => 'Failed to move uploaded file. Check directory permissions or server logs.']);
                    exit;
                }
            } else {
                echo json_encode(['success' => false, 'error' => 'Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.']);
                exit;
            }
        } else {
            $uploadError = $_FILES['avatar']['error'] ?? UPLOAD_ERR_NO_FILE;
            $phpFileUploadErrors = [
                UPLOAD_ERR_OK => 'No errors.',
                UPLOAD_ERR_INI_SIZE => 'The uploaded file exceeds the upload_max_filesize directive in php.ini.',
                UPLOAD_ERR_FORM_SIZE => 'The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.',
                UPLOAD_ERR_PARTIAL => 'The uploaded file was only partially uploaded.',
                UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing a temporary folder.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
                UPLOAD_ERR_EXTENSION => 'A PHP extension stopped the file upload.',
            ];
            $errorMessage = $phpFileUploadErrors[$uploadError] ?? 'Unknown upload error.';
            echo json_encode(['success' => false, 'error' => 'Upload failed: ' . $errorMessage]);
            exit;
        }
    } else { // Обработка обновления полей профиля
        // !!! УБРАНО htmlspecialchars - сохраняем "сырые" данные !!!
        $name = trim($_POST['name'] ?? '');
        $surname = trim($_POST['surname'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $about = trim($_POST['about'] ?? '');

        if (empty($name) || empty($surname)) {
            // Передаем ошибку через GET-параметр для отображения
            redirect("/?act=profile&error=" . urlencode('Name and surname cannot be empty.'));
        } else {
            $stmt = $pdo->prepare("UPDATE user SET name = ?, surname = ?, phone = ?, about = ? WHERE id = ?");
            if ($stmt->execute([$name, $surname, $phone, $about, $loggedInUserId])) {
                // Обновляем сессию - наш источник правды
                $_SESSION['user']['name'] = $name;
                $_SESSION['user']['surname'] = $surname;
                $_SESSION['user']['phone'] = $phone;
                $_SESSION['user']['about'] = $about;
                // Передаем сообщение об успехе
                redirect("/?act=profile");
            } else {
                // Передаем ошибку
                redirect("/?act=profile&error=" . urlencode('Failed to update profile.'));
            }
        }
    }
}

// Получение сообщений из GET-параметров для отображения в шаблоне
if (isset($_GET['message'])) {
    $message = htmlspecialchars($_GET['message']);
}
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}

// Подключение шаблона
if (!$is_ajax_request) {
    require_once 'templates/profile.php';
}