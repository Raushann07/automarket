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
$saleHistoryTexts = [

    'kz' => [
        'title' => 'Сату тарихы',
        'description' => 'Сатқан автокөліктерім',
        'notice' => 'Бұл бөлімде демонстрациялық сату мәмілелері көрсетіледі. Нақты ақша аударылмайды.',
        'total_cars' => 'Сатылған автокөліктер',
        'total_amount' => 'Жалпы демонстрациялық сату сомасы',
        'buyer' => 'Сатып алушы:',
        'price' => 'Сатылған бағасы:',
        'method' => 'Төлем әдісі:',
        'date' => 'Сатылған күні:',
        'completed' => 'Сатылды',
        'unknown' => 'Белгісіз',
        'receipt' => 'Электрондық түбіртек',
        'empty_title' => 'Әзірге сатылған көліктер жоқ',
        'empty_description' => 'Сіздің автокөлігіңізді басқа пайдаланушы демонстрациялық түрде сатып алған кезде, ол осы жерде көрінеді.',
        'add_car' => 'Автокөлік қосу',
        'back' => 'Профильге оралу'
    ],

    'ru' => [
        'title' => 'История продаж',
        'description' => 'Мои проданные автомобили',
        'notice' => 'В этом разделе отображаются демонстрационные сделки продажи. Реальные деньги не переводятся.',
        'total_cars' => 'Проданные автомобили',
        'total_amount' => 'Общая сумма демонстрационных продаж',
        'buyer' => 'Покупатель:',
        'price' => 'Цена продажи:',
        'method' => 'Способ оплаты:',
        'date' => 'Дата продажи:',
        'completed' => 'Продано',
        'unknown' => 'Неизвестно',
        'receipt' => 'Электронная квитанция',
        'empty_title' => 'Пока нет проданных автомобилей',
        'empty_description' => 'Когда другой пользователь приобретёт ваш автомобиль в демонстрационном режиме, он появится здесь.',
        'add_car' => 'Добавить автомобиль',
        'back' => 'Вернуться в профиль'
    ],

    'en' => [
        'title' => 'Sales history',
        'description' => 'My sold cars',
        'notice' => 'This section displays demonstration sales transactions. No real money is transferred.',
        'total_cars' => 'Sold cars',
        'total_amount' => 'Total demonstration sales',
        'buyer' => 'Buyer:',
        'price' => 'Sale price:',
        'method' => 'Payment method:',
        'date' => 'Sale date:',
        'completed' => 'Sold',
        'unknown' => 'Unknown',
        'receipt' => 'Electronic receipt',
        'empty_title' => 'No sold cars yet',
        'empty_description' => 'When another user purchases your car in demonstration mode, it will appear here.',
        'add_car' => 'Add car',
        'back' => 'Return to profile'
    ]
];

$tSaleHistory = $saleHistoryTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Сату тарихын алу
$stmt = $pdo->prepare("
    SELECT
        p.*,
        u.name AS buyer_name
    FROM payments p
    LEFT JOIN users u
        ON p.buyer_id = u.id
    WHERE p.seller_id = ?
    AND p.status = 'completed'
    ORDER BY p.payment_date DESC
");

$stmt->execute([$userId]);

$saleHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Жалпы статистика
$totalSales = count($saleHistory);
$totalAmount = 0;

foreach ($saleHistory as $item) {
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
        <?= $tSaleHistory['title'] ?>
    </h1>

    <p class="history-description">

        <?= $tSaleHistory['description'] ?>

    </p>

    <div class="history-notice">

        <?= $tSaleHistory['notice'] ?>

    </div>

    <div class="history-stats">

        <div class="history-stat">

            <p>

                <?= $tSaleHistory['total_cars'] ?>

            </p>

            <h2>
                <?= $totalSales ?>
            </h2>

        </div>

        <div class="history-stat">

            <p>

                <?= $tSaleHistory['total_amount'] ?>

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

    <?php if (!empty($saleHistory)): ?>

        <?php foreach ($saleHistory as $item): ?>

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
                        <?= $tSaleHistory['buyer'] ?>
                    </strong>

                    <?= htmlspecialchars(
                        $item['buyer_name'] ??
                        $tSaleHistory['unknown'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </p>

                <p>

                    <strong>
                        <?= $tSaleHistory['price'] ?>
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
                        <?= $tSaleHistory['method'] ?>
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
                        <?= $tSaleHistory['date'] ?>
                    </strong>

                    <?= date(
                        'd.m.Y H:i',
                        strtotime($item['payment_date'])
                    ) ?>

                </p>

                <div class="history-status">

                    ✓ <?= $tSaleHistory['completed'] ?>

                </div>

                <br>

                <a
                    href="receipt.php?id=<?= (int)$item['id'] ?>&lang=<?= urlencode($lang) ?>"
                    class="history-receipt"
                >

                    <?= $tSaleHistory['receipt'] ?>

                </a>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="history-empty">

            <h3>

                <?= $tSaleHistory['empty_title'] ?>

            </h3>

            <p>

                <?= $tSaleHistory['empty_description'] ?>

            </p>

            <a
                href="add_car.php?lang=<?= urlencode($lang) ?>"
                class="history-receipt"
            >

                <?= $tSaleHistory['add_car'] ?>

            </a>

        </div>

    <?php endif; ?>

    <a
        href="profile.php?lang=<?= urlencode($lang) ?>"
        class="history-back"
    >

        ← <?= $tSaleHistory['back'] ?>

    </a>

</main>

<?php require_once 'footer.php'; ?>