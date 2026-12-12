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
$receiptTexts = [

    'kz' => [
        'title' => 'Сатып алу сәтті аяқталды!',
        'subtitle' => 'Демонстрациялық электрондық түбіртек',
        'number' => 'Түбіртек нөмірі',
        'car' => 'Автокөлік',
        'buyer' => 'Сатып алушы',
        'seller' => 'Сатушы',
        'method' => 'Төлем әдісі',
        'date' => 'Төлем күні',
        'status' => 'Төлем мәртебесі',
        'completed' => 'Сәтті аяқталды',
        'total' => 'Жалпы сома',
        'unknown' => 'Белгісіз',
        'notice' => 'Бұл түбіртек оқу жобасына арналған. Нақты ақша алынған жоқ. Фискалдық чек болып саналмайды.',
        'thanks' => 'AutoMarket платформасын таңдағаныңызға рақмет!',
        'print' => 'Түбіртекті басып шығару',
        'back' => 'Жеке кабинетке оралу',
        'not_found' => 'Түбіртек табылмады немесе рұқсатыңыз жоқ.'
    ],

    'ru' => [
        'title' => 'Покупка успешно завершена!',
        'subtitle' => 'Демонстрационная электронная квитанция',
        'number' => 'Номер квитанции',
        'car' => 'Автомобиль',
        'buyer' => 'Покупатель',
        'seller' => 'Продавец',
        'method' => 'Способ оплаты',
        'date' => 'Дата платежа',
        'status' => 'Статус платежа',
        'completed' => 'Успешно завершён',
        'total' => 'Общая сумма',
        'unknown' => 'Неизвестно',
        'notice' => 'Эта квитанция предназначена для учебного проекта. Реальные деньги не списывались. Не является фискальным чеком.',
        'thanks' => 'Спасибо, что выбрали платформу AutoMarket!',
        'print' => 'Распечатать квитанцию',
        'back' => 'Вернуться в личный кабинет',
        'not_found' => 'Квитанция не найдена или у вас нет доступа.'
    ],

    'en' => [
        'title' => 'Purchase successfully completed!',
        'subtitle' => 'Demonstration electronic receipt',
        'number' => 'Receipt number',
        'car' => 'Car',
        'buyer' => 'Buyer',
        'seller' => 'Seller',
        'method' => 'Payment method',
        'date' => 'Payment date',
        'status' => 'Payment status',
        'completed' => 'Successfully completed',
        'total' => 'Total amount',
        'unknown' => 'Unknown',
        'notice' => 'This receipt is intended for an educational project. No real money was charged. It is not a fiscal receipt.',
        'thanks' => 'Thank you for choosing AutoMarket!',
        'print' => 'Print receipt',
        'back' => 'Return to profile',
        'not_found' => 'Receipt not found or access denied.'
    ]
];

$tReceipt = $receiptTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];
$paymentId = (int)($_GET['id'] ?? 0);

// Төлем мәліметтерін алу
$stmt = $pdo->prepare("
    SELECT
        p.*,
        b.name AS buyer_name,
        s.name AS seller_name
    FROM payments p
    LEFT JOIN users b
        ON p.buyer_id = b.id
    LEFT JOIN users s
        ON p.seller_id = s.id
    WHERE p.id = ?
    AND (p.buyer_id = ? OR p.seller_id = ?)
    AND p.status = 'completed'
");

$stmt->execute([
    $paymentId,
    $userId,
    $userId
]);

$receipt = $stmt->fetch(PDO::FETCH_ASSOC);

// Түбіртекті тексеру
if (!$receipt) {
    http_response_code(404);
    die($tReceipt['not_found']);
}

// Түбіртектің жеке нөмірі
$receiptNumber = str_pad(
    (string)$receipt['id'],
    6,
    '0',
    STR_PAD_LEFT
);

require_once 'header.php';
?>

<style>

.receipt-page {
    min-height: 650px;
    padding: 45px 20px;
    background: #f5f6f0;
    font-family: Arial, sans-serif;
    color: #343a29;
}

.receipt-card {
    max-width: 570px;
    margin: 0 auto;
    padding: 35px;
    background: white;
    border-radius: 24px;
    border: 1px solid #e5e8dc;
    box-shadow: 0 12px 35px rgba(52,58,41,0.08);
}

.receipt-logo {
    text-align: center;
    font-size: 30px;
    font-weight: 800;
    color: #343a29;
    margin-bottom: 25px;
}

.receipt-logo span {
    color: #697343;
}

.success-icon {
    width: 75px;
    height: 75px;
    border-radius: 50%;
    margin: 0 auto 20px;
    background: #edf0e3;
    color: #697343;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 40px;
    font-weight: bold;
}

.receipt-title {
    text-align: center;
    font-size: 24px;
    color: #515b32;
    margin-bottom: 10px;
}

.receipt-subtitle {
    text-align: center;
    color: #858a75;
    font-size: 14px;
    margin-bottom: 30px;
}

.receipt-details {
    border-top: 1px dashed #d9ddce;
    border-bottom: 1px dashed #d9ddce;
    padding: 15px 0;
}

.receipt-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 13px 0;
    border-bottom: 1px solid #f0f2e8;
    font-size: 14px;
}

.receipt-row:last-child {
    border-bottom: none;
}

.receipt-label {
    color: #858a75;
}

.receipt-value {
    color: #343a29;
    font-weight: 600;
    text-align: right;
    overflow-wrap: anywhere;
}

.receipt-status {
    background: #edf0e3;
    color: #515b32;
    padding: 7px 12px;
    border-radius: 20px;
    font-size: 12px;
    text-align: center;
}

.receipt-total {
    text-align: center;
    padding: 25px 0;
}

.receipt-total p {
    color: #858a75;
    font-size: 14px;
    margin-bottom: 10px;
}

.receipt-amount {
    font-size: 34px;
    font-weight: bold;
    color: #515b32;
}

.receipt-notice {
    background: #f5f6f0;
    border-radius: 12px;
    padding: 15px;
    color: #697343;
    font-size: 12px;
    text-align: center;
    line-height: 1.7;
    margin-bottom: 20px;
}

.receipt-print {
    display: block;
    width: 100%;
    border: none;
    border-radius: 13px;
    padding: 16px;
    background: #697343;
    color: white;
    font-size: 15px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s;
}

.receipt-print:hover {
    background: #515b32;
}

.receipt-back {
    display: block;
    text-align: center;
    color: #697343;
    text-decoration: none;
    margin-top: 18px;
    font-weight: 600;
    font-size: 14px;
}

.receipt-back:hover {
    color: #515b32;
}

@media (max-width: 500px) {

    .receipt-card {
        padding: 23px 18px;
    }

    .receipt-amount {
        font-size: 27px;
    }

    .receipt-row {
        font-size: 12px;
        gap: 12px;
    }
}

@media print {

    header,
    .header,
    footer,
    .receipt-print,
    .receipt-back {
        display: none !important;
    }

    .receipt-page {
        background: white;
        padding: 0;
        min-height: auto;
    }

    .receipt-card {
        box-shadow: none;
        margin: 0 auto;
        border: 1px solid #ddd;
    }
}

</style>

<main class="receipt-page">

    <div class="receipt-card">

        <div class="receipt-logo">
            Auto<span>Market</span>
        </div>

        <div class="success-icon">✓</div>

        <h1 class="receipt-title">

            <?= $tReceipt['title'] ?>

        </h1>

        <p class="receipt-subtitle">

            <?= $tReceipt['subtitle'] ?>

        </p>

        <div class="receipt-details">

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['number'] ?>

                </span>

                <span class="receipt-value">

                    №<?= htmlspecialchars(
                        $receiptNumber,
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['car'] ?>

                </span>

                <span class="receipt-value">

                    <?= htmlspecialchars(
                        $receipt['car_name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['buyer'] ?>

                </span>

                <span class="receipt-value">

                    <?= htmlspecialchars(
                        $receipt['buyer_name'] ?? $tReceipt['unknown'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['seller'] ?>

                </span>

                <span class="receipt-value">

                    <?= htmlspecialchars(
                        $receipt['seller_name'] ?? $tReceipt['unknown'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['method'] ?>

                </span>

                <span class="receipt-value">

                    DEMO ••••

                    <?= htmlspecialchars(
                        $receipt['card_last_four'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['date'] ?>

                </span>

                <span class="receipt-value">

                    <?= htmlspecialchars(
                        $receipt['payment_date'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </span>

            </div>

            <div class="receipt-row">

                <span class="receipt-label">

                    <?= $tReceipt['status'] ?>

                </span>

                <span class="receipt-status">

                    <?= $tReceipt['completed'] ?>

                </span>

            </div>

        </div>

        <div class="receipt-total">

            <p>

                <?= $tReceipt['total'] ?>

            </p>

            <div class="receipt-amount">

                <?= number_format(
                    (float)$receipt['amount'],
                    0,
                    '.',
                    ' '
                ) ?> ₸

            </div>

        </div>

        <div class="receipt-notice">

            <?= $tReceipt['notice'] ?>

            <br>

            <?= $tReceipt['thanks'] ?>

        </div>

        <button
            type="button"
            class="receipt-print"
            onclick="window.print()"
        >

            <?= $tReceipt['print'] ?>

        </button>

        <a
            href="profile.php?lang=<?= urlencode($lang) ?>"
            class="receipt-back"
        >

            ← <?= $tReceipt['back'] ?>

        </a>

    </div>

</main>

<?php require_once 'footer.php'; ?>