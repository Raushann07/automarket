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
$receiverId = (int)($_GET['user_id'] ?? 0);
$carId = (int)($_GET['car_id'] ?? 0);

// Қазақстан уақыты
function formatChatTime($timestamp) {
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
$chatTexts = [
    'kz' => [
        'title' => 'Жеке чат',
        'placeholder' => 'Хабарлама жазыңыз...',
        'send' => 'Жіберу',
        'empty' => 'Әзірге хабарламалар жоқ.',
        'start' => 'Алғашқы хабарламаңызды жіберіңіз!',
        'back' => 'Хабарламаларға оралу',
        'not_found' => 'Пайдаланушы табылмады.',
        'invalid' => 'Чатты ашу мүмкін емес.',
        'security' => 'Қауіпсіздік қатесі!',
        'length' => 'Хабарлама 2000 таңбадан аспауы керек.',
        'error' => 'Хабарламаны жіберу мүмкін болмады.',
        'car' => 'Автокөлік',
        'read' => 'Оқылды',
        'sent' => 'Жіберілді',
        'refresh' => 'Жаңарту',
        'refreshing' => 'Жаңартылуда...',
        'refresh_error' => 'Жаңарту мүмкін болмады. Қайта көріңіз.'
    ],

    'ru' => [
        'title' => 'Личный чат',
        'placeholder' => 'Напишите сообщение...',
        'send' => 'Отправить',
        'empty' => 'Пока нет сообщений.',
        'start' => 'Отправьте первое сообщение!',
        'back' => 'Вернуться к сообщениям',
        'not_found' => 'Пользователь не найден.',
        'invalid' => 'Невозможно открыть чат.',
        'security' => 'Ошибка безопасности!',
        'length' => 'Сообщение не должно превышать 2000 символов.',
        'error' => 'Не удалось отправить сообщение.',
        'car' => 'Автомобиль',
        'read' => 'Прочитано',
        'sent' => 'Отправлено',
        'refresh' => 'Обновить',
        'refreshing' => 'Обновление...',
        'refresh_error' => 'Не удалось обновить. Попробуйте снова.'
    ],

    'en' => [
        'title' => 'Private chat',
        'placeholder' => 'Write a message...',
        'send' => 'Send',
        'empty' => 'No messages yet.',
        'start' => 'Send your first message!',
        'back' => 'Back to messages',
        'not_found' => 'User not found.',
        'invalid' => 'Unable to open chat.',
        'security' => 'Security error!',
        'length' => 'The message must not exceed 2000 characters.',
        'error' => 'Unable to send the message.',
        'car' => 'Car',
        'read' => 'Read',
        'sent' => 'Sent',
        'refresh' => 'Refresh',
        'refreshing' => 'Refreshing...',
        'refresh_error' => 'Unable to refresh. Please try again.'
    ]
];

$tChat = $chatTexts[$lang];

// Қабылдаушыны тексеру
if ($receiverId <= 0 || $receiverId === $userId) {
    http_response_code(400);
    die($tChat['invalid']);
}

$stmt = $pdo->prepare("
    SELECT id, name
    FROM users
    WHERE id = ?
");

$stmt->execute([$receiverId]);

$receiver = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$receiver) {
    http_response_code(404);
    die($tChat['not_found']);
}

// Автокөлік мәліметтері
$chatCar = null;

if ($carId > 0) {

    $stmt = $pdo->prepare("
        SELECT id, brand, model, user_id
        FROM cars
        WHERE id = ?
    ");

    $stmt->execute([$carId]);

    $chatCar = $stmt->fetch(PDO::FETCH_ASSOC);

    if (
        !$chatCar ||
        !in_array(
            (int)$chatCar['user_id'],
            [$userId, $receiverId],
            true
        )
    ) {
        http_response_code(403);
        die($tChat['invalid']);
    }
}

$chatCarId = $chatCar ? $carId : null;

// Қауіпсіздік токені
if (empty($_SESSION['chat_token'])) {
    $_SESSION['chat_token'] = bin2hex(random_bytes(32));
}

$chatError = '';

$chatUrl = 'conversation.php?' . http_build_query([
    'user_id' => $receiverId,
    'car_id' => $chatCarId ?? 0,
    'lang' => $lang
]);

// Хабарлама жіберу
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['chat_token'], $token)
    ) {
        http_response_code(403);
        die($tChat['security']);
    }

    $message = $_POST['message'] ?? '';

    if (!is_string($message)) {
        $message = '';
    }

    $message = trim($message);

    if (mb_strlen($message, 'UTF-8') > 2000) {

        $chatError = $tChat['length'];

    } elseif ($message !== '') {

        try {

            $stmt = $pdo->prepare("
                INSERT INTO messages (
                    sender_id,
                    receiver_id,
                    car_id,
                    message
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $userId,
                $receiverId,
                $chatCarId,
                $message
            ]);

            header("Location: " . $chatUrl);
            exit;

        } catch (PDOException $e) {

            $chatError = $tChat['error'];

            error_log($e->getMessage());
        }
    }
}

// Хабарламаларды алу
$stmt = $pdo->prepare("
    SELECT *,
           UNIX_TIMESTAMP(created_at) AS message_timestamp
    FROM messages
    WHERE (
        (sender_id = ? AND receiver_id = ?)
        OR
        (sender_id = ? AND receiver_id = ?)
    )
    AND car_id <=> ?
    ORDER BY id DESC
    LIMIT 200
");

$stmt->execute([
    $userId,
    $receiverId,
    $receiverId,
    $userId,
    $chatCarId
]);

$chatMessages = array_reverse(
    $stmt->fetchAll(PDO::FETCH_ASSOC)
);

// Оқылған хабарламаларды белгілеу
$readIds = [];

foreach ($chatMessages as $chatMessage) {

    if (
        (int)$chatMessage['receiver_id'] === $userId &&
        (int)$chatMessage['is_read'] === 0
    ) {
        $readIds[] = (int)$chatMessage['id'];
    }
}

if (!empty($readIds)) {

    $placeholders = implode(
        ',',
        array_fill(0, count($readIds), '?')
    );

    $stmt = $pdo->prepare("
        UPDATE messages
        SET is_read = 1
        WHERE receiver_id = ?
        AND sender_id = ?
        AND id IN ($placeholders)
    ");

    $stmt->execute(
        array_merge(
            [$userId, $receiverId],
            $readIds
        )
    );
}

header('Cache-Control: private, no-store');

require_once 'header.php';
?>

<style>

.chat-page {
    width: 100%;
    max-width: 950px;
    box-sizing: border-box;
    margin: 30px auto;
    padding: 0 20px;
    font-family: Arial, sans-serif;
    color: #343a29;
}

.chat-page h1 {
    color: #515b32;
    font-size: 30px;
    margin-bottom: 22px;
}

.chat-container {
    background: white;
    border: 1px solid #e5e8dc;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 8px 30px rgba(0,0,0,0.06);
}

.chat-top {
    display: flex;
    align-items: center;
    gap: 15px;
    padding: 20px 25px;
    background: #edf0e3;
    border-bottom: 1px solid #dce1d1;
}

.chat-avatar {
    width: 55px;
    height: 55px;
    border-radius: 50%;
    background: #697343;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    font-weight: bold;
    flex-shrink: 0;
}

.chat-user {
    flex: 1;
    min-width: 0;
}

.chat-user h2 {
    margin: 0 0 5px;
    color: #343a29;
    font-size: 19px;
    overflow-wrap: anywhere;
}

.chat-user p {
    margin: 0;
    font-size: 13px;
    color: #697343;
}

/* Жаңарту батырмасы */

.chat-refresh {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #697343;
    color: white;
    border: none;
    border-radius: 11px;
    padding: 12px 17px;
    font-size: 13px;
    font-weight: bold;
    cursor: pointer;
    flex-shrink: 0;
    transition: 0.2s;
}

.chat-refresh:hover {
    background: #515b32;
}

.chat-refresh:disabled {
    opacity: 0.65;
    cursor: wait;
}

.chat-refresh svg {
    width: 17px;
    height: 17px;
    fill: none;
    stroke: currentColor;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

.chat-refresh.loading svg {
    animation: chatRotate 1s linear infinite;
}

@keyframes chatRotate {
    from {
        transform: rotate(0deg);
    }

    to {
        transform: rotate(360deg);
    }
}

.chat-messages {
    height: 420px;
    overflow-y: auto;
    padding: 25px;
    box-sizing: border-box;
    background: #f8f9f5;
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.chat-message {
    display: flex;
    width: 100%;
}

.chat-message.mine {
    justify-content: flex-end;
}

.chat-message.other {
    justify-content: flex-start;
}

.chat-bubble {
    max-width: 75%;
    padding: 13px 17px;
    border-radius: 17px;
    box-sizing: border-box;
    overflow-wrap: anywhere;
    font-size: 15px;
    line-height: 1.6;
}

.chat-message.mine .chat-bubble {
    background: #e1e7d3;
    color: #343a29;
    border-bottom-right-radius: 4px;
}

.chat-message.other .chat-bubble {
    background: white;
    color: #343a29;
    border: 1px solid #e5e8dc;
    border-bottom-left-radius: 4px;
}

.chat-time {
    display: block;
    font-size: 11px;
    color: #858a75;
    text-align: right;
    margin-top: 7px;
}

.chat-read {
    color: #697343;
    font-weight: bold;
    margin-left: 5px;
}

.chat-empty {
    text-align: center;
    margin: auto;
    color: #858a75;
}

.chat-empty h3 {
    color: #515b32;
}

.chat-form {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 20px;
    background: white;
    border-top: 1px solid #e5e8dc;
}

.chat-form textarea {
    flex: 1;
    min-width: 0;
    height: 48px;
    resize: none;
    box-sizing: border-box;
    border: 1px solid #dce1d1;
    border-radius: 15px;
    padding: 13px 16px;
    outline: none;
    font-family: Arial, sans-serif;
    font-size: 14px;
    color: #343a29;
    background: #f8f9f5;
}

.chat-form textarea:focus {
    border-color: #697343;
}

.chat-send {
    height: 48px;
    border: none;
    border-radius: 13px;
    background: #697343;
    color: white;
    padding: 0 22px;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.chat-send:hover {
    background: #515b32;
}

.chat-error {
    background: #f8e7e7;
    color: #a33c3c;
    padding: 15px;
    border-radius: 12px;
    margin-bottom: 15px;
}

.chat-back {
    display: inline-block;
    margin-top: 20px;
    padding: 13px 20px;
    background: #edf0e3;
    color: #515b32;
    border-radius: 12px;
    text-decoration: none;
    font-weight: 600;
}

.chat-back:hover {
    background: #697343;
    color: white;
}

@media (max-width: 600px) {

    .chat-page {
        padding: 0 12px;
    }

    .chat-messages {
        height: 350px;
        padding: 15px;
    }

    .chat-bubble {
        max-width: 88%;
        font-size: 14px;
    }

    .chat-form {
        padding: 12px;
        gap: 7px;
    }

    .chat-send {
        padding: 0 12px;
    }

    .chat-top {
        padding: 15px;
        gap: 10px;
    }

    .chat-avatar {
        width: 43px;
        height: 43px;
        font-size: 19px;
    }

    .chat-user h2 {
        font-size: 16px;
    }

    .chat-refresh {
        padding: 10px;
        font-size: 11px;
    }
}

</style>

<main class="chat-page">

    <h1><?= $tChat['title'] ?></h1>

    <?php if ($chatError !== ''): ?>

        <div class="chat-error">

            <?= htmlspecialchars(
                $chatError,
                ENT_QUOTES,
                'UTF-8'
            ) ?>

        </div>

    <?php endif; ?>

    <div
        class="chat-error"
        id="refreshError"
        role="alert"
        hidden
    ></div>

    <div class="chat-container">

        <div class="chat-top">

            <div class="chat-avatar">

                <?= htmlspecialchars(
                    mb_strtoupper(
                        mb_substr(
                            $receiver['name'],
                            0,
                            1,
                            'UTF-8'
                        ),
                        'UTF-8'
                    ),
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>

            </div>

            <div class="chat-user">

                <h2>

                    <?= htmlspecialchars(
                        $receiver['name'],
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>

                </h2>

                <?php if ($chatCar): ?>

                    <p>

                        <?= $tChat['car'] ?>:

                        <?= htmlspecialchars(
                            $chatCar['brand'] . ' ' .
                            $chatCar['model'],
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>

                    </p>

                <?php endif; ?>

            </div>

            <!-- Жаңарту батырмасы -->

            <button
                type="button"
                class="chat-refresh"
                id="refreshChat"
            >

                <svg viewBox="0 0 24 24"
                     aria-hidden="true">

                    <path d="M20 7v5h-5"/>

                    <path d="M4 17v-5h5"/>

                    <path d="M6.1 8a7 7 0 0 1 11.6-2L20 12"/>

                    <path d="M4 12l2.3 6A7 7 0 0 0 18 16"/>

                </svg>

                <span id="refreshText">

                    <?= $tChat['refresh'] ?>

                </span>

            </button>

        </div>

        <div class="chat-messages" id="chatMessages">

            <?php if (empty($chatMessages)): ?>

                <div class="chat-empty">

                    <h3><?= $tChat['empty'] ?></h3>

                    <p><?= $tChat['start'] ?></p>

                </div>

            <?php else: ?>

                <?php foreach ($chatMessages as $chatMessage): ?>

                    <?php

                    $isMine =
                        (int)$chatMessage['sender_id'] === $userId;

                    ?>

                    <div class="chat-message <?= $isMine ? 'mine' : 'other' ?>">

                        <div class="chat-bubble">

                            <?= nl2br(
                                htmlspecialchars(
                                    $chatMessage['message'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                )
                            ) ?>

                            <span class="chat-time">

                                <?= formatChatTime(
                                    $chatMessage['message_timestamp']
                                ) ?>

                                <?php if ($isMine): ?>

                                    <span
                                        class="chat-read"
                                        title="<?= $chatMessage['is_read']
                                            ? $tChat['read']
                                            : $tChat['sent'] ?>"
                                    >

                                        <?= $chatMessage['is_read']
                                            ? '✓✓'
                                            : '✓' ?>

                                    </span>

                                <?php endif; ?>

                            </span>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </div>

        <form
            method="POST"
            class="chat-form"
            action="<?= htmlspecialchars(
                $chatUrl,
                ENT_QUOTES,
                'UTF-8'
            ) ?>"
        >

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(
                    $_SESSION['chat_token'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <textarea
                name="message"
                id="messageInput"
                placeholder="<?= htmlspecialchars(
                    $tChat['placeholder'],
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
                maxlength="2000"
                required
            ></textarea>

            <button type="submit" class="chat-send">

                <?= $tChat['send'] ?> ➤

            </button>

        </form>

    </div>

    <a
        href="messages.php?lang=<?= urlencode($lang) ?>"
        class="chat-back"
    >

        ← <?= $tChat['back'] ?>

    </a>

</main>

<script>

const chatMessagesBox =
    document.getElementById('chatMessages');

const refreshButton =
    document.getElementById('refreshChat');

const refreshText =
    document.getElementById('refreshText');

const refreshError =
    document.getElementById('refreshError');

const chatRefreshUrl = <?= json_encode(
    $chatUrl,
    JSON_HEX_TAG | JSON_HEX_AMP |
    JSON_HEX_APOS | JSON_HEX_QUOT
) ?>;

const refreshLabel = <?= json_encode(
    $tChat['refresh'],
    JSON_HEX_TAG
) ?>;

const refreshingLabel = <?= json_encode(
    $tChat['refreshing'],
    JSON_HEX_TAG
) ?>;

const refreshErrorLabel = <?= json_encode(
    $tChat['refresh_error'],
    JSON_HEX_TAG
) ?>;

// Соңғы хабарламаға түсу
function scrollChatBottom() {

    chatMessagesBox.scrollTop =
        chatMessagesBox.scrollHeight;
}

scrollChatBottom();

// Батырма арқылы жаңарту
refreshButton.addEventListener('click', async function () {

    refreshButton.disabled = true;

    refreshButton.classList.add('loading');

    refreshText.textContent = refreshingLabel;

    refreshError.hidden = true;

    try {

        const response = await fetch(
            chatRefreshUrl,
            {
                method: 'GET',
                cache: 'no-store',
                credentials: 'same-origin'
            }
        );

        if (!response.ok) {
            throw new Error('Refresh failed');
        }

        const html = await response.text();

        const parser = new DOMParser();

        const newPage = parser.parseFromString(
            html,
            'text/html'
        );

        const newMessages =
            newPage.getElementById('chatMessages');

        if (!newMessages) {
            throw new Error('Messages not found');
        }

        // Тек хабарламалар бөлігін жаңарту
        chatMessagesBox.replaceChildren(
            ...Array.from(newMessages.childNodes)
                .map(node => document.importNode(node, true))
        );

        // Оқылмаған хабарламалар белгісін жаңарту
        const currentMessageLink =
            document.querySelector('.am-message-link');

        const newMessageLink =
            newPage.querySelector('.am-message-link');

        if (currentMessageLink && newMessageLink) {

            const oldBadge =
                currentMessageLink.querySelector(
                    '.am-unread-badge'
                );

            const newBadge =
                newMessageLink.querySelector(
                    '.am-unread-badge'
                );

            if (oldBadge) {
                oldBadge.remove();
            }

            if (newBadge) {

                currentMessageLink.appendChild(
                    document.importNode(newBadge, true)
                );
            }
        }

        scrollChatBottom();

    } catch (error) {

        refreshError.textContent = refreshErrorLabel;

        refreshError.hidden = false;

    } finally {

        refreshButton.disabled = false;

        refreshButton.classList.remove('loading');

        refreshText.textContent = refreshLabel;
    }
});

</script>

<?php require_once 'footer.php'; ?>