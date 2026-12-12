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
$buyerTexts = [

    'kz' => [
        'title' => 'Менің өтінімдерім',
        'description' => 'Сатып алуға жіберген өтінімдеріңнің мәртебесін осы жерден көре аласың.',
        'year' => 'Жылы:',
        'price' => 'Бағасы:',
        'seller' => 'Сатушы:',
        'seller_email' => 'Сатушының email-і:',
        'date' => 'Өтінім күні:',
        'unknown' => 'Белгісіз',
        'not_specified' => 'Көрсетілмеген',
        'pending' => 'Күтуде',
        'accepted' => 'Қабылданды',
        'rejected' => 'Қабылданбады',
        'completed' => 'Сатып алынды',
        'purchase_completed' => 'Демонстрациялық сатып алу аяқталды',
        'receipt' => 'Электрондық түбіртек',
        'sold' => 'Автокөлік сатылып кеткен',
        'buy' => 'Сатып алу',
        'demo_note' => 'Демонстрациялық төлем. Нақты ақша алынбайды.',
        'empty_title' => 'Әзірге өтінімдер жоқ',
        'empty_description' => 'Сатып алуға өтінім жіберген кезде, ол осы жерде көрінеді.',
        'unavailable' => 'Автокөлік қолжетімсіз'
    ],

    'ru' => [
        'title' => 'Мои заявки',
        'description' => 'Здесь вы можете отслеживать статус отправленных заявок на покупку.',
        'year' => 'Год выпуска:',
        'price' => 'Цена:',
        'seller' => 'Продавец:',
        'seller_email' => 'Email продавца:',
        'date' => 'Дата заявки:',
        'unknown' => 'Неизвестно',
        'not_specified' => 'Не указано',
        'pending' => 'В ожидании',
        'accepted' => 'Принята',
        'rejected' => 'Отклонена',
        'completed' => 'Куплено',
        'purchase_completed' => 'Демонстрационная покупка завершена',
        'receipt' => 'Электронная квитанция',
        'sold' => 'Автомобиль уже продан',
        'buy' => 'Купить',
        'demo_note' => 'Демонстрационный платёж. Реальные деньги не списываются.',
        'empty_title' => 'Пока нет заявок',
        'empty_description' => 'Отправленные заявки на покупку будут отображаться здесь.',
        'unavailable' => 'Автомобиль недоступен'
    ],

    'en' => [
        'title' => 'My requests',
        'description' => 'Track the status of your submitted purchase requests here.',
        'year' => 'Year:',
        'price' => 'Price:',
        'seller' => 'Seller:',
        'seller_email' => 'Seller email:',
        'date' => 'Request date:',
        'unknown' => 'Unknown',
        'not_specified' => 'Not specified',
        'pending' => 'Pending',
        'accepted' => 'Accepted',
        'rejected' => 'Rejected',
        'completed' => 'Purchased',
        'purchase_completed' => 'Demonstration purchase completed',
        'receipt' => 'Electronic receipt',
        'sold' => 'This car has already been sold',
        'buy' => 'Buy car',
        'demo_note' => 'Demonstration payment. No real money is charged.',
        'empty_title' => 'No requests yet',
        'empty_description' => 'Your submitted purchase requests will appear here.',
        'unavailable' => 'Car unavailable'
    ]
];

$tBuyer = $buyerTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Сатып алушының өтінімдерін алу
$stmt = $pdo->prepare("
    SELECT
        pr.id,
        pr.car_id,
        pr.status,
        pr.created_at,
        c.brand,
        c.model,
        c.year,
        c.price,
        c.status AS car_status,
        u.name AS seller_name,
        u.email AS seller_email,
        p.id AS payment_id
    FROM purchase_requests pr
    LEFT JOIN cars c
        ON pr.car_id = c.id
    LEFT JOIN users u
        ON pr.seller_id = u.id
    LEFT JOIN payments p
        ON pr.id = p.request_id
        AND p.buyer_id = pr.buyer_id
        AND p.status = 'completed'
    WHERE pr.buyer_id = ?
    ORDER BY pr.created_at DESC
");

$stmt->execute([$userId]);

$buyerRequests = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'header.php';

// Өтінім мәртебесін аудару
function buyerStatusText($status, $texts) {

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

.my-requests {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 20px;
    color: #343a29;
}

.my-requests h1 {
    color: #515b32;
    margin-bottom: 10px;
}

.my-requests .description {
    color: #777;
    margin-bottom: 25px;
}

.buyer-request-card {
    background: #fff;
    border: 1px solid #e5e8dc;
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 18px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.04);
}

.buyer-request-card h3 {
    color: #515b32;
    margin-top: 0;
}

.buyer-request-card p {
    margin: 9px 0;
}

.buyer-status {
    display: inline-block;
    padding: 8px 14px;
    border-radius: 20px;
    background: #edf0e3;
    color: #515b32;
    font-weight: 600;
    margin-top: 8px;
}

.no-buyer-requests {
    background: #fff;
    padding: 35px;
    border-radius: 15px;
    text-align: center;
    color: #777;
}

/* Сатып алу батырмасы */

.purchase-actions {
    margin-top: 20px;
    padding-top: 17px;
    border-top: 1px solid #edf0e3;
}

.purchase-button {
    display: inline-block;
    padding: 13px 25px;
    background: #697343;
    color: white;
    text-decoration: none;
    border-radius: 12px;
    font-size: 15px;
    font-weight: 600;
    transition: 0.2s;
}

.purchase-button:hover {
    background: #515b32;
    color: white;
    transform: translateY(-2px);
}

.purchase-note {
    color: #858a75;
    font-size: 12px;
    margin-top: 10px;
}

.sold-message {
    display: inline-block;
    background: #f8e7e7;
    color: #a33c3c;
    padding: 10px 16px;
    border-radius: 12px;
    font-weight: 600;
}

.completed-message {
    display: inline-block;
    background: #edf0e3;
    color: #515b32;
    padding: 10px 16px;
    border-radius: 12px;
    font-weight: 600;
}

.receipt-button {
    display: inline-block;
    margin-top: 12px;
    padding: 12px 20px;
    background: #edf0e3;
    color: #515b32;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
}

.receipt-button:hover {
    background: #697343;
    color: white;
}

</style>

<main class="my-requests">

    <h1>
        <?= $tBuyer['title'] ?>
    </h1>

    <p class="description">

        <?= $tBuyer['description'] ?>

    </p>

    <?php if (!empty($buyerRequests)): ?>

        <?php foreach ($buyerRequests as $request): ?>

            <?php

            $carName = trim(
                ($request['brand'] ?? '') . ' ' .
                ($request['model'] ?? '')
            );

            if ($carName === '') {
                $carName = $tBuyer['unavailable'];
            }

            ?>

            <div class="buyer-request-card">

                <h3>

                    <?= htmlspecialchars(
                        $carName,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h3>

                <p>

                    <strong>
                        <?= $tBuyer['year'] ?>
                    </strong>

                    <?php if ($request['year'] !== null): ?>

                        <?= (int)$request['year'] ?>

                    <?php else: ?>

                        <?= $tBuyer['not_specified'] ?>

                    <?php endif; ?>

                </p>

                <p>

                    <strong>
                        <?= $tBuyer['price'] ?>
                    </strong>

                    <?php if ($request['price'] !== null): ?>

                        <?= number_format(
                            (float)$request['price'],
                            0,
                            '.',
                            ' '
                        ) ?> ₸

                    <?php else: ?>

                        <?= $tBuyer['not_specified'] ?>

                    <?php endif; ?>

                </p>

                <p>

                    <strong>
                        <?= $tBuyer['seller'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $request['seller_name'] ?? $tBuyer['unknown'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tBuyer['seller_email'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $request['seller_email'] ?? $tBuyer['not_specified'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tBuyer['date'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $request['created_at'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <div class="buyer-status">

                    <?= htmlspecialchars(
                        buyerStatusText(
                            $request['status'],
                            $tBuyer
                        ),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

                <?php if (!empty($request['payment_id'])): ?>

                    <div class="purchase-actions">

                        <div class="completed-message">

                            <?= $tBuyer['purchase_completed'] ?>

                        </div>

                        <br>

                        <a
                            href="receipt.php?id=<?= (int)$request['payment_id'] ?>&lang=<?= urlencode($lang) ?>"
                            class="receipt-button"
                        >

                            <?= $tBuyer['receipt'] ?>

                        </a>

                    </div>

                <?php elseif (
                    $request['car_status'] === 'sold'
                ): ?>

                    <div class="purchase-actions">

                        <div class="sold-message">

                            <?= $tBuyer['sold'] ?>

                        </div>

                    </div>

                <?php elseif (
                    $request['status'] === 'accepted' &&
                    $request['car_status'] === 'available'
                ): ?>

                    <div class="purchase-actions">

                        <a
                            href="checkout.php?request_id=<?= (int)$request['id'] ?>&lang=<?= urlencode($lang) ?>"
                            class="purchase-button"
                        >

                            <?= $tBuyer['buy'] ?>

                        </a>

                        <p class="purchase-note">

                            <?= $tBuyer['demo_note'] ?>

                        </p>

                    </div>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="no-buyer-requests">

            <h3>

                <?= $tBuyer['empty_title'] ?>

            </h3>

            <p>

                <?= $tBuyer['empty_description'] ?>

            </p>

        </div>

    <?php endif; ?>

</main>

<?php require_once 'footer.php'; ?>