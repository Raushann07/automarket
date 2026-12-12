<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

// Тілді анықтау
$allowedLanguages = ['kz', 'ru', 'en'];

if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLanguages, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';

if (!in_array($lang, $allowedLanguages, true)) {
    $lang = 'kz';
}

$htmlLang = $lang === 'kz' ? 'kk' : $lang;

// Аудармалар
$texts = [
    'kz' => [
        'title' => 'Автокөлік туралы | AutoMarket',
        'not_found' => 'Автокөлік табылмады!',
        'security_error' => 'Қауіпсіздік қатесі!',
        'already_favorite' => 'Бұл көлік таңдаулыларыңызда бар.',
        'added_favorite' => 'Көлік таңдаулыларға сәтті қосылды!',
        'no_image' => 'Бұл автокөліктің суреті әзірше жоқ',
        'year' => 'Шыққан жылы:',
        'price' => 'Бағасы:',
        'city' => 'Қала:',
        'description' => 'Сипаттамасы:',
        'no_info' => 'Ақпарат жоқ',
        'add_favorite' => '♡ Таңдаулыларға қосу',
        'login_favorite' => 'Таңдаулыларға қосу үшін кіріңіз',
        'edit' => 'Өзгерту',
        'delete' => 'Өшіру',
        'confirm_delete' => 'Бұл автокөлікті өшіргіңіз келе ме?',
        'back' => 'Көліктерге қайту',
        'buy' => 'Сатып алуға өтінім беру',
        'login_buy' => 'Өтінім беру үшін жүйеге кіріңіз',
        'request_success' => 'Сатып алуға өтініміңіз жіберілді!',
        'request_pending' => 'Бұл көлікке өтініміңіз қарастырылуда.',
        'request_accepted' => 'Өтініміңіз қабылданды!',
        'my_requests' => 'Менің өтінімдерім',
        'sold' => 'Сатылды',
        'available' => 'Сатылымда',
        'sold_message' => 'Бұл автокөлік сатылып кеткен. Сатып алу қолжетімсіз.',
        'write_seller' => 'Сатушыға жазу',
        'login_chat' => 'Сатушыға жазу үшін кіріңіз'
    ],

    'ru' => [
        'title' => 'Об автомобиле | AutoMarket',
        'not_found' => 'Автомобиль не найден!',
        'security_error' => 'Ошибка безопасности!',
        'already_favorite' => 'Этот автомобиль уже есть в избранном.',
        'added_favorite' => 'Автомобиль успешно добавлен в избранное!',
        'no_image' => 'Фотография этого автомобиля пока отсутствует',
        'year' => 'Год выпуска:',
        'price' => 'Цена:',
        'city' => 'Город:',
        'description' => 'Описание:',
        'no_info' => 'Информация отсутствует',
        'add_favorite' => '♡ Добавить в избранное',
        'login_favorite' => 'Войдите, чтобы добавить в избранное',
        'edit' => 'Изменить',
        'delete' => 'Удалить',
        'confirm_delete' => 'Вы действительно хотите удалить этот автомобиль?',
        'back' => 'Вернуться к автомобилям',
        'buy' => 'Подать заявку на покупку',
        'login_buy' => 'Войдите, чтобы подать заявку',
        'request_success' => 'Заявка на покупку успешно отправлена!',
        'request_pending' => 'Ваша заявка на этот автомобиль находится на рассмотрении.',
        'request_accepted' => 'Ваша заявка принята!',
        'my_requests' => 'Мои заявки',
        'sold' => 'Продано',
        'available' => 'В продаже',
        'sold_message' => 'Этот автомобиль уже продан. Покупка недоступна.',
        'write_seller' => 'Написать продавцу',
        'login_chat' => 'Войдите, чтобы написать продавцу'
    ],

    'en' => [
        'title' => 'Car details | AutoMarket',
        'not_found' => 'Car not found!',
        'security_error' => 'Security error!',
        'already_favorite' => 'This car is already in your favorites.',
        'added_favorite' => 'Car successfully added to favorites!',
        'no_image' => 'No photo is available for this car yet',
        'year' => 'Year:',
        'price' => 'Price:',
        'city' => 'City:',
        'description' => 'Description:',
        'no_info' => 'No information available',
        'add_favorite' => '♡ Add to favorites',
        'login_favorite' => 'Log in to add this car to favorites',
        'edit' => 'Edit',
        'delete' => 'Delete',
        'confirm_delete' => 'Are you sure you want to delete this car?',
        'back' => 'Back to cars',
        'buy' => 'Submit purchase request',
        'login_buy' => 'Log in to submit a request',
        'request_success' => 'Your purchase request has been sent!',
        'request_pending' => 'Your request for this car is being reviewed.',
        'request_accepted' => 'Your request has been accepted!',
        'my_requests' => 'My requests',
        'sold' => 'Sold',
        'available' => 'Available',
        'sold_message' => 'This car has already been sold. Purchase is unavailable.',
        'write_seller' => 'Message seller',
        'login_chat' => 'Log in to message the seller'
    ]
];

$tDetail = $texts[$lang];

// Көлік мәліметтерін алу
$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);

$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    http_response_code(404);
    die($tDetail['not_found']);
}

// Көліктің мәртебесі
$isSold = ($car['status'] === 'sold');

// Пайдаланушы мәліметтері
$userId = (int)($_SESSION['user_id'] ?? 0);
$ownerId = (int)$car['user_id'];

$isOwner = ($userId > 0 && $userId === $ownerId);

// Сатушымен чат сілтемесі
$sellerChatUrl = 'conversation.php?' . http_build_query([
    'user_id' => $ownerId,
    'car_id' => $id,
    'lang' => $lang
]);

// Қауіпсіздік токендері
if ($userId > 0 && empty($_SESSION['favorites_token'])) {
    $_SESSION['favorites_token'] = bin2hex(random_bytes(32));
}

if ($userId > 0 && empty($_SESSION['purchase_token'])) {
    $_SESSION['purchase_token'] = bin2hex(random_bytes(32));
}

if ($isOwner && empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$favoriteMessage = "";

// Таңдаулыларға қосу
if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    ($_POST['action'] ?? '') === 'add_favorite'
) {
    if ($userId === 0) {
        header("Location: login.php");
        exit;
    }

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !isset($_SESSION['favorites_token']) ||
        !hash_equals($_SESSION['favorites_token'], $token)
    ) {
        die($tDetail['security_error']);
    }

    $check = $pdo->prepare(
        "SELECT id FROM favorites WHERE user_id = ? AND car_id = ?"
    );

    $check->execute([$userId, $id]);

    if ($check->fetch()) {

        $favoriteMessage = $tDetail['already_favorite'];

    } else {

        $insert = $pdo->prepare(
            "INSERT INTO favorites (user_id, car_id) VALUES (?, ?)"
        );

        $insert->execute([$userId, $id]);

        $favoriteMessage = $tDetail['added_favorite'];
    }
}

// Сатып алу өтінімінің мәртебесі
$purchaseStatus = '';

if ($userId > 0 && !$isOwner && !$isSold) {

    $checkRequest = $pdo->prepare("
        SELECT status
        FROM purchase_requests
        WHERE car_id = ?
        AND buyer_id = ?
        AND status IN ('pending', 'accepted')
        ORDER BY CASE WHEN status = 'accepted' THEN 0 ELSE 1 END,
                 id DESC
        LIMIT 1
    ");

    $checkRequest->execute([$id, $userId]);

    $purchaseStatus = $checkRequest->fetchColumn() ?: '';
}

// Суретті тексеру
$imageUrl = trim($car['image'] ?? '');

$isLocalImage = preg_match(
    '/^uploads\/cars\/[a-zA-Z0-9._-]+$/',
    $imageUrl
);

$isExternalImage = (
    filter_var($imageUrl, FILTER_VALIDATE_URL) &&
    in_array(
        parse_url($imageUrl, PHP_URL_SCHEME),
        ['http', 'https'],
        true
    )
);

if (!$isLocalImage && !$isExternalImage) {
    $imageUrl = '';
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($htmlLang) ?>">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($tDetail['title']) ?></title>

    <link rel="stylesheet" href="style.css">

    <style>

        .detail-btn {
            display: inline-block;
            padding: 12px 20px;
            margin: 10px 5px 0 0;
            background: #697343;
            color: white;
            border: none;
            border-radius: 10px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .detail-btn:hover {
            background: #515b32;
            color: white;
        }

        .favorite-message {
            padding: 12px;
            margin: 15px 0;
            background: #e8ebdc;
            border-radius: 10px;
            color: #343a29;
        }

        .detail-image {
            width: 100%;
            max-height: 430px;
            object-fit: cover;
            border-radius: 14px;
            margin-bottom: 20px;
        }

        .no-image {
            padding: 60px 20px;
            background: #edf0e3;
            border-radius: 14px;
            text-align: center;
            color: #697343;
            margin-bottom: 20px;
        }

        .detail-image-wrapper {
            position: relative;
        }

        .detail-status {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 25px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .detail-status-available {
            background: #edf0e3;
            color: #515b32;
        }

        .detail-status-sold {
            background: #fbe8e8;
            color: #b74747;
        }

        .detail-image-status {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 2;
            box-shadow: 0 3px 12px rgba(0,0,0,0.12);
        }

        .sold-image {
            filter: grayscale(35%);
            opacity: 0.85;
        }

        .sold-message {
            padding: 18px;
            margin: 20px 0;
            background: #fbe8e8;
            color: #b74747;
            border: 1px solid #f1cccc;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            line-height: 1.6;
            text-align: center;
        }

        /* Сатушыға жазу батырмасы */

        .seller-chat-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 12px 20px;
            margin: 10px 5px 0 0;
            background: #edf0e3;
            color: #515b32;
            border: 1px solid #697343;
            border-radius: 10px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        .seller-chat-btn:hover {
            background: #697343;
            color: white;
        }

        .seller-chat-btn svg {
            width: 19px;
            height: 19px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

    </style>

</head>

<body>

<?php include 'header.php'; ?>

<section class="search-section">

    <div class="car-card"
         style="max-width:750px; margin:30px auto; padding:25px;">

        <?php if ($imageUrl !== ''): ?>

            <div class="detail-image-wrapper">

                <img
                    src="<?= htmlspecialchars(
                        $imageUrl,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"

                    alt="<?= htmlspecialchars(
                        $car['brand'] . ' ' . $car['model'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"

                    class="detail-image <?= $isSold ? 'sold-image' : '' ?>"
                >

                <span class="detail-status detail-image-status <?= $isSold
                    ? 'detail-status-sold'
                    : 'detail-status-available' ?>">

                    <?= $isSold
                        ? $tDetail['sold']
                        : $tDetail['available'] ?>

                </span>

            </div>

        <?php else: ?>

            <div class="no-image">

                <h3><?= $tDetail['no_image'] ?></h3>

            </div>

            <span class="detail-status <?= $isSold
                ? 'detail-status-sold'
                : 'detail-status-available' ?>">

                <?= $isSold
                    ? $tDetail['sold']
                    : $tDetail['available'] ?>

            </span>

        <?php endif; ?>

        <div class="car-info">

            <h2>

                <?= htmlspecialchars(
                    $car['brand'] . ' ' . $car['model'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </h2>

            <p>

                <?= $tDetail['year'] ?>

                <?= (int)$car['year'] ?>

            </p>

            <p>

                <?= $tDetail['price'] ?>

                <strong>

                    <?= number_format(
                        (float)$car['price'],
                        0,
                        '.',
                        ' '
                    ) ?> ₸

                </strong>

            </p>

            <p>

                <?= $tDetail['city'] ?>

                <?= htmlspecialchars(
                    $car['city'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </p>

            <p>

                <?= $tDetail['description'] ?>

                <?= nl2br(htmlspecialchars(
                    $car['description'] ?? $tDetail['no_info'],
                    ENT_QUOTES,
                    'UTF-8'
                )) ?>

            </p>

            <?php if ($isSold): ?>

                <div class="sold-message">

                    <?= $tDetail['sold_message'] ?>

                </div>

            <?php endif; ?>

            <?php if (
                !$isSold &&
                isset($_GET['request']) &&
                $_GET['request'] === 'success'
            ): ?>

                <div class="favorite-message">

                    <?= htmlspecialchars(
                        $tDetail['request_success'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>

            <?php if ($favoriteMessage !== ''): ?>

                <div class="favorite-message">

                    <?= htmlspecialchars(
                        $favoriteMessage,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            <?php endif; ?>

            <!-- Таңдаулыларға қосу -->

            <?php if ($userId > 0): ?>

                <form method="POST"
                      action="car_detail.php?id=<?= (int)$car['id'] ?>&lang=<?= urlencode($lang) ?>">

                    <input type="hidden"
                           name="action"
                           value="add_favorite">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(
                            $_SESSION['favorites_token'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                    <button type="submit" class="detail-btn">

                        <?= $tDetail['add_favorite'] ?>

                    </button>

                </form>

            <?php else: ?>

                <a href="login.php?lang=<?= urlencode($lang) ?>"
                   class="detail-btn">

                    <?= $tDetail['login_favorite'] ?>

                </a>

            <?php endif; ?>

            <!-- Сатушыға хабарлама жазу -->

            <?php if (!$isOwner && $ownerId > 0): ?>

                <?php if ($userId > 0): ?>

                    <a
                        href="<?= htmlspecialchars(
                            $sellerChatUrl,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="seller-chat-btn"
                    >

                        <svg viewBox="0 0 24 24"
                             aria-hidden="true">

                            <path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5z"/>

                        </svg>

                        <?= $tDetail['write_seller'] ?>

                    </a>

                <?php else: ?>

                    <a
                        href="login.php?lang=<?= urlencode($lang) ?>"
                        class="seller-chat-btn"
                    >

                        <?= $tDetail['login_chat'] ?>

                    </a>

                <?php endif; ?>

            <?php endif; ?>

            <!-- Сатып алу өтінімі -->

            <?php if (!$isSold): ?>

                <?php if (!$isOwner && $userId > 0): ?>

                    <?php if ($purchaseStatus === 'pending'): ?>

                        <div class="favorite-message">

                            <?= $tDetail['request_pending'] ?>

                        </div>

                        <a href="my_requests.php?lang=<?= urlencode($lang) ?>"
                           class="detail-btn">

                            <?= $tDetail['my_requests'] ?>

                        </a>

                    <?php elseif ($purchaseStatus === 'accepted'): ?>

                        <div class="favorite-message">

                            <?= $tDetail['request_accepted'] ?>

                        </div>

                        <a href="my_requests.php?lang=<?= urlencode($lang) ?>"
                           class="detail-btn">

                            <?= $tDetail['my_requests'] ?>

                        </a>

                    <?php else: ?>

                        <form method="POST"
                              action="purchase_request.php">

                            <input
                                type="hidden"
                                name="car_id"
                                value="<?= (int)$car['id'] ?>"
                            >

                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars(
                                    $_SESSION['purchase_token'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>"
                            >

                            <button type="submit" class="detail-btn">

                                <?= $tDetail['buy'] ?>

                            </button>

                        </form>

                    <?php endif; ?>

                <?php elseif ($userId === 0): ?>

                    <a href="login.php?lang=<?= urlencode($lang) ?>"
                       class="detail-btn">

                        <?= $tDetail['login_buy'] ?>

                    </a>

                <?php endif; ?>

            <?php endif; ?>

            <!-- Өз көлігін өзгерту және жою -->

            <?php if ($isOwner && !$isSold): ?>

                <a href="edit_car.php?id=<?= (int)$car['id'] ?>&lang=<?= urlencode($lang) ?>"
                   class="detail-btn">

                    <?= $tDetail['edit'] ?>

                </a>

                <form
                    action="delete_car.php"
                    method="POST"
                    onsubmit="return confirm(<?= htmlspecialchars(
                        json_encode($tDetail['confirm_delete']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>);"
                    style="display:inline;"
                >

                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int)$car['id'] ?>"
                    >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(
                            $_SESSION['csrf_token'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                    <button
                        type="submit"
                        class="detail-btn"
                        style="background:#dc3545;"
                    >

                        <?= $tDetail['delete'] ?>

                    </button>

                </form>

            <?php endif; ?>

            <a href="cars.php?lang=<?= urlencode($lang) ?>"
               class="detail-btn">

                <?= $tDetail['back'] ?>

            </a>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>

</body>
</html>