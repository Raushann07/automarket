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
$purchaseHistoryTexts = [

    'kz' => [
        'title' => 'Сатып алу тарихы',
        'description' => 'Сатып алған автокөліктерім',
        'notice' => 'Бұл бөлімде демонстрациялық сатып алу мәмілелері көрсетіледі. Нақты ақша алынбайды.',
        'total_cars' => 'Сатып алынған автокөліктер',
        'total_amount' => 'Жалпы демонстрациялық төлем',
        'seller' => 'Сатушы:',
        'price' => 'Бағасы:',
        'method' => 'Төлем әдісі:',
        'date' => 'Сатып алған күні:',
        'completed' => 'Сатып алынды',
        'unknown' => 'Белгісіз',
        'receipt' => 'Электрондық түбіртек',
        'empty_title' => 'Әзірге сатып алынған көліктер жоқ',
        'empty_description' => 'Автокөлікті демонстрациялық түрде сатып алған кезде, ол осы жерде көрінеді.',
        'view_cars' => 'Автокөліктерді қарау',
        'back' => 'Профильге оралу'
    ],

    'ru' => [
        'title' => 'История покупок',
        'description' => 'Мои приобретённые автомобили',
        'notice' => 'В этом разделе отображаются демонстрационные сделки покупки. Реальные деньги не списываются.',
        'total_cars' => 'Купленные автомобили',
        'total_amount' => 'Общая сумма демонстрационных платежей',
        'seller' => 'Продавец:',
        'price' => 'Цена:',
        'method' => 'Способ оплаты:',
        'date' => 'Дата покупки:',
        'completed' => 'Куплено',
        'unknown' => 'Неизвестно',
        'receipt' => 'Электронная квитанция',
        'empty_title' => 'Пока нет купленных автомобилей',
        'empty_description' => 'Автомобили, приобретённые в демонстрационном режиме, будут отображаться здесь.',
        'view_cars' => 'Посмотреть автомобили',
        'back' => 'Вернуться в профиль'
    ],

    'en' => [
        'title' => 'Purchase history',
        'description' => 'My purchased cars',
        'notice' => 'This section displays demonstration purchase transactions. No real money is charged.',
        'total_cars' => 'Purchased cars',
        'total_amount' => 'Total demonstration payments',
        'seller' => 'Seller:',
        'price' => 'Price:',
        'method' => 'Payment method:',
        'date' => 'Purchase date:',
        'completed' => 'Purchased',
        'unknown' => 'Unknown',
        'receipt' => 'Electronic receipt',
        'empty_title' => 'No purchased cars yet',
        'empty_description' => 'Cars purchased in demonstration mode will appear here.',
        'view_cars' => 'View cars',
        'back' => 'Return to profile'
    ]
];

$tPurchaseHistory = $purchaseHistoryTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Сатып алу тарихын алу
$stmt = $pdo->prepare("
    SELECT
        p.*,
        u.name AS seller_name
    FROM payments p
    LEFT JOIN users u
        ON p.seller_id = u.id
    WHERE p.buyer_id = ?
    AND p.status = 'completed'
    ORDER BY p.payment_date DESC
");

$stmt->execute([$userId]);

$purchaseHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Жалпы статистика
$totalPurchases = count($purchaseHistory);
$totalAmount = 0;

foreach ($purchaseHistory as $item) {
    $totalAmount += (float)$item['amount'];
}

require_once 'header.php';
?>

<style>

.history-page {
    max-width: 1100px;
    min-height: 650px;
    margin: 0 auto;
    padding: 45px 20px;
    color: #343a29;
    font-family: Arial, sans-serif;
}

.history-page h1 {
    color: #515b32;
    font-size: 32px;
    margin-bottom: 10px;
}

.history-description {
    color: #858a75;
    margin-bottom: 28px;
}

.history-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.history-stat {
    background: #f5f6f0;
    border: 1px solid #e5e8dc;
    padding: 25px;
    border-radius: 18px;
}

.history-stat p {
    color: #858a75;
    font-size: 14px;
    margin: 0 0 12px;
}

.history-stat h2 {
    color: #515b32;
    font-size: 28px;
    margin: 0;
    overflow-wrap: anywhere;
}

.history-card {
    background: white;
    border: 1px solid #e5e8dc;
    border-radius: 20px;
    padding: 26px;
    margin-bottom: 20px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.04);
}

.history-card h3 {
    color: #515b32;
    font-size: 22px;
    margin-top: 0;
    padding-bottom: 16px;
    border-bottom: 1px solid #edf0e3;
}

.history-card p {
    margin: 12px 0;
    line-height: 1.5;
    font-size: 15px;
}

.history-status {
    display: inline-block;
    padding: 9px 16px;
    border-radius: 20px;
    background: #edf0e3;
    color: #515b32;
    font-weight: 600;
    margin: 10px 0;
}

.history-receipt {
    display: inline-block;
    padding: 13px 22px;
    margin-top: 15px;
    background: #697343;
    color: white;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
    font-size: 14px;
    transition: 0.2s;
}

.history-receipt:hover {
    background: #515b32;
    color: white;
    transform: translateY(-2px);
}

.history-empty {
    text-align: center;
    padding: 45px 20px;
    background: #f8f9f5;
    border: 1px solid #e5e8dc;
    border-radius: 20px;
}

.history-empty h3 {
    color: #515b32;
}

.history-empty p {
    color: #858a75;
    line-height: 1.6;
}

.history-back {
    display: inline-block;
    margin-top: 25px;
    padding: 13px 22px;
    background: #edf0e3;
    color: #515b32;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
}

.history-back:hover {
    background: #697343;
    color: white;
}

.history-notice {
    background: #edf0e3;
    color: #515b32;
    padding: 16px;
    border-radius: 12px;
    font-size: 13px;
    line-height: 1.6;
    margin-bottom: 25px;
}

@media (max-width: 600px) {

    .history-stats {
        grid-template-columns: 1fr;
    }

    .history-page h1 {
        font-size: 26px;
    }

    .history-card {
        padding: 20px;
    }

    .history-stat h2 {
        font-size: 24px;
    }
}

</style>

<main class="history-page">

    <h1>
        <?= $tPurchaseHistory['title'] ?>
    </h1>

    <p class="history-description">

        <?= $tPurchaseHistory['description'] ?>

    </p>

    <div class="history-notice">

        <?= $tPurchaseHistory['notice'] ?>

    </div>

    <div class="history-stats">

        <div class="history-stat">

            <p>

                <?= $tPurchaseHistory['total_cars'] ?>

            </p>

            <h2>
                <?= $totalPurchases ?>
            </h2>

        </div>

        <div class="history-stat">

            <p>

                <?= $tPurchaseHistory['total_amount'] ?>

            </p>

            <h2>

                <?= number_format(
                    $totalAmount,
                    0,
                    '.',
                    ' '
                ) ?> ₸

            </h2>

        </div>

    </div>

    <?php if (!empty($purchaseHistory)): ?>

        <?php foreach ($purchaseHistory as $item): ?>

            <div class="history-card">

                <h3>

                    <?= htmlspecialchars(
                        $item['car_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h3>

                <p>

                    <strong>
                        <?= $tPurchaseHistory['seller'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $item['seller_name'] ??
                        $tPurchaseHistory['unknown'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tPurchaseHistory['price'] ?>
                    </strong>

                    <?= number_format(
                        (float)$item['amount'],
                        0,
                        '.',
                        ' '
                    ) ?> ₸

                </p>

                <p>

                    <strong>
                        <?= $tPurchaseHistory['method'] ?>
                    </strong>

                    DEMO ••••

                    <?= htmlspecialchars(
                        $item['card_last_four'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tPurchaseHistory['date'] ?>
                    </strong>

                    <?= date(
                        'd.m.Y H:i',
                        strtotime($item['payment_date'])
                    ) ?>

                </p>

                <div class="history-status">

                    ✓ <?= $tPurchaseHistory['completed'] ?>

                </div>

                <br>

                <a
                    href="receipt.php?id=<?= (int)$item['id'] ?>&lang=<?= urlencode($lang) ?>"
                    class="history-receipt"
                >

                    <?= $tPurchaseHistory['receipt'] ?>

                </a>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="history-empty">

            <h3>

                <?= $tPurchaseHistory['empty_title'] ?>

            </h3>

            <p>

                <?= $tPurchaseHistory['empty_description'] ?>

            </p>

            <a
                href="cars.php?lang=<?= urlencode($lang) ?>"
                class="history-receipt"
            >

                <?= $tPurchaseHistory['view_cars'] ?>

            </a>

        </div>

    <?php endif; ?>

    <a
        href="profile.php?lang=<?= urlencode($lang) ?>"
        class="history-back"
    >

        ← <?= $tPurchaseHistory['back'] ?>

    </a>

</main>

<?php require_once 'footer.php'; ?>