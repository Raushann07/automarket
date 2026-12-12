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
$cardTexts = [

    'kz' => [
        'title' => 'Менің карталарым',
        'description' => 'Демонстрациялық төлем картасын басқару.',
        'demo_mode' => 'Демонстрациялық режим',
        'notice' => 'Бұл карта тек оқу жобасына арналған. Нақты ақша алынбайды және банк картасының деректері сұралмайды.',
        'card_holder' => 'КАРТА ИЕСІ',
        'card_type' => 'КАРТА ТҮРІ',
        'delete' => 'Картаны жою',
        'confirm_delete' => 'Картаны жойғыңыз келе ме?',
        'empty_title' => 'Әзірге карталар жоқ',
        'empty_description' => 'Сатып алуды демонстрациялық түрде жүзеге асыру үшін тест картасын қосыңыз.',
        'add' => '+ Демонстрациялық карта қосу',
        'security_error' => 'Қауіпсіздік қатесі!'
    ],

    'ru' => [
        'title' => 'Мои карты',
        'description' => 'Управление демонстрационной платёжной картой.',
        'demo_mode' => 'Демонстрационный режим',
        'notice' => 'Эта карта предназначена только для учебного проекта. Реальные деньги не списываются, данные банковской карты не запрашиваются.',
        'card_holder' => 'ВЛАДЕЛЕЦ КАРТЫ',
        'card_type' => 'ТИП КАРТЫ',
        'delete' => 'Удалить карту',
        'confirm_delete' => 'Вы хотите удалить карту?',
        'empty_title' => 'Пока нет карт',
        'empty_description' => 'Добавьте тестовую карту для совершения демонстрационных покупок.',
        'add' => '+ Добавить демонстрационную карту',
        'security_error' => 'Ошибка безопасности!'
    ],

    'en' => [
        'title' => 'My cards',
        'description' => 'Manage your demonstration payment card.',
        'demo_mode' => 'Demonstration mode',
        'notice' => 'This card is intended for educational purposes only. No real money is charged, and no bank card details are requested.',
        'card_holder' => 'CARD HOLDER',
        'card_type' => 'CARD TYPE',
        'delete' => 'Delete card',
        'confirm_delete' => 'Do you want to delete this card?',
        'empty_title' => 'No cards yet',
        'empty_description' => 'Add a test card to make demonstration purchases.',
        'add' => '+ Add demonstration card',
        'security_error' => 'Security error!'
    ]
];

$tCards = $cardTexts[$lang];

require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?lang=" . urlencode($lang));
    exit;
}

$userId = (int)$_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'User';

// Қауіпсіздік токені
if (empty($_SESSION['cards_token'])) {
    $_SESSION['cards_token'] = bin2hex(random_bytes(32));
}

// Картаны қосу немесе жою
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['cards_token'], $token)
    ) {
        http_response_code(403);
        die($tCards['security_error']);
    }

    $action = $_POST['action'] ?? '';

    // Демонстрациялық карта қосу
    if ($action === 'add') {

        $stmt = $pdo->prepare("
            SELECT COUNT(*)
            FROM demo_cards
            WHERE user_id = ?
        ");

        $stmt->execute([$userId]);

        if ((int)$stmt->fetchColumn() === 0) {

            $stmt = $pdo->prepare("
                INSERT INTO demo_cards
                (
                    user_id,
                    card_holder,
                    card_last_four
                )
                VALUES (?, ?, ?)
            ");

            $stmt->execute([
                $userId,
                $userName,
                '4242'
            ]);
        }
    }

    // Картаны жою
    if ($action === 'delete') {

        $cardId = (int)($_POST['card_id'] ?? 0);

        $stmt = $pdo->prepare("
            DELETE FROM demo_cards
            WHERE id = ?
            AND user_id = ?
        ");

        $stmt->execute([
            $cardId,
            $userId
        ]);
    }

    header(
        "Location: my_cards.php?lang=" .
        urlencode($lang)
    );

    exit;
}

// Пайдаланушының карталарын алу
$stmt = $pdo->prepare("
    SELECT *
    FROM demo_cards
    WHERE user_id = ?
    ORDER BY id DESC
");

$stmt->execute([$userId]);

$demoCards = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'header.php';
?>

<style>

.cards-page {
    max-width: 1100px;
    margin: 45px auto;
    padding: 0 20px;
    color: #343a29;
}

.cards-page h1 {
    color: #515b32;
    font-size: 32px;
    margin-bottom: 10px;
}

.cards-description {
    color: #777;
    margin-bottom: 25px;
}

.demo-notice {
    background: #edf0e3;
    color: #515b32;
    padding: 18px;
    border-radius: 14px;
    margin-bottom: 25px;
    line-height: 1.6;
}

.demo-card {
    width: 100%;
    max-width: 380px;
    box-sizing: border-box;
    min-height: 225px;
    padding: 26px;
    border-radius: 22px;
    background: linear-gradient(
        135deg, #697343, #343d22
    );
    color: white;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    margin-bottom: 15px;
}

.card-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.card-logo {
    font-size: 23px;
    font-weight: bold;
}

.card-type {
    font-size: 12px;
    letter-spacing: 2px;
}

.card-chip {
    width: 43px;
    height: 32px;
    background: linear-gradient(
        135deg, #e8d5a2, #b8a06b
    );
    border-radius: 7px;
    margin: 22px 0;
}

.card-number {
    font-size: 22px;
    letter-spacing: 3px;
    margin-bottom: 22px;
}

.card-bottom {
    display: flex;
    justify-content: space-between;
    gap: 15px;
}

.card-label {
    font-size: 10px;
    color: #dce3cc;
    margin-bottom: 5px;
}

.card-value {
    font-size: 15px;
    font-weight: bold;
    text-transform: uppercase;
    overflow-wrap: anywhere;
}

.card-add-btn,
.card-delete-btn {
    border: none;
    border-radius: 10px;
    padding: 13px 22px;
    cursor: pointer;
    font-size: 15px;
    font-weight: 600;
}

.card-add-btn {
    background: #697343;
    color: white;
}

.card-add-btn:hover {
    background: #515b32;
}

.card-delete-btn {
    background: #f8e7e7;
    color: #a33c3c;
}

.card-delete-btn:hover {
    background: #f0cccc;
}

.card-empty {
    background: white;
    padding: 40px 20px;
    text-align: center;
    border-radius: 18px;
    border: 1px solid #e5e8dc;
}

.card-empty h3 {
    color: #515b32;
}

.card-empty p {
    color: #777;
    margin-bottom: 22px;
}

.card-item {
    margin-bottom: 30px;
}

@media (max-width: 450px) {

    .card-number {
        font-size: 17px;
        letter-spacing: 2px;
    }

    .demo-card {
        padding: 20px;
    }
}

</style>

<main class="cards-page">

    <h1>
        <?= $tCards['title'] ?>
    </h1>

    <p class="cards-description">

        <?= $tCards['description'] ?>

    </p>

    <div class="demo-notice">

        <strong>
            <?= $tCards['demo_mode'] ?>
        </strong>

        <br>

        <?= $tCards['notice'] ?>

    </div>

    <?php if (!empty($demoCards)): ?>

        <?php foreach ($demoCards as $card): ?>

            <div class="card-item">

                <div class="demo-card">

                    <div class="card-top">

                        <div class="card-logo">
                            AutoMarket
                        </div>

                        <div class="card-type">
                            DEMO CARD
                        </div>

                    </div>

                    <div class="card-chip"></div>

                    <div class="card-number">

                        •••• •••• ••••

                        <?= htmlspecialchars(
                            $card['card_last_four'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                    <div class="card-bottom">

                        <div>

                            <div class="card-label">

                                <?= $tCards['card_holder'] ?>

                            </div>

                            <div class="card-value">

                                <?= htmlspecialchars(
                                    $card['card_holder'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        </div>

                        <div>

                            <div class="card-label">

                                <?= $tCards['card_type'] ?>

                            </div>

                            <div class="card-value">
                                TEST
                            </div>

                        </div>

                    </div>

                </div>

                <form
                    method="POST"
                    data-confirm="<?= htmlspecialchars(
                        $tCards['confirm_delete'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                    onsubmit="return confirm(this.dataset.confirm);"
                >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(
                            $_SESSION['cards_token'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                    >

                    <input
                        type="hidden"
                        name="action"
                        value="delete"
                    >

                    <input
                        type="hidden"
                        name="card_id"
                        value="<?= (int)$card['id'] ?>"
                    >

                    <button
                        type="submit"
                        class="card-delete-btn"
                    >

                        <?= $tCards['delete'] ?>

                    </button>

                </form>

            </div>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="card-empty">

            <h3>

                <?= $tCards['empty_title'] ?>

            </h3>

            <p>

                <?= $tCards['empty_description'] ?>

            </p>

            <form method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= htmlspecialchars(
                        $_SESSION['cards_token'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>"
                >

                <input
                    type="hidden"
                    name="action"
                    value="add"
                >

                <button
                    type="submit"
                    class="card-add-btn"
                >

                    <?= $tCards['add'] ?>

                </button>

            </form>

        </div>

    <?php endif; ?>

</main>

<?php require_once 'footer.php'; ?>