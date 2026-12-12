<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Тілді таңдау
$allowedLanguages = ['kz', 'ru', 'en'];

if (
    isset($_GET['lang']) &&
    in_array($_GET['lang'], $allowedLanguages, true)
) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'kz';

if (!in_array($lang, $allowedLanguages, true)) {
    $lang = 'kz';
}

// Үш тілдегі аудармалар
$sellerTexts = [

    'kz' => [
        'title' => 'Маған келген өтінімдер',
        'description' => 'Сіздің көліктеріңізді сатып алуға жіберілген өтінімдер.',
        'year' => 'Жылы:',
        'price' => 'Бағасы:',
        'buyer' => 'Сатып алушы:',
        'email' => 'Email:',
        'date' => 'Өтінім күні:',
        'pending' => 'Күтуде',
        'accepted' => 'Қабылданды',
        'rejected' => 'Қабылданбады',
        'completed' => 'Сатылды',
        'unknown' => 'Белгісіз',
        'not_specified' => 'Көрсетілмеген',
        'unavailable' => 'Автокөлік қолжетімсіз',
        'accept' => 'Қабылдау',
        'reject' => 'Қабылдамау',
        'accepted_success' => 'Өтінім сәтті қабылданды!',
        'rejected_success' => 'Өтінім қабылданбады.',
        'security_error' => 'Қауіпсіздік қатесі!',
        'request_not_found' => 'Өтінім табылмады.',
        'car_unavailable' => 'Бұл автокөлік сатылымда жоқ.',
        'update_error' => 'Өтінімді өзгерту мүмкін болмады.',
        'error' => 'Өтінімді өзгерту мүмкін болмады. Автокөліктің мәртебесін тексеріңіз.',
        'sale_success' => 'Автокөлік сәтті сатылды!',
        'payment_success' => 'Сатып алушы демонстрациялық төлем жасады.',
        'amount' => 'Төлем сомасы:',
        'card' => 'Төлем картасы:',
        'payment_date' => 'Төлем күні:',
        'receipt' => 'Электрондық түбіртек',
        'demo_notice' => 'Бұл демонстрациялық төлем. Нақты ақша аударылған жоқ.',
        'waiting_payment' => 'Өтінім қабылданды. Сатып алушының демонстрациялық төлем жасауы күтілуде.',
        'missing_payment' => 'Сатып алу аяқталған, бірақ төлем мәліметтері табылмады.',
        'sold_warning' => 'Бұл автокөлік енді сатылымда жоқ.',
        'empty_title' => 'Әзірге өтінімдер жоқ',
        'empty_description' => 'Көліктеріңізді сатып алуға өтінім түскенде, осы жерде көрінеді.'
    ],

    'ru' => [
        'title' => 'Входящие заявки',
        'description' => 'Заявки, отправленные на покупку ваших автомобилей.',
        'year' => 'Год выпуска:',
        'price' => 'Цена:',
        'buyer' => 'Покупатель:',
        'email' => 'Email:',
        'date' => 'Дата заявки:',
        'pending' => 'В ожидании',
        'accepted' => 'Принята',
        'rejected' => 'Отклонена',
        'completed' => 'Продано',
        'unknown' => 'Неизвестно',
        'not_specified' => 'Не указано',
        'unavailable' => 'Автомобиль недоступен',
        'accept' => 'Принять',
        'reject' => 'Отклонить',
        'accepted_success' => 'Заявка успешно принята!',
        'rejected_success' => 'Заявка отклонена.',
        'security_error' => 'Ошибка безопасности!',
        'request_not_found' => 'Заявка не найдена.',
        'car_unavailable' => 'Этот автомобиль недоступен для продажи.',
        'update_error' => 'Не удалось изменить заявку.',
        'error' => 'Не удалось изменить заявку. Проверьте статус автомобиля.',
        'sale_success' => 'Автомобиль успешно продан!',
        'payment_success' => 'Покупатель совершил демонстрационный платёж.',
        'amount' => 'Сумма платежа:',
        'card' => 'Платёжная карта:',
        'payment_date' => 'Дата платежа:',
        'receipt' => 'Электронная квитанция',
        'demo_notice' => 'Это демонстрационный платёж. Реальные деньги не переводились.',
        'waiting_payment' => 'Заявка принята. Ожидается демонстрационный платёж от покупателя.',
        'missing_payment' => 'Покупка завершена, но данные платежа не найдены.',
        'sold_warning' => 'Этот автомобиль больше не продаётся.',
        'empty_title' => 'Пока нет заявок',
        'empty_description' => 'Заявки на покупку ваших автомобилей будут отображаться здесь.'
    ],

    'en' => [
        'title' => 'Incoming requests',
        'description' => 'Purchase requests submitted for your cars.',
        'year' => 'Year:',
        'price' => 'Price:',
        'buyer' => 'Buyer:',
        'email' => 'Email:',
        'date' => 'Request date:',
        'pending' => 'Pending',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'completed' => 'Sold',
        'unknown' => 'Unknown',
        'not_specified' => 'Not specified',
        'unavailable' => 'Car unavailable',
        'accept' => 'Accept',
        'reject' => 'Reject',
        'accepted_success' => 'Request successfully accepted!',
        'rejected_success' => 'Request rejected.',
        'security_error' => 'Security error!',
        'request_not_found' => 'Request not found.',
        'car_unavailable' => 'This car is not available for sale.',
        'update_error' => 'Unable to update the request.',
        'error' => 'Unable to update the request. Please check the car status.',
        'sale_success' => 'Car successfully sold!',
        'payment_success' => 'The buyer has made a demonstration payment.',
        'amount' => 'Payment amount:',
        'card' => 'Payment card:',
        'payment_date' => 'Payment date:',
        'receipt' => 'Electronic receipt',
        'demo_notice' => 'This is a demonstration payment. No real money was transferred.',
        'waiting_payment' => 'Request accepted. Waiting for the buyer to complete the demonstration payment.',
        'missing_payment' => 'Purchase completed, but payment details were not found.',
        'sold_warning' => 'This car is no longer available for sale.',
        'empty_title' => 'No requests yet',
        'empty_description' => 'Purchase requests for your cars will appear here.'
    ]
];

$tSeller = $sellerTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];
$message = '';

// Қауіпсіздік токені
if (empty($_SESSION['seller_requests_token'])) {
    $_SESSION['seller_requests_token'] = bin2hex(random_bytes(32));
}

// Өтінімнің күйін өзгерту
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';
    $requestId = (int)($_POST['request_id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['seller_requests_token'], $token)
    ) {
        http_response_code(403);
        die($tSeller['security_error']);
    }

    if (
        $requestId > 0 &&
        in_array($newStatus, ['accepted', 'rejected'], true)
    ) {

        try {

            $pdo->beginTransaction();

            // Өтінімге тиесілі автокөлікті анықтау
            $stmt = $pdo->prepare("
                SELECT car_id
                FROM purchase_requests
                WHERE id = ?
                AND seller_id = ?
            ");

            $stmt->execute([$requestId, $userId]);

            $carId = $stmt->fetchColumn();

            if (!$carId) {
                throw new RuntimeException(
                    $tSeller['request_not_found']
                );
            }

            // Автокөліктің мәртебесін тексеру
            $stmt = $pdo->prepare("
                SELECT id, status
                FROM cars
                WHERE id = ?
                AND user_id = ?
                FOR UPDATE
            ");

            $stmt->execute([$carId, $userId]);

            $car = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$car || $car['status'] !== 'available') {
                throw new RuntimeException(
                    $tSeller['car_unavailable']
                );
            }

            // Тек күтілудегі өтінімді өзгерту
            $stmt = $pdo->prepare("
                UPDATE purchase_requests
                SET status = ?
                WHERE id = ?
                AND seller_id = ?
                AND car_id = ?
                AND status = 'pending'
            ");

            $stmt->execute([
                $newStatus,
                $requestId,
                $userId,
                $carId
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    $tSeller['update_error']
                );
            }

            $pdo->commit();

            $message = $newStatus === 'accepted'
                ? $tSeller['accepted_success']
                : $tSeller['rejected_success'];

        } catch (Throwable $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());

            $message = $tSeller['error'];
        }
    }
}

// Сатушыға келген өтінімдер
$stmt = $pdo->prepare("
    SELECT
        pr.id,
        pr.car_id,
        pr.status,
        pr.created_at,
        pr.buyer_id,
        pr.seller_id,
        c.brand,
        c.model,
        c.year,
        c.price,
        c.status AS car_status,
        u.name AS buyer_name,
        u.email AS buyer_email,
        p.id AS payment_id,
        p.car_name AS payment_car_name,
        p.amount AS payment_amount,
        p.payment_date,
        p.card_last_four
    FROM purchase_requests pr
    LEFT JOIN cars c
        ON pr.car_id = c.id
    LEFT JOIN users u
        ON pr.buyer_id = u.id
    LEFT JOIN payments p
        ON pr.id = p.request_id
        AND p.seller_id = pr.seller_id
        AND p.status = 'completed'
    WHERE pr.seller_id = ?
    ORDER BY pr.created_at DESC
");

$stmt->execute([$userId]);

$sellerRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'header.php';

// Өтінім мәртебелерін аудару
function sellerRequestStatus($status, $texts) {

    $allowedStatuses = [
        'pending',
        'accepted',
        'rejected',
        'completed'
    ];

    if (in_array($status, $allowedStatuses, true)) {
        return $texts[$status];
    }

    return $texts['unknown'];
}
?>

<style>

.requests-page {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 20px;
    color: #343a29;
}

.requests-page h1 {
    color: #515b32;
    margin-bottom: 10px;
}

.requests-description {
    color: #777;
    margin-bottom: 25px;
}

.request-message {
    background: #edf0e3;
    color: #515b32;
    padding: 14px;
    border-radius: 10px;
    margin-bottom: 20px;
}

.request-card {
    background: #fff;
    border: 1px solid #e5e8dc;
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

.request-card h3 {
    color: #515b32;
    margin-top: 0;
}

.request-card p {
    margin: 9px 0;
}

.request-status {
    display: inline-block;
    padding: 7px 13px;
    border-radius: 20px;
    font-weight: 600;
    margin: 8px 0;
}

.status-pending {
    background: #fff2d9;
    color: #9b742b;
}

.status-accepted {
    background: #edf0e3;
    color: #515b32;
}

.status-rejected {
    background: #fbe8e8;
    color: #b74747;
}

.status-completed {
    background: #dcebd8;
    color: #386b32;
}

.request-actions {
    display: flex;
    gap: 10px;
    margin-top: 18px;
    flex-wrap: wrap;
}

.request-actions button {
    border: none;
    border-radius: 9px;
    padding: 11px 18px;
    cursor: pointer;
    font-weight: 600;
}

.accept-button {
    background: #697343;
    color: white;
}

.accept-button:hover {
    background: #515b32;
}

.reject-button {
    background: #f1e5e3;
    color: #8b3d35;
}

.reject-button:hover {
    background: #ead4d0;
}

.empty-requests {
    background: white;
    border-radius: 15px;
    padding: 35px;
    text-align: center;
    color: #777;
}

/* Сатып алу аяқталған кездегі ақпарат */

.sale-completed-box {
    background: #edf0e3;
    border: 1px solid #d8dfc9;
    border-radius: 12px;
    padding: 20px;
    margin-top: 18px;
}

.sale-completed-box h4 {
    margin-top: 0;
    color: #515b32;
    font-size: 18px;
}

.sale-amount {
    font-size: 24px;
    font-weight: 700;
    color: #515b32;
}

.receipt-button {
    display: inline-block;
    background: #697343;
    color: white;
    text-decoration: none;
    border-radius: 9px;
    padding: 12px 20px;
    margin-top: 12px;
    font-weight: 600;
}

.receipt-button:hover {
    background: #515b32;
    color: white;
}

.waiting-payment {
    background: #f5f6f0;
    color: #697343;
    padding: 15px;
    border-radius: 10px;
    margin-top: 15px;
    line-height: 1.6;
}

.sold-warning {
    background: #fbe8e8;
    color: #b74747;
    padding: 15px;
    border-radius: 10px;
    margin-top: 15px;
}

.demo-notice {
    color: #777;
    font-size: 13px;
    line-height: 1.5;
    margin-top: 12px;
}

@media(max-width: 600px) {

    .request-card {
        padding: 16px;
    }

    .sale-amount {
        font-size: 21px;
    }

    .sale-completed-box {
        padding: 15px;
    }
}

</style>

<main class="requests-page">

    <h1>
        <?= $tSeller['title'] ?>
    </h1>

    <p class="requests-description">

        <?= $tSeller['description'] ?>

    </p>

    <?php if ($message !== ''): ?>

        <div class="request-message">

            <?= htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </div>

    <?php endif; ?>

    <?php if (!empty($sellerRequests)): ?>

        <?php foreach ($sellerRequests as $request): ?>

            <?php

            $carName = !empty($request['payment_car_name'])
                ? $request['payment_car_name']
                : trim(
                    ($request['brand'] ?? '') . ' ' .
                    ($request['model'] ?? '')
                );

            if ($carName === '') {
                $carName = $tSeller['unavailable'];
            }

            $displayPrice = !empty($request['payment_id'])
                ? $request['payment_amount']
                : $request['price'];

            $isAvailable = (
                $request['car_status'] === 'available'
            );

            $statusClass = [
                'pending' => 'status-pending',
                'accepted' => 'status-accepted',
                'rejected' => 'status-rejected',
                'completed' => 'status-completed'
            ][$request['status']] ?? 'status-pending';

            ?>

            <div class="request-card">

                <h3>

                    <?= htmlspecialchars(
                        $carName,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h3>

                <?php if (!empty($request['year'])): ?>

                    <p>

                        <strong>
                            <?= $tSeller['year'] ?>
                        </strong>

                        <?= (int)$request['year'] ?>

                    </p>

                <?php endif; ?>

                <p>

                    <strong>
                        <?= $tSeller['price'] ?>
                    </strong>

                    <?php if ($displayPrice !== null): ?>

                        <?= number_format(
                            (float)$displayPrice,
                            0,
                            '.',
                            ' '
                        ) ?> ₸

                    <?php else: ?>

                        <?= $tSeller['not_specified'] ?>

                    <?php endif; ?>

                </p>

                <p>

                    <strong>
                        <?= $tSeller['buyer'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $request['buyer_name'] ?? $tSeller['unknown'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tSeller['email'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $request['buyer_email'] ?? $tSeller['not_specified'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tSeller['date'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $request['created_at'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <div class="request-status <?= $statusClass ?>">

                    <?= htmlspecialchars(
                        sellerRequestStatus(
                            $request['status'],
                            $tSeller
                        ),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

                <?php if (!empty($request['payment_id'])): ?>

                    <!-- Сатып алу сәтті аяқталды -->

                    <div class="sale-completed-box">

                        <h4>

                            <?= $tSeller['sale_success'] ?>

                        </h4>

                        <p>

                            <?= $tSeller['payment_success'] ?>

                        </p>

                        <p>

                            <strong>
                                <?= $tSeller['amount'] ?>
                            </strong>

                        </p>

                        <div class="sale-amount">

                            <?= number_format(
                                (float)$request['payment_amount'],
                                0,
                                '.',
                                ' '
                            ) ?> ₸

                        </div>

                        <p>

                            <strong>
                                <?= $tSeller['card'] ?>
                            </strong>

                            •••• •••• ••••

                            <?= htmlspecialchars(
                                $request['card_last_four'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>

                        <p>

                            <strong>
                                <?= $tSeller['payment_date'] ?>
                            </strong>

                            <?= htmlspecialchars(
                                $request['payment_date'] ?? '',
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>

                        <a
                            href="receipt.php?id=<?= (int)$request['payment_id'] ?>&lang=<?= urlencode($lang) ?>"
                            class="receipt-button"
                        >

                            <?= $tSeller['receipt'] ?>

                        </a>

                        <p class="demo-notice">

                            <?= $tSeller['demo_notice'] ?>

                        </p>

                    </div>

                <?php elseif (
                    $request['status'] === 'pending' &&
                    $isAvailable
                ): ?>

                    <!-- Өтінімді қабылдау немесе қабылдамау -->

                    <form method="POST" class="request-actions">

                        <input
                            type="hidden"
                            name="csrf_token"
                            value="<?= htmlspecialchars(
                                $_SESSION['seller_requests_token'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>"
                        >

                        <input
                            type="hidden"
                            name="request_id"
                            value="<?= (int)$request['id'] ?>"
                        >

                        <button
                            type="submit"
                            name="status"
                            value="accepted"
                            class="accept-button"
                        >

                            <?= $tSeller['accept'] ?>

                        </button>

                        <button
                            type="submit"
                            name="status"
                            value="rejected"
                            class="reject-button"
                        >

                            <?= $tSeller['reject'] ?>

                        </button>

                    </form>

                <?php elseif (
                    $request['status'] === 'accepted' &&
                    $isAvailable
                ): ?>

                    <div class="waiting-payment">

                        <?= $tSeller['waiting_payment'] ?>

                    </div>

                <?php elseif (
                    $request['status'] === 'completed'
                ): ?>

                    <div class="sold-warning">

                        <?= $tSeller['missing_payment'] ?>

                    </div>

                <?php elseif (!$isAvailable): ?>

                    <div class="sold-warning">

                        <?= $tSeller['sold_warning'] ?>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="empty-requests">

            <h3>

                <?= $tSeller['empty_title'] ?>

            </h3>

            <p>

                <?= $tSeller['empty_description'] ?>

            </p>

        </div>

    <?php endif; ?>

</main>

<?php require_once 'footer.php'; ?>