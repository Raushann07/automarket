<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// CSRF токенін тексеру
$token = $_POST['csrf_token'] ?? '';

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !is_string($token) ||
    empty($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $token)
) {
    http_response_code(403);
    die("Қауіпсіздік қатесі! Сұраныс қабылданбады.");
}

$id = (int)($_POST['id'] ?? 0);
$userId = (int)$_SESSION['user_id'];

// Тілді анықтау
$lang = $_SESSION['lang'] ?? 'kz';

if (!in_array($lang, ['kz', 'ru', 'en'], true)) {
    $lang = 'kz';
}

// Үш тілдегі хабарламалар
$deleteTexts = [
    'kz' => [
        'not_found' => 'Автокөлік табылмады немесе рұқсатыңыз жоқ.',
        'sold' => 'Бұл автокөлік сатылып кеткен. Оны өшіруге болмайды!',
        'error' => 'Автокөлікті өшіру кезінде қате пайда болды.'
    ],

    'ru' => [
        'not_found' => 'Автомобиль не найден или у вас нет разрешения.',
        'sold' => 'Этот автомобиль уже продан. Удаление запрещено!',
        'error' => 'При удалении автомобиля произошла ошибка.'
    ],

    'en' => [
        'not_found' => 'Car not found or permission denied.',
        'sold' => 'This car has already been sold. Deletion is not allowed!',
        'error' => 'An error occurred while deleting the car.'
    ]
];

$tDelete = $deleteTexts[$lang];

if ($id <= 0) {
    http_response_code(404);
    die($tDelete['not_found']);
}

try {

    // Транзакцияны бастау
    $pdo->beginTransaction();

    // Автокөліктің иесі мен мәртебесін тексеру
    $stmt = $pdo->prepare("
        SELECT id, status
        FROM cars
        WHERE id = ?
        AND user_id = ?
        FOR UPDATE
    ");

    $stmt->execute([$id, $userId]);

    $car = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$car) {
        $pdo->rollBack();

        http_response_code(404);
        die($tDelete['not_found']);
    }

    // Сатылған көлікті өшіруге тыйым салу
    if ($car['status'] !== 'available') {
        $pdo->rollBack();

        http_response_code(409);
        die($tDelete['sold']);
    }

    // Төлем тарихын қосымша тексеру
    $stmt = $pdo->prepare("
        SELECT id
        FROM payments
        WHERE car_id = ?
        AND status = 'completed'
        LIMIT 1
    ");

    $stmt->execute([$id]);

    if ($stmt->fetch()) {
        $pdo->rollBack();

        http_response_code(409);
        die($tDelete['sold']);
    }

    // Тек сатылымдағы автокөлікті өшіру
    $stmt = $pdo->prepare("
        DELETE FROM cars
        WHERE id = ?
        AND user_id = ?
        AND status = 'available'
    ");

    $stmt->execute([$id, $userId]);

    if ($stmt->rowCount() !== 1) {
        $pdo->rollBack();

        http_response_code(409);
        die($tDelete['error']);
    }

    // Өзгерістерді сақтау
    $pdo->commit();

    header("Location: index.php?lang=" . urlencode($lang));
    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);
    die($tDelete['error']);
}
?>