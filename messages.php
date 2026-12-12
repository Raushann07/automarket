<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Қазақстан уақыты
function formatMessageTime($timestamp) {
    return (new DateTimeImmutable('@' . (int)$timestamp))
        ->setTimezone(new DateTimeZone('+05:00'))
        ->format('d.m.Y H:i');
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

// Аудармалар
$messageTexts = [
    'kz' => [
        'title' => 'Хабарламалар',
        'subtitle' => 'Сатушылармен және сатып алушылармен байланысыңыз.',
        'empty' => 'Әзірге хабарламалар жоқ',
        'empty_desc' => 'Жеке сөйлесулеріңіз осы жерде көрсетіледі.',
        'open' => 'Чатты ашу',
        'you' => 'Сіз: ',
        'unread' => 'Оқылмаған хабарламалар',
        'dialogs' => 'Сөйлесулер',
        'cars' => 'Автокөліктерді қарау',
        'car' => 'Автокөлік',
        'deleted_car' => 'Автокөлік жойылған'
    ],

    'ru' => [
        'title' => 'Сообщения',
        'subtitle' => 'Общайтесь с продавцами и покупателями.',
        'empty' => 'Пока нет сообщений',
        'empty_desc' => 'Ваши личные переписки будут отображаться здесь.',
        'open' => 'Открыть чат',
        'you' => 'Вы: ',
        'unread' => 'Непрочитанные сообщения',
        'dialogs' => 'Диалоги',
        'cars' => 'Посмотреть автомобили',
        'car' => 'Автомобиль',
        'deleted_car' => 'Автомобиль удалён'
    ],

    'en' => [
        'title' => 'Messages',
        'subtitle' => 'Communicate with sellers and buyers.',
        'empty' => 'No messages yet',
        'empty_desc' => 'Your private conversations will appear here.',
        'open' => 'Open chat',
        'you' => 'You: ',
        'unread' => 'Unread messages',
        'dialogs' => 'Conversations',
        'cars' => 'Browse cars',
        'car' => 'Car',
        'deleted_car' => 'Car deleted'
    ]
];

$tMessages = $messageTexts[$lang];

// Пайдаланушының сөйлесулерін алу
$stmt = $pdo->prepare("
    SELECT
        m.id,
        m.sender_id,
        m.receiver_id,
        m.car_id,
        m.message,
        m.created_at,
        UNIX_TIMESTAMP(m.created_at) AS message_timestamp,
        u.id AS other_user_id,
        u.name AS other_user_name,
        c.id AS existing_car_id,
        c.brand,
        c.model,
        d.unread_count

    FROM (
        SELECT
            CASE
                WHEN sender_id = ?
                THEN receiver_id
                ELSE sender_id
            END AS other_id,

            car_id,
            MAX(id) AS last_id,

            SUM(
                CASE
                    WHEN receiver_id = ?
                    AND is_read = 0
                    THEN 1
                    ELSE 0
                END
            ) AS unread_count

        FROM messages

        WHERE sender_id = ?
           OR receiver_id = ?

        GROUP BY other_id, car_id
    ) AS d

    INNER JOIN messages m
        ON m.id = d.last_id

    INNER JOIN users u
        ON u.id = d.other_id

    LEFT JOIN cars c
        ON c.id = m.car_id

    ORDER BY m.id DESC
");

$stmt->execute([
    $userId,
    $userId,
    $userId,
    $userId
]);

$conversations = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Оқылмаған хабарламалар саны
$totalUnread = 0;

foreach ($conversations as $conversation) {
    $totalUnread += (int)$conversation['unread_count'];
}

$totalConversations = count($conversations);

require_once 'header.php';
?>

<style>

.messages-page {
    width: 94%;
    max-width: 1050px;
    margin: 35px auto;
    font-family: Arial, sans-serif;
    color: #343a29;
    box-sizing: border-box;
}

.messages-heading {
    margin-bottom: 28px;
}

.messages-heading h1 {
    color: #515b32;
    font-size: 32px;
    margin: 0 0 10px;
}

.messages-heading p {
    color: #858a75;
    font-size: 15px;
    margin: 0;
    line-height: 1.6;
}

.messages-stats {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}

.messages-stat {
    background: #edf0e3;
    border: 1px solid #dce1d1;
    border-radius: 18px;
    padding: 24px;
}

.messages-stat strong {
    display: block;
    font-size: 32px;
    color: #515b32;
    margin-bottom: 8px;
}

.messages-stat span {
    font-size: 14px;
    color: #697343;
}

.messages-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.dialog-card {
    display: flex;
    align-items: center;
    gap: 18px;
    background: white;
    border: 1px solid #e5e8dc;
    border-radius: 18px;
    padding: 22px;
    box-sizing: border-box;
    text-decoration: none;
    color: #343a29;
    transition: 0.2s;
}

.dialog-card:hover {
    background: #f5f7ef;
    border-color: #697343;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
}

.dialog-card.unread {
    background: #f0f3e8;
    border-color: #cbd3ba;
}

.dialog-avatar {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: #697343;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    font-weight: bold;
    flex-shrink: 0;
}

.dialog-info {
    flex: 1;
    min-width: 0;
}

.dialog-info h3 {
    margin: 0 0 8px;
    font-size: 18px;
    color: #343a29;
}

.dialog-car {
    font-size: 12px;
    color: #697343;
    margin-bottom: 6px;
}

.dialog-preview {
    font-size: 14px;
    color: #858a75;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
    margin: 0;
}

.dialog-right {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 10px;
    flex-shrink: 0;
}

.dialog-time {
    font-size: 12px;
    color: #858a75;
}

.dialog-badge {
    background: #697343;
    color: white;
    min-width: 25px;
    height: 25px;
    padding: 0 7px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: bold;
    box-sizing: border-box;
}

.dialog-open {
    background: #697343;
    color: white;
    padding: 11px 17px;
    border-radius: 11px;
    font-size: 13px;
    font-weight: bold;
}

.dialog-card.disabled {
    opacity: 0.75;
}

.messages-empty {
    text-align: center;
    background: white;
    border: 1px solid #e5e8dc;
    border-radius: 22px;
    padding: 65px 25px;
}

.messages-empty-icon {
    font-size: 50px;
    margin-bottom: 18px;
}

.messages-empty h2 {
    color: #515b32;
    font-size: 23px;
}

.messages-empty p {
    color: #858a75;
    line-height: 1.6;
}

.messages-button {
    display: inline-block;
    margin-top: 15px;
    background: #697343;
    color: white;
    padding: 14px 24px;
    border-radius: 12px;
    text-decoration: none;
    font-weight: bold;
}

.messages-button:hover {
    background: #515b32;
}

@media (max-width: 600px) {

    .messages-page {
        margin: 22px auto;
    }

    .messages-heading h1 {
        font-size: 26px;
    }

    .messages-stats {
        gap: 10px;
    }

    .messages-stat {
        padding: 17px;
    }

    .dialog-card {
        padding: 14px;
        gap: 10px;
    }

    .dialog-avatar {
        width: 45px;
        height: 45px;
        font-size: 19px;
    }

    .dialog-info h3 {
        font-size: 15px;
    }

    .dialog-time {
        font-size: 10px;
    }

    .dialog-open {
        display: none;
    }
}

</style>

<main class="messages-page">

    <div class="messages-heading">

        <h1><?= $tMessages['title'] ?></h1>

        <p><?= $tMessages['subtitle'] ?></p>

    </div>

    <div class="messages-stats">

        <div class="messages-stat">

            <strong><?= $totalConversations ?></strong>

            <span><?= $tMessages['dialogs'] ?></span>

        </div>

        <div class="messages-stat">

            <strong><?= $totalUnread ?></strong>

            <span><?= $tMessages['unread'] ?></span>

        </div>

    </div>

    <?php if (empty($conversations)): ?>

        <div class="messages-empty">

            <div class="messages-empty-icon">💬</div>

            <h2><?= $tMessages['empty'] ?></h2>

            <p><?= $tMessages['empty_desc'] ?></p>

            <a
                href="cars.php?lang=<?= urlencode($lang) ?>"
                class="messages-button"
            >
                <?= $tMessages['cars'] ?>
            </a>

        </div>

    <?php else: ?>

        <div class="messages-list">

            <?php foreach ($conversations as $conversation): ?>

                <?php

                $unreadCount =
                    (int)$conversation['unread_count'];

                $isMine =
                    (int)$conversation['sender_id'] === $userId;

                $preview =
                    ($isMine ? $tMessages['you'] : '') .
                    $conversation['message'];

                $avatar = mb_strtoupper(
                    mb_substr(
                        $conversation['other_user_name'],
                        0,
                        1,
                        'UTF-8'
                    ),
                    'UTF-8'
                );

                $deletedCar =
                    $conversation['car_id'] !== null &&
                    $conversation['existing_car_id'] === null;

                $conversationUrl =
                    'conversation.php?' .
                    http_build_query([
                        'user_id' =>
                            $conversation['other_user_id'],

                        'car_id' =>
                            $conversation['car_id'] ?? 0,

                        'lang' => $lang
                    ]);

                ?>

                <?php if ($deletedCar): ?>

                    <div class="dialog-card disabled">

                <?php else: ?>

                    <a
                        href="<?= htmlspecialchars(
                            $conversationUrl,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>"
                        class="dialog-card <?= $unreadCount > 0
                            ? 'unread' : '' ?>"
                    >

                <?php endif; ?>

                    <div class="dialog-avatar">

                        <?= htmlspecialchars(
                            $avatar,
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </div>

                    <div class="dialog-info">

                        <h3>

                            <?= htmlspecialchars(
                                $conversation['other_user_name'],
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </h3>

                        <?php if ($deletedCar): ?>

                            <div class="dialog-car">

                                <?= $tMessages['deleted_car'] ?>

                            </div>

                        <?php elseif ($conversation['brand']): ?>

                            <div class="dialog-car">

                                <?= $tMessages['car'] ?>:

                                <?= htmlspecialchars(
                                    $conversation['brand'] . ' ' .
                                    $conversation['model'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>

                            </div>

                        <?php endif; ?>

                        <p class="dialog-preview">

                            <?= htmlspecialchars(
                                $preview,
                                ENT_QUOTES,
                                'UTF-8'
                            ) ?>

                        </p>

                    </div>

                    <div class="dialog-right">

                        <span class="dialog-time">

                            <?= formatMessageTime(
                                $conversation['message_timestamp']
                            ) ?>

                        </span>

                        <?php if ($unreadCount > 0): ?>

                            <span class="dialog-badge">

                                <?= $unreadCount ?>

                            </span>

                        <?php endif; ?>

                        <?php if (!$deletedCar): ?>

                            <span class="dialog-open">

                                <?= $tMessages['open'] ?> →

                            </span>

                        <?php endif; ?>

                    </div>

                <?php if ($deletedCar): ?>

                    </div>

                <?php else: ?>

                    </a>

                <?php endif; ?>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</main>

<?php require_once 'footer.php'; ?>