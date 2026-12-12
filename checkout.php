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
$checkoutTexts = [

    'kz' => [
        'title' => 'Сатып алуды рәсімдеу',
        'demo_title' => 'Демонстрациялық төлем',
        'demo_description' => 'Бұл оқу жобасына арналған төлем жүйесі. Нақты ақша алынбайды. Нақты банк картасының мәліметтері сұралмайды.',
        'selected_car' => 'Таңдалған автокөлік',
        'year' => 'Шыққан жылы:',
        'amount' => 'Демонстрациялық төлем сомасы:',
        'payment_method' => 'Төлем әдісі',
        'demo_card' => 'DEMO CARD',
        'confirm' => 'Демонстрациялық сатып алуды растайсыз ба?',
        'confirm_payment' => 'Төлемді растау',
        'no_card' => 'Сізде демонстрациялық карта жоқ. Алдымен тест картасын қосыңыз.',
        'add_card' => 'Демонстрациялық карта қосу',
        'back' => 'Менің өтінімдеріме оралу',
        'not_found' => 'Өтінім табылмады немесе рұқсатыңыз жоқ.',
        'security_error' => 'Қауіпсіздік қатесі!',
        'request_not_found' => 'Өтінім табылмады.',
        'not_accepted' => 'Өтінім әлі қабылданбаған немесе аяқталған.',
        'sold' => 'Бұл автокөлік сатылып кеткен.',
        'invalid_car' => 'Автокөлік мәліметтері жарамсыз.',
        'card_required' => 'Алдымен демонстрациялық карта қосыңыз.',
        'unavailable' => 'Автокөлік енді сатылымда жоқ.',
        'request_error' => 'Өтінімді аяқтау мүмкін болмады.',
        'payment_error' => 'Төлемді аяқтау мүмкін болмады.',
        'purchase_unavailable' => 'Бұл өтінім бойынша сатып алу мүмкін емес немесе мәміле аяқталған.'
    ],

    'ru' => [
        'title' => 'Оформление покупки',
        'demo_title' => 'Демонстрационный платёж',
        'demo_description' => 'Платёжная система предназначена для учебного проекта. Реальные деньги не списываются. Данные настоящей банковской карты не запрашиваются.',
        'selected_car' => 'Выбранный автомобиль',
        'year' => 'Год выпуска:',
        'amount' => 'Сумма демонстрационного платежа:',
        'payment_method' => 'Способ оплаты',
        'demo_card' => 'DEMO CARD',
        'confirm' => 'Подтвердить демонстрационную покупку?',
        'confirm_payment' => 'Подтвердить оплату',
        'no_card' => 'У вас нет демонстрационной карты. Сначала добавьте тестовую карту.',
        'add_card' => 'Добавить демонстрационную карту',
        'back' => 'Вернуться к моим заявкам',
        'not_found' => 'Заявка не найдена или у вас нет доступа.',
        'security_error' => 'Ошибка безопасности!',
        'request_not_found' => 'Заявка не найдена.',
        'not_accepted' => 'Заявка ещё не принята или уже завершена.',
        'sold' => 'Этот автомобиль уже продан.',
        'invalid_car' => 'Некорректные данные автомобиля.',
        'card_required' => 'Сначала добавьте демонстрационную карту.',
        'unavailable' => 'Автомобиль больше не продаётся.',
        'request_error' => 'Не удалось завершить заявку.',
        'payment_error' => 'Не удалось завершить платёж.',
        'purchase_unavailable' => 'Покупка по этой заявке невозможна или сделка уже завершена.'
    ],

    'en' => [
        'title' => 'Complete your purchase',
        'demo_title' => 'Demonstration payment',
        'demo_description' => 'This payment system is intended for an educational project. No real money is charged. Real bank card details are not requested.',
        'selected_car' => 'Selected car',
        'year' => 'Year of manufacture:',
        'amount' => 'Demonstration payment amount:',
        'payment_method' => 'Payment method',
        'demo_card' => 'DEMO CARD',
        'confirm' => 'Do you confirm this demonstration purchase?',
        'confirm_payment' => 'Confirm payment',
        'no_card' => 'You do not have a demonstration card. Please add a test card first.',
        'add_card' => 'Add demonstration card',
        'back' => 'Return to my requests',
        'not_found' => 'Request not found or access denied.',
        'security_error' => 'Security error!',
        'request_not_found' => 'Request not found.',
        'not_accepted' => 'The request has not been accepted or is already completed.',
        'sold' => 'This car has already been sold.',
        'invalid_car' => 'Invalid car information.',
        'card_required' => 'Please add a demonstration card first.',
        'unavailable' => 'This car is no longer available for sale.',
        'request_error' => 'Unable to complete the request.',
        'payment_error' => 'Unable to complete the payment.',
        'purchase_unavailable' => 'Purchase is unavailable for this request or the transaction has already been completed.'
    ]
];

$tCheckout = $checkoutTexts[$lang];

require_once 'db.php';

// Пайдаланушыны тексеру
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];
$requestId = (int)($_GET['request_id'] ?? 0);
$message = '';

// Қауіпсіздік токені
if (empty($_SESSION['checkout_token'])) {
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
}

// Өтінім мен автокөлік мәліметтерін алу
$sql = "
    SELECT
        pr.id AS request_id,
        pr.car_id,
        pr.buyer_id,
        pr.seller_id,
        pr.status AS request_status,
        c.brand,
        c.model,
        c.year,
        c.price,
        c.user_id AS owner_id,
        c.status AS car_status
    FROM purchase_requests pr
    INNER JOIN cars c ON pr.car_id = c.id
    WHERE pr.id = ? AND pr.buyer_id = ?
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$requestId, $userId]);

$purchase = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$purchase) {
    http_response_code(404);
    die($tCheckout['not_found']);
}

// Демонстрациялық картаны алу
$stmt = $pdo->prepare("
    SELECT * FROM demo_cards
    WHERE user_id = ?
    ORDER BY id DESC
    LIMIT 1
");

$stmt->execute([$userId]);

$demoCard = $stmt->fetch(PDO::FETCH_ASSOC);

// Төлемді растау
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['checkout_token'], $token)
    ) {
        http_response_code(403);
        die($tCheckout['security_error']);
    }

    try {

        $pdo->beginTransaction();

        // Өтінім мен автокөлікті қайта тексеру
        $stmt = $pdo->prepare($sql . " FOR UPDATE");

        $stmt->execute([$requestId, $userId]);

        $lockedPurchase = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$lockedPurchase) {
            throw new RuntimeException(
                $tCheckout['request_not_found']
            );
        }

        $purchase = $lockedPurchase;

        if ($purchase['request_status'] !== 'accepted') {
            throw new RuntimeException(
                $tCheckout['not_accepted']
            );
        }

        if ($purchase['car_status'] !== 'available') {
            throw new RuntimeException(
                $tCheckout['sold']
            );
        }

        if (
            (int)$purchase['owner_id'] !==
            (int)$purchase['seller_id'] ||
            (int)$purchase['seller_id'] === $userId ||
            (float)$purchase['price'] <= 0
        ) {
            throw new RuntimeException(
                $tCheckout['invalid_car']
            );
        }

        // Демонстрациялық картаны қайта тексеру
        $stmt = $pdo->prepare("
            SELECT * FROM demo_cards
            WHERE user_id = ?
            ORDER BY id DESC
            LIMIT 1 FOR UPDATE
        ");

        $stmt->execute([$userId]);

        $demoCard = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$demoCard) {
            throw new RuntimeException(
                $tCheckout['card_required']
            );
        }

        $carName = $purchase['brand'] . ' ' .
                   $purchase['model'];

        // Демонстрациялық төлемді сақтау
        $stmt = $pdo->prepare("
            INSERT INTO payments (
                request_id,
                car_id,
                buyer_id,
                seller_id,
                car_name,
                amount,
                card_last_four,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, 'completed')
        ");

        $stmt->execute([
            $requestId,
            $purchase['car_id'],
            $userId,
            $purchase['seller_id'],
            $carName,
            $purchase['price'],
            $demoCard['card_last_four']
        ]);

        // Автокөлікті сатылды деп белгілеу
        $stmt = $pdo->prepare("
            UPDATE cars
            SET status = 'sold'
            WHERE id = ?
            AND status = 'available'
        ");

        $stmt->execute([
            $purchase['car_id']
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                $tCheckout['unavailable']
            );
        }

        // Өтінімді аяқтау
        $stmt = $pdo->prepare("
            UPDATE purchase_requests
            SET status = 'completed'
            WHERE id = ?
            AND buyer_id = ?
            AND status = 'accepted'
        ");

        $stmt->execute([
            $requestId,
            $userId
        ]);

        if ($stmt->rowCount() !== 1) {
            throw new RuntimeException(
                $tCheckout['request_error']
            );
        }

        // Басқа сатып алушылардың өтінімдерін жабу
        $stmt = $pdo->prepare("
            UPDATE purchase_requests
            SET status = 'rejected'
            WHERE car_id = ?
            AND id != ?
            AND status IN ('pending', 'accepted')
        ");

        $stmt->execute([
            $purchase['car_id'],
            $requestId
        ]);

        $pdo->commit();

        unset($_SESSION['checkout_token']);

        header(
            "Location: my_requests.php?lang=" .
            urlencode($lang)
        );

        exit;

    } catch (Throwable $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        if (
            $e instanceof RuntimeException &&
            !($e instanceof PDOException)
        ) {
            $message = $e->getMessage();

        } else {

            $message = $tCheckout['payment_error'];

            error_log($e->getMessage());
        }
    }
}

require_once 'header.php';
?>

<style>

.checkout-page {
    max-width: 850px;
    margin: 45px auto;
    padding: 0 20px;
    color: #343a29;
    font-family: Arial, sans-serif;
}

.checkout-page h1 {
    color: #515b32;
    text-align: center;
    margin-bottom: 25px;
}

.checkout-box {
    background: white;
    padding: 30px;
    border-radius: 22px;
    border: 1px solid #e5e8dc;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
    margin-bottom: 22px;
}

.checkout-box h2 {
    color: #515b32;
    margin-top: 0;
}

.checkout-box p {
    line-height: 1.6;
}

.checkout-price {
    font-size: 30px;
    font-weight: bold;
    color: #515b32;
    margin: 18px 0;
}

.demo-warning {
    padding: 18px;
    background: #edf0e3;
    color: #515b32;
    border-radius: 14px;
    line-height: 1.6;
    margin-bottom: 22px;
}

.payment-card {
    max-width: 350px;
    min-height: 190px;
    box-sizing: border-box;
    padding: 25px;
    border-radius: 22px;
    background: linear-gradient(
        135deg, #697343, #343d22
    );
    color: white;
    margin-bottom: 25px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}

.payment-card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
}

.payment-card-logo {
    font-size: 22px;
    font-weight: bold;
}

.payment-card-type {
    font-size: 11px;
    letter-spacing: 1px;
}

.payment-chip {
    width: 42px;
    height: 30px;
    background: linear-gradient(
        135deg, #e8d5a2, #b8a06b
    );
    border-radius: 7px;
    margin: 20px 0;
}

.payment-number {
    font-size: 21px;
    letter-spacing: 2px;
    margin-bottom: 20px;
}

.payment-holder {
    font-size: 14px;
    text-transform: uppercase;
    font-weight: bold;
    overflow-wrap: anywhere;
}

.checkout-button {
    display: inline-block;
    box-sizing: border-box;
    width: 100%;
    background: #697343;
    color: white;
    padding: 16px 22px;
    border: none;
    border-radius: 13px;
    text-decoration: none;
    text-align: center;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.checkout-button:hover {
    background: #515b32;
    color: white;
}

.checkout-back {
    display: inline-block;
    margin-top: 15px;
    color: #697343;
    text-decoration: none;
    font-weight: 600;
}

.checkout-error {
    padding: 15px;
    border-radius: 12px;
    background: #f8e7e7;
    color: #a33c3c;
    margin-bottom: 20px;
}

@media (max-width: 500px) {

    .checkout-box {
        padding: 20px;
    }

    .payment-number {
        font-size: 16px;
    }

    .checkout-price {
        font-size: 25px;
    }
}

</style>

<main class="checkout-page">

    <h1>
        <?= $tCheckout['title'] ?>
    </h1>

    <div class="demo-warning">

        <strong>
            <?= $tCheckout['demo_title'] ?>
        </strong>

        <br>

        <?= $tCheckout['demo_description'] ?>

    </div>

    <?php if ($message !== ''): ?>

        <div class="checkout-error">

            <?= htmlspecialchars(
                $message,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </div>

    <?php endif; ?>

    <div class="checkout-box">

        <h2>
            <?= $tCheckout['selected_car'] ?>
        </h2>

        <h3>

            <?= htmlspecialchars(
                $purchase['brand'] . ' ' .
                $purchase['model'],
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </h3>

        <p>

            <strong>
                <?= $tCheckout['year'] ?>
            </strong>

            <?= (int)$purchase['year'] ?>

        </p>

        <p>
            <?= $tCheckout['amount'] ?>
        </p>

        <div class="checkout-price">

            <?= number_format(
                (float)$purchase['price'],
                0,
                '.',
                ' '
            ) ?> ₸

        </div>

    </div>

    <div class="checkout-box">

        <h2>
            <?= $tCheckout['payment_method'] ?>
        </h2>

        <?php if (
            $purchase['car_status'] !== 'available' ||
            $purchase['request_status'] !== 'accepted'
        ): ?>

            <div class="checkout-error">

                <?= $tCheckout['purchase_unavailable'] ?>

            </div>

        <?php elseif ($demoCard): ?>

            <div class="payment-card">

                <div class="payment-card-top">

                    <div class="payment-card-logo">

                        AutoMarket

                    </div>

                    <div class="payment-card-type">

                        <?= $tCheckout['demo_card'] ?>

                    </div>

                </div>

                <div class="payment-chip"></div>

                <div class="payment-number">

                    •••• •••• ••••

                    <?= htmlspecialchars(
                        $demoCard['card_last_four'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

                <div class="payment-holder">

                    <?= htmlspecialchars(
                        $demoCard['card_holder'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </div>

            </div>

            <form
                method="POST"
                action="checkout.php?request_id=<?= $requestId ?>&lang=<?= urlencode($lang) ?>"
                onsubmit="return confirm(this.dataset.confirm);"
                data-confirm="<?= htmlspecialchars(
                    $tCheckout['confirm'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['checkout_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <button
                    type="submit"
                    class="checkout-button"
                >

                    <?= $tCheckout['confirm_payment'] ?> —

                    <?= number_format(
                        (float)$purchase['price'],
                        0,
                        '.',
                        ' '
                    ) ?> ₸

                </button>

            </form>

        <?php else: ?>

            <p>

                <?= $tCheckout['no_card'] ?>

            </p>

            <a
                href="my_cards.php?lang=<?= urlencode($lang) ?>"
                class="checkout-button"
            >

                <?= $tCheckout['add_card'] ?>

            </a>

        <?php endif; ?>

        <a
            href="my_requests.php?lang=<?= urlencode($lang) ?>"
            class="checkout-back"
        >

            ← <?= $tCheckout['back'] ?>

        </a>

    </div>

</main>

<?php require_once 'footer.php'; ?>