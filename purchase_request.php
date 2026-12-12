<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Қауіпсіздік токенін тексеру
$token = $_POST['csrf_token'] ?? '';

if (
    !is_string($token) ||
    empty($_SESSION['purchase_token']) ||
    !hash_equals($_SESSION['purchase_token'], $token)
) {
    http_response_code(403);
    die("Қауіпсіздік қатесі!");
}

$carId = (int)($_POST['car_id'] ?? 0);
$buyerId = (int)$_SESSION['user_id'];

$lang = $_SESSION['lang'] ?? 'kz';

if (!in_array($lang, ['kz', 'ru', 'en'], true)) {
    $lang = 'kz';
}

// Үш тілдегі хабарламалар
$purchaseTexts = [
    'kz' => [
        'not_found' => 'Автокөлік табылмады.',
        'sold' => 'Бұл автокөлік сатылып кеткен.',
        'own' => 'Өз көлігіңізге өтінім бере алмайсыз.',
        'duplicate' => 'Бұл көлікке өтініміңіз бұрын жіберілген.',
        'error' => 'Өтінім жіберу кезінде қате пайда болды.'
    ],

    'ru' => [
        'not_found' => 'Автомобиль не найден.',
        'sold' => 'Этот автомобиль уже продан.',
        'own' => 'Вы не можете подать заявку на свой автомобиль.',
        'duplicate' => 'Вы уже отправили заявку на этот автомобиль.',
        'error' => 'При отправке заявки произошла ошибка.'
    ],

    'en' => [
        'not_found' => 'Car not found.',
        'sold' => 'This car has already been sold.',
        'own' => 'You cannot submit a request for your own car.',
        'duplicate' => 'You have already submitted a request for this car.',
        'error' => 'An error occurred while submitting the request.'
    ]
];

$tPurchase = $purchaseTexts[$lang];

if ($carId <= 0) {
    http_response_code(404);
    die($tPurchase['not_found']);
}

try {

    // Транзакцияны бастау
    $pdo->beginTransaction();

    // Автокөліктің мәліметтері мен мәртебесін тексеру
    $stmt = $pdo->prepare("
        SELECT user_id, status
        FROM cars
        WHERE id = ?
        FOR UPDATE
    ");

    $stmt->execute([$carId]);

    $car = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$car) {
        $pdo->rollBack();
        http_response_code(404);
        die($tPurchase['not_found']);
    }

    // Сатылған көлікке өтінім беруге тыйым салу
    if ($car['status'] !== 'available') {
        $pdo->rollBack();
        http_response_code(409);
        die($tPurchase['sold']);
    }

    $sellerId = (int)$car['user_id'];

    // Өз көлігіне өтінім беруге тыйым салу
    if ($buyerId === $sellerId) {
        $pdo->rollBack();
        http_response_code(403);
        die($tPurchase['own']);
    }

    // Бұрын жіберілген өтінімдерді тексеру
    $stmt = $pdo->prepare("
        SELECT id
        FROM purchase_requests
        WHERE car_id = ?
        AND buyer_id = ?
        AND status IN (
            'pending',
            'accepted',
            'completed'
        )
        LIMIT 1
    ");

    $stmt->execute([$carId, $buyerId]);

    if ($stmt->fetch()) {
        $pdo->rollBack();
        http_response_code(409);
        die($tPurchase['duplicate']);
    }

    // Жаңа өтінім қосу
    $stmt = $pdo->prepare("
        INSERT INTO purchase_requests (
            car_id,
            buyer_id,
            seller_id,
            status
        )
        VALUES (?, ?, ?, 'pending')
    ");

    $stmt->execute([
        $carId,
        $buyerId,
        $sellerId
    ]);

    // Өзгерістерді сақтау
    $pdo->commit();

    // Автокөлік парақшасына қайту
    header(
        "Location: car_detail.php?id=" .
        $carId .
        "&request=success&lang=" .
        urlencode($lang)
    );

    exit;

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    http_response_code(500);

    die($tPurchase['error']);
}
?>